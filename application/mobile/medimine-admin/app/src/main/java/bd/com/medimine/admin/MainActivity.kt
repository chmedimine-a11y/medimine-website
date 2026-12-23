package bd.com.medimine.admin

import android.annotation.SuppressLint
import android.content.ActivityNotFoundException
import android.content.Intent
import android.content.res.ColorStateList
import android.graphics.Bitmap
import android.graphics.Color
import android.graphics.Typeface
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.os.Message
import android.print.PrintAttributes
import android.print.PrintManager
import android.provider.MediaStore
import android.text.TextUtils
import android.view.Gravity
import android.view.View
import android.view.ViewGroup.LayoutParams.MATCH_PARENT
import android.view.ViewGroup.LayoutParams.WRAP_CONTENT
import android.webkit.CookieManager
import android.webkit.MimeTypeMap
import android.webkit.RenderProcessGoneDetail
import android.webkit.ValueCallback
import android.webkit.WebChromeClient
import android.webkit.WebResourceError
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebStorage
import android.webkit.WebView
import android.webkit.WebViewClient
import android.widget.FrameLayout
import android.widget.ImageButton
import android.widget.ImageView
import android.widget.LinearLayout
import android.widget.PopupMenu
import android.widget.ProgressBar
import android.widget.TextView
import android.widget.Toast
import androidx.activity.OnBackPressedCallback
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AlertDialog
import androidx.appcompat.app.AppCompatActivity
import androidx.core.content.FileProvider
import androidx.core.view.ViewCompat
import androidx.core.view.WindowCompat
import androidx.core.view.WindowInsetsCompat
import androidx.webkit.WebViewCompat
import androidx.webkit.WebViewFeature
import org.json.JSONObject
import java.io.File

class MainActivity : AppCompatActivity() {
    private lateinit var title: TextView
    private lateinit var back: ImageButton
    private lateinit var refresh: ImageButton
    private lateinit var progress: ProgressBar
    private lateinit var home: HomeView
    private lateinit var pages: FrameLayout
    private lateinit var problem: LinearLayout
    private lateinit var lockScreen: LinearLayout
    private lateinit var content: View
    private lateinit var lock: AppLock
    private lateinit var downloads: Downloads
    private val tabs = mutableMapOf<String, LinearLayout>()

    /** The main page, plus any pop-up windows the site opened on top of it. */
    private val windows = ArrayDeque<WebView>()
    private val current get() = windows.last()

    private var section = HOME
    private var wanted: String? = null
    private var sawLogin = false
    private var clearHistory = false
    private var signingOut = false
    private var loadFailed = false
    private var blobName: String? = null
    private var printer: WebView? = null
    private var chosenFiles: ValueCallback<Array<Uri>>? = null
    private var photo: Uri? = null

    private val prefs by lazy { getSharedPreferences("app", 0) }
    private var signedIn: Boolean
        get() = prefs.getBoolean("signedIn", false)
        set(value) { prefs.edit().putBoolean("signedIn", value).apply(); home.showSignedIn(value) }

    private val pickFiles = registerForActivityResult(ActivityResultContracts.StartActivityForResult()) { result ->
        val data = result.data
        val clip = data?.clipData
        val files = when {
            result.resultCode != RESULT_OK -> null
            clip != null && clip.itemCount > 0 -> Array(clip.itemCount) { clip.getItemAt(it).uri }
            data?.data != null -> arrayOf(data.data!!)
            else -> photo?.let { arrayOf(it) }
        }
        chosenFiles?.onReceiveValue(files)
        chosenFiles = null
    }

