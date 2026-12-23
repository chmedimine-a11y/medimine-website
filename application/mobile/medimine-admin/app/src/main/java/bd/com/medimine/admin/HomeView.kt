package bd.com.medimine.admin

import android.content.Context
import android.content.res.ColorStateList
import android.graphics.Color
import android.graphics.Typeface
import android.graphics.drawable.GradientDrawable
import android.graphics.drawable.RippleDrawable
import android.view.Gravity
import android.view.View
import android.widget.ImageView
import android.widget.LinearLayout
import android.widget.ScrollView
import android.widget.TextView
import androidx.core.view.ViewCompat

fun Context.dp(value: Int) = (value * resources.displayMetrics.density).toInt()

fun Context.card(fill: Int, radius: Int, stroke: Int? = null): RippleDrawable {
    val shape = GradientDrawable().apply {
        setColor(fill)
        cornerRadius = dp(radius).toFloat()
        if (stroke != null) setStroke(dp(1), stroke)
    }
    return RippleDrawable(ColorStateList.valueOf(0x3314639E), shape, null)
}

/** The start screen: a sign-in card and the shortcut tiles. */
class HomeView(context: Context, private val open: (String) -> Unit) : ScrollView(context) {
    private val deep = context.getColor(R.color.deep)
    private val ink = context.getColor(R.color.ink)
    private val status = text("", 14f, 0xFFD5E8F5.toInt())
    private val signIn = text("Sign in", 16f, deep, bold = true)

    init {
        setBackgroundColor(context.getColor(R.color.sky))
        isFillViewport = true
        val page = LinearLayout(context).apply { orientation = LinearLayout.VERTICAL }
        addView(page)

        page.addView(LinearLayout(context).apply {
            orientation = LinearLayout.VERTICAL
            setBackgroundColor(deep)
            setPadding(context.dp(20), context.dp(4), context.dp(20), context.dp(20))
            addView(text("Manage Medimine from your phone", 21f, Color.WHITE, bold = true))
            addView(status, wide(top = 4))
            addView(signIn.apply {
                gravity = Gravity.CENTER
                minHeight = context.dp(48)
                background = context.card(Color.WHITE, 12)
                setOnClickListener { open(Site.LOGIN) }
                asButton(this)
            }, wide(top = 14))
        })

        for (section in Site.sections) {
            page.addView(text(section.title, 16f, ink, bold = true).apply {
                ViewCompat.setAccessibilityHeading(this, true)
            }, wide(top = 20).apply { marginStart = context.dp(16); marginEnd = context.dp(16) })
            section.items.chunked(COLUMNS).forEach { items ->
                val row = LinearLayout(context).apply { setPadding(context.dp(10), context.dp(8), context.dp(10), 0) }
                repeat(COLUMNS) { i ->
                    val tile = items.getOrNull(i)?.let(::tile) ?: View(context)
                    row.addView(tile, LinearLayout.LayoutParams(0, LinearLayout.LayoutParams.MATCH_PARENT, 1f).apply {
                        marginStart = context.dp(5); marginEnd = context.dp(5)
                    })
                }
                page.addView(row)
            }
        }
        page.addView(text("Version ${BuildConfig.VERSION_NAME}", 13f, context.getColor(R.color.muted)).apply {
            gravity = Gravity.CENTER
        }, wide(top = 20).apply { bottomMargin = context.dp(20) })
    }

    fun showSignedIn(signedIn: Boolean) {
        status.text = if (signedIn) "Choose where to go." else "Sign in with your staff account to begin."
        signIn.visibility = if (signedIn) GONE else VISIBLE
    }

    private fun tile(item: Site.Shortcut) = LinearLayout(context).apply {
        orientation = LinearLayout.VERTICAL
        gravity = Gravity.CENTER_HORIZONTAL
        minimumHeight = context.dp(104)
        setPadding(context.dp(6), context.dp(14), context.dp(6), context.dp(10))
        background = context.card(Color.WHITE, 14, context.getColor(R.color.line))
        addView(ImageView(context).apply {
            setImageResource(item.icon)
            imageTintList = ColorStateList.valueOf(Color.WHITE)
            background = context.card(context.getColor(R.color.blue), 12)
            setPadding(context.dp(9), context.dp(9), context.dp(9), context.dp(9))
        }, LinearLayout.LayoutParams(context.dp(42), context.dp(42)))
        addView(text(item.label, 13f, ink).apply { gravity = Gravity.CENTER }, wide(top = 8))
        contentDescription = item.label
        setOnClickListener { open(item.url) }
        asButton(this)
    }

    private fun asButton(view: View) = ViewCompat.setAccessibilityDelegate(view, object : androidx.core.view.AccessibilityDelegateCompat() {
        override fun onInitializeAccessibilityNodeInfo(host: View, info: androidx.core.view.accessibility.AccessibilityNodeInfoCompat) {
            super.onInitializeAccessibilityNodeInfo(host, info)
            info.className = "android.widget.Button"
        }
    })

    private fun text(value: String, size: Float, color: Int, bold: Boolean = false) = TextView(context).apply {
        text = value
        textSize = size
        setTextColor(color)
        if (bold) typeface = Typeface.DEFAULT_BOLD
    }

    private fun wide(top: Int) = LinearLayout.LayoutParams(
        LinearLayout.LayoutParams.MATCH_PARENT, LinearLayout.LayoutParams.WRAP_CONTENT
    ).apply { topMargin = context.dp(top) }

    private companion object { const val COLUMNS = 3 }
}