    override fun onCreate(state: Bundle?) {
        super.onCreate(null) // Pages reload from the site, so there is no view state worth restoring.
        WebView.setWebContentsDebuggingEnabled(BuildConfig.DEBUG)
        if (Build.VERSION.SDK_INT >= 33) setRecentsScreenshotEnabled(false)
        downloads = Downloads(this)
        buildScreen()
        lock = AppLock(this) { locked ->
            lockScreen.visibility = if (locked) View.VISIBLE else View.GONE
            content.visibility = if (locked) View.INVISIBLE else View.VISIBLE
        }
        onBackPressedDispatcher.addCallback(this, object : OnBackPressedCallback(true) {
            override fun handleOnBackPressed() = goBack()
        })
        newMainPage()
        showHome()
    }

    override fun onStart() { super.onStart(); lock.returned() }

    override fun onStop() { lock.left(); CookieManager.getInstance().flush(); super.onStop() }

    override fun onDestroy() { windows.forEach { it.destroy() }; printer?.destroy(); super.onDestroy() }

    // ---------------------------------------------------------------- navigation

    private fun openPage(url: String, tab: String? = null) {
        while (windows.size > 1) closeWindow()
        section = tab ?: TABS.firstOrNull { it.url == url }?.label ?: ""
        wanted = url
        sawLogin = false
        clearHistory = true
        showPages()
        current.loadUrl(url)
    }

    private fun showHome() {
        section = HOME
        home.visibility = View.VISIBLE
        pages.visibility = View.GONE
        problem.visibility = View.GONE
        progress.visibility = View.GONE
        back.visibility = View.GONE
        refresh.visibility = View.GONE
        title.text = getString(R.string.app_name)
        home.showSignedIn(signedIn)
        markTab()
    }

    private fun showPages() {
        home.visibility = View.GONE
        problem.visibility = View.GONE
        pages.visibility = View.VISIBLE
        back.visibility = View.VISIBLE
        refresh.visibility = View.VISIBLE
        markTab()
    }

    private fun goBack() {
        when {
            lockScreen.visibility == View.VISIBLE || home.visibility == View.VISIBLE -> moveTaskToBack(true)
            problem.visibility == View.VISIBLE -> showHome()
            current.canGoBack() -> current.goBack()
            windows.size > 1 -> closeWindow()
            else -> showHome()
        }
    }

    private fun closeWindow() {
        if (windows.size < 2) return
        val top = windows.removeLast()
        pages.removeView(top)
        top.destroy()
        title.text = current.title
    }

    private fun signOut() {
        signingOut = true
        while (windows.size > 1) closeWindow()
        progress.visibility = View.VISIBLE
        current.loadUrl(Site.LOGOUT)
    }

    private fun finishSignOut() {
        signingOut = false
        CookieManager.getInstance().removeAllCookies(null)
        WebStorage.getInstance().deleteAllData()
        current.clearCache(true)
        clearHistory = true
        current.loadUrl("about:blank")
        signedIn = false
        showHome()
        Toast.makeText(this, "You are signed out.", Toast.LENGTH_SHORT).show()
    }

    // ---------------------------------------------------------------- web pages

    private fun newMainPage() {
        windows.forEach { pages.removeView(it); it.destroy() }
        windows.clear()
        addWindow()
    }

    @SuppressLint("SetJavaScriptEnabled", "RequiresFeature")
    private fun addWindow(): WebView {
        val web = WebView(this)
        web.settings.apply {
            javaScriptEnabled = true
            domStorageEnabled = true
            allowFileAccess = false
            allowContentAccess = false
            mixedContentMode = WebSettings.MIXED_CONTENT_NEVER_ALLOW
            setSupportMultipleWindows(true)
            javaScriptCanOpenWindowsAutomatically = true
            builtInZoomControls = true
            displayZoomControls = false
            useWideViewPort = true
            loadWithOverviewMode = true
            userAgentString = "$userAgentString MedimineAdmin/${BuildConfig.VERSION_NAME}"
        }
        if (WebViewFeature.isFeatureSupported(WebViewFeature.WEB_MESSAGE_LISTENER) &&
            WebViewFeature.isFeatureSupported(WebViewFeature.DOCUMENT_START_SCRIPT)) {
            WebViewCompat.addWebMessageListener(web, "MedimineApp", Site.origins) { view, message, _, _, _ ->
                message.data?.let { onPageMessage(view, JSONObject(it)) }
            }
            val script = assets.open("page.js").bufferedReader().use { it.readText() }
            WebViewCompat.addDocumentStartJavaScript(web, script, Site.origins)
        }
        web.webViewClient = PageClient()
        web.webChromeClient = PageChrome()
        web.setDownloadListener { url, agent, disposition, mime, _ ->
            when {
                url.startsWith("blob:") -> web.evaluateJavascript(
                    "window.__medimineSaveBlob && window.__medimineSaveBlob(${JSONObject.quote(url)})", null)
                url.startsWith("data:") -> downloads.fromDataUrl(url, takeBlobName())
                Site.isOurs(Uri.parse(url)) -> downloads.fromSite(url, agent, disposition, mime)
                else -> openOutside(Uri.parse(url))
            }
            // A pop-up opened only to deliver a file has nothing to show.
            if (web === windows.lastOrNull() && web.copyBackForwardList().size == 0) web.post { closeWindow() }
        }
        windows.addLast(web)
        pages.addView(web, FrameLayout.LayoutParams(MATCH_PARENT, MATCH_PARENT))
        return web
    }

    private fun onPageMessage(view: WebView, message: JSONObject) {
        when (message.optString("type")) {
            "print" -> print(view, view.title)
            "printHtml" -> printHtml(message.getString("html"), message.optString("base"), message.optString("title"))
            "fileName" -> blobName = message.optString("name")
            "blob" -> downloads.fromDataUrl(message.getString("data"), takeBlobName())
            "blobFailed" -> downloads.failed("The file could not be saved.")
        }
    }

    private fun takeBlobName() = blobName?.ifBlank { null }.also { blobName = null }

    private fun print(web: WebView, name: String?) {
        val job = name?.ifBlank { null } ?: getString(R.string.app_name)
        getSystemService(PrintManager::class.java)
            .print(job, web.createPrintDocumentAdapter(job), PrintAttributes.Builder().build())
    }

    private fun printHtml(html: String, base: String, name: String) {
        printer?.destroy()
        printer = WebView(this).apply {
            settings.allowFileAccess = false
            webViewClient = object : WebViewClient() {
                override fun onPageFinished(view: WebView, url: String?) {
                    if (view === printer && !isDestroyed) print(view, name)
                }
            }
            loadDataWithBaseURL(base, html, "text/html", "UTF-8", null)
        }
    }

    private fun openOutside(uri: Uri) {
        if (uri.scheme !in setOf("http", "https", "tel", "mailto", "sms", "geo", "whatsapp")) return
        try {
            startActivity(Intent(if (uri.scheme == "tel") Intent.ACTION_DIAL else Intent.ACTION_VIEW, uri))
        } catch (e: ActivityNotFoundException) {
            Toast.makeText(this, "No app on this phone can open this link.", Toast.LENGTH_LONG).show()
        }
    }

    private inner class PageClient : WebViewClient() {
        override fun shouldOverrideUrlLoading(view: WebView, request: WebResourceRequest): Boolean {
            if (!request.isForMainFrame) return false
            val uri = request.url
            if (Site.isOldLogin(uri.toString()) && !signingOut) { view.loadUrl(Site.LOGIN); return true }
            if (Site.isOurs(uri)) return false
            if (uri.scheme == "http" && Site.isOurs(uri.buildUpon().scheme("https").build())) {
                view.loadUrl(uri.buildUpon().scheme("https").build().toString())
                return true
            }
            if (uri.scheme == "about" || uri.scheme == "blob") return false
            openOutside(uri)
            if (windows.size > 1 && view === current && !view.canGoBack()) view.post { closeWindow() }
            return true
        }

        override fun onPageStarted(view: WebView, url: String?, icon: Bitmap?) {
            if (view === windows.first()) loadFailed = false
            if (view === current && url != "about:blank") problem.visibility = View.GONE
        }

        override fun onPageFinished(view: WebView, url: String?) {
            if (view !== windows.first()) return
            if (signingOut) return finishSignOut()
            if (loadFailed) return // The address was never reached, so it says nothing about being signed in.
            if (clearHistory) { clearHistory = false; view.clearHistory() }
            when {
                Site.isStaffLogin(url) -> { signedIn = false; sawLogin = true }
                Site.isStaffPage(url) -> {
                    signedIn = true
                    // The site forgets which page was asked for in some areas, such as HAO, so return to it here.
                    val target = wanted
                    wanted = null
                    if (sawLogin && Site.isDashboard(url) && target != null &&
                        !Site.isDashboard(target) && !Site.isStaffLogin(target)) {
                        clearHistory = true
                        view.loadUrl(target)
                    }
                    sawLogin = false
                }
            }
        }

        override fun onReceivedError(view: WebView, request: WebResourceRequest, error: WebResourceError) {
            if (!request.isForMainFrame) return
            if (view === windows.first()) loadFailed = true
            if (view !== current || signingOut) return
            pages.visibility = View.GONE
            problem.visibility = View.VISIBLE
            progress.visibility = View.GONE
        }

        override fun onRenderProcessGone(view: WebView, detail: RenderProcessGoneDetail): Boolean {
            newMainPage()
            showHome()
            return true
        }
    }

    private inner class PageChrome : WebChromeClient() {
        override fun onProgressChanged(view: WebView, value: Int) {
            if (view !== current || pages.visibility != View.VISIBLE) return
            progress.progress = value
            progress.visibility = if (value < 100) View.VISIBLE else View.GONE
        }

        override fun onReceivedTitle(view: WebView, value: String?) {
            if (view === current && home.visibility != View.VISIBLE && !value.isNullOrBlank() && value != "about:blank") title.text = value
        }

        override fun onCreateWindow(view: WebView, isDialog: Boolean, isUserGesture: Boolean, result: Message): Boolean {
            val web = addWindow()
            (result.obj as WebView.WebViewTransport).webView = web
            result.sendToTarget()
            return true
        }

        override fun onCloseWindow(window: WebView) { if (window === current) closeWindow() }

        override fun onShowFileChooser(view: WebView, callback: ValueCallback<Array<Uri>>, params: FileChooserParams): Boolean {
            chosenFiles?.onReceiveValue(null)
            chosenFiles = callback
            val types = params.acceptTypes.flatMap { it.split(',') }.map { it.trim() }.filter { it.isNotEmpty() }
                .mapNotNull { if (it.startsWith(".")) MimeTypeMap.getSingleton().getMimeTypeFromExtension(it.drop(1).lowercase()) else it }
                .distinct()
            val pick = Intent(Intent.ACTION_GET_CONTENT).addCategory(Intent.CATEGORY_OPENABLE)
                .setType(types.singleOrNull() ?: "*/*")
                .putExtra(Intent.EXTRA_ALLOW_MULTIPLE, params.mode == FileChooserParams.MODE_OPEN_MULTIPLE)
            if (types.size > 1) pick.putExtra(Intent.EXTRA_MIME_TYPES, types.toTypedArray())
            val chooser = Intent.createChooser(pick, "Choose a file")
            photo = null
            if (types.isEmpty() || types.any { it == "*/*" || it.startsWith("image/") }) {
                val folder = File(cacheDir, "photos").apply { mkdirs() }
                folder.listFiles()?.forEach { if (System.currentTimeMillis() - it.lastModified() > 86_400_000) it.delete() }
                photo = FileProvider.getUriForFile(this@MainActivity, "$packageName.files",
                    File(folder, "photo-${System.currentTimeMillis()}.jpg"))
                chooser.putExtra(Intent.EXTRA_INITIAL_INTENTS, arrayOf(
                    Intent(MediaStore.ACTION_IMAGE_CAPTURE).putExtra(MediaStore.EXTRA_OUTPUT, photo)
                        .addFlags(Intent.FLAG_GRANT_WRITE_URI_PERMISSION or Intent.FLAG_GRANT_READ_URI_PERMISSION)))
            }
            pickFiles.launch(chooser)
            return true
        }
    }

    // ---------------------------------------------------------------- screen

    private fun buildScreen() {
        val deep = getColor(R.color.deep)
        val root = FrameLayout(this).apply { setBackgroundColor(deep) }
        val column = LinearLayout(this).apply { orientation = LinearLayout.VERTICAL }
        content = column

        back = iconButton(R.drawable.ic_back, "Back") { goBack() }
        refresh = iconButton(R.drawable.ic_refresh, "Refresh") { problem.visibility = View.GONE; pages.visibility = View.VISIBLE; current.reload() }
        title = TextView(this).apply {
            textSize = 18f
            setTextColor(Color.WHITE)
            typeface = Typeface.DEFAULT_BOLD
            maxLines = 1
            ellipsize = TextUtils.TruncateAt.END
            setPadding(dp(16), 0, dp(8), 0)
        }
        column.addView(LinearLayout(this).apply {
            gravity = Gravity.CENTER_VERTICAL
            addView(back)
            addView(title, LinearLayout.LayoutParams(0, WRAP_CONTENT, 1f))
            addView(refresh)
            addView(iconButton(R.drawable.ic_more, "More options") { showMenu(it) })
        }, LinearLayout.LayoutParams(MATCH_PARENT, dp(56)))

        val body = FrameLayout(this).apply { setBackgroundColor(getColor(R.color.sky)) }
        home = HomeView(this) { openPage(it) }
        pages = FrameLayout(this)
        problem = message("This page could not be opened", "Check your internet connection, then try again.", "Try again") {
            problem.visibility = View.GONE
            pages.visibility = View.VISIBLE
            current.reload()
        }
        progress = ProgressBar(this, null, android.R.attr.progressBarStyleHorizontal).apply {
            max = 100
            progressTintList = ColorStateList.valueOf(getColor(R.color.gold))
        }
        body.addView(home)
        body.addView(pages)
        body.addView(problem)
        body.addView(progress, FrameLayout.LayoutParams(MATCH_PARENT, dp(4), Gravity.TOP))
        column.addView(body, LinearLayout.LayoutParams(MATCH_PARENT, 0, 1f))
        column.addView(LinearLayout(this).apply {
            setBackgroundColor(deep)
            TABS.forEach { tab -> addView(tabButton(tab), LinearLayout.LayoutParams(0, MATCH_PARENT, 1f)) }
        }, LinearLayout.LayoutParams(MATCH_PARENT, dp(60)))

        lockScreen = message("Medimine Admin is locked", "Use your fingerprint, face or phone PIN to continue.", "Unlock") { lock.ask() }
        root.addView(column)
        root.addView(lockScreen, FrameLayout.LayoutParams(MATCH_PARENT, MATCH_PARENT))
        setContentView(root)

        WindowCompat.setDecorFitsSystemWindows(window, false)
        WindowCompat.getInsetsController(window, root).apply {
            isAppearanceLightStatusBars = false
            isAppearanceLightNavigationBars = false
        }
        ViewCompat.setOnApplyWindowInsetsListener(root) { view, insets ->
            val edge = insets.getInsets(WindowInsetsCompat.Type.systemBars() or
                WindowInsetsCompat.Type.displayCutout() or WindowInsetsCompat.Type.ime())
            view.setPadding(edge.left, edge.top, edge.right, edge.bottom)
            WindowInsetsCompat.CONSUMED
        }
    }

    private fun showMenu(anchor: View) = PopupMenu(this, anchor).apply {
        menu.add(if (signedIn) "Sign out" else "Sign in").setOnMenuItemClickListener {
            if (signedIn) confirm("Sign out of Medimine Admin?", "Sign out") { signOut() } else openPage(Site.LOGIN)
            true
        }
        menu.add("App lock").apply {
            isCheckable = true
            isChecked = lock.enabled && lock.available
            setOnMenuItemClickListener {
                if (lock.available) lock.enabled = !lock.enabled
                else Toast.makeText(this@MainActivity, "Set a screen lock on this phone first.", Toast.LENGTH_LONG).show()
                true
            }
        }
        menu.add("Call Medimine").setOnMenuItemClickListener { openOutside(Uri.parse("tel:+8801984600800")); true }
        show()
    }

    private fun confirm(question: String, action: String, onYes: () -> Unit) {
        AlertDialog.Builder(this).setMessage(question)
            .setPositiveButton(action) { _, _ -> onYes() }
            .setNegativeButton("Cancel", null)
            .show()
    }

    private fun markTab() = tabs.forEach { (label, view) ->
        view.isSelected = label == section
        view.alpha = if (label == section) 1f else 0.72f
    }

    private fun tabButton(tab: Tab) = LinearLayout(this).apply {
        orientation = LinearLayout.VERTICAL
        gravity = Gravity.CENTER
        background = card(getColor(R.color.deep), 0)
        contentDescription = tab.label
        addView(ImageView(context).apply {
            setImageResource(tab.icon)
            imageTintList = ColorStateList.valueOf(Color.WHITE)
        }, LinearLayout.LayoutParams(dp(24), dp(24)))
        addView(TextView(context).apply { text = tab.label; textSize = 12f; setTextColor(Color.WHITE) },
            LinearLayout.LayoutParams(WRAP_CONTENT, WRAP_CONTENT))
        setOnClickListener { if (tab.url == null) showHome() else openPage(tab.url, tab.label) }
        tabs[tab.label] = this
    }

    private fun iconButton(icon: Int, label: String, onClick: (View) -> Unit) = ImageButton(this).apply {
        setImageResource(icon)
        imageTintList = ColorStateList.valueOf(Color.WHITE)
        background = card(getColor(R.color.deep), 24)
        contentDescription = label
        minimumWidth = dp(48)
        minimumHeight = dp(48)
        setOnClickListener(onClick)
    }

    private fun message(heading: String, detail: String, action: String, onClick: () -> Unit) = LinearLayout(this).apply {
        orientation = LinearLayout.VERTICAL
        gravity = Gravity.CENTER
        isClickable = true
        visibility = View.GONE
        setBackgroundColor(getColor(R.color.sky))
        setPadding(dp(32), dp(32), dp(32), dp(32))
        fun line(value: String, size: Float, color: Int) = TextView(context).apply {
            text = value; textSize = size; gravity = Gravity.CENTER; setTextColor(getColor(color))
        }
        addView(line(heading, 20f, R.color.ink).apply { typeface = Typeface.DEFAULT_BOLD })
        addView(line(detail, 15f, R.color.muted).apply { setPadding(0, dp(8), 0, dp(20)) })
        addView(line(action, 16f, android.R.color.white).apply {
            typeface = Typeface.DEFAULT_BOLD
            background = card(getColor(R.color.blue), 12)
            minHeight = dp(48)
            isFocusable = true
            setPadding(dp(32), 0, dp(32), 0)
            setOnClickListener { onClick() }
        }, LinearLayout.LayoutParams(WRAP_CONTENT, WRAP_CONTENT))
    }

    private class Tab(val label: String, val icon: Int, val url: String?)

    private companion object {
        const val HOME = "Home"
        val TABS = listOf(
            Tab(HOME, R.drawable.ic_home, null),
            Tab("Investors", R.drawable.ic_group, Site.INVESTORS),
            Tab("HAO", R.drawable.ic_verified, Site.HAO),
            Tab("Tasks", R.drawable.ic_task, Site.TASKS),
        )
    }
}
