package bd.com.medimine.admin

import android.app.Activity
import android.content.ActivityNotFoundException
import android.content.ClipData
import android.content.ContentValues
import android.content.Intent
import android.net.Uri
import android.os.Build
import android.os.Environment
import android.provider.MediaStore
import android.util.Base64
import android.webkit.CookieManager
import android.webkit.MimeTypeMap
import android.webkit.URLUtil
import android.widget.Toast
import androidx.appcompat.app.AlertDialog
import androidx.core.content.FileProvider
import java.io.File
import java.io.IOException
import java.io.InputStream
import java.net.HttpURLConnection
import java.net.URL
import java.net.URLDecoder
import java.util.concurrent.Executors

/** Saves files from the site into the phone's Downloads folder, using the signed-in session. */
class Downloads(private val activity: Activity) {
    private val worker = Executors.newSingleThreadExecutor()

    fun fromSite(url: String, userAgent: String, disposition: String?, mime: String?) {
        Toast.makeText(activity, "Downloading…", Toast.LENGTH_SHORT).show()
        run {
            val connection = open(url, userAgent)
            try {
                val type = (connection.contentType ?: mime ?: "").substringBefore(';').trim()
                // An expired session answers with the sign-in page instead of the file.
                if (type == "text/html" && mime != null && !mime.startsWith("text/html")) {
                    throw IOException("Please sign in again, then retry the download.")
                }
                val name = fileName(url, connection.getHeaderField("Content-Disposition") ?: disposition, type)
                connection.inputStream.use { save(name, type, it) }
            } finally {
                connection.disconnect()
            }
        }
    }

    fun fromDataUrl(data: String, name: String?) = run {
        val header = data.substringBefore(',').removePrefix("data:")
        val body = data.substringAfter(',')
        val type = header.substringBefore(';').ifBlank { "application/octet-stream" }
        val bytes = if (header.endsWith(";base64")) Base64.decode(body, Base64.DEFAULT)
            else URLDecoder.decode(body.replace("+", "%2B"), "UTF-8").toByteArray()
        save(name ?: URLUtil.guessFileName("https://medimine/download", null, type), type, bytes.inputStream())
    }

    fun failed(message: String) = activity.runOnUiThread {
        if (!activity.isDestroyed) Toast.makeText(activity, message, Toast.LENGTH_LONG).show()
    }

    private fun run(job: () -> Unit) = worker.execute {
        try { job() } catch (e: Exception) { failed(e.message?.takeIf { it.startsWith("Please") } ?: "The file could not be saved.") }
    }

    /** Follows redirects by hand, so the session cookie is only ever sent to Medimine. */
    private fun open(start: String, userAgent: String): HttpURLConnection {
        var url = start
        repeat(6) {
            if (!Site.isOurs(Uri.parse(url))) throw IOException("Not a Medimine address")
            val connection = URL(url).openConnection() as HttpURLConnection
            connection.instanceFollowRedirects = false
            connection.connectTimeout = 20_000
            connection.readTimeout = 60_000
            connection.setRequestProperty("User-Agent", userAgent)
            CookieManager.getInstance().getCookie(url)?.let { connection.setRequestProperty("Cookie", it) }
            when (val code = connection.responseCode) {
                200 -> return connection
                in 300..399 -> {
                    val next = connection.getHeaderField("Location") ?: throw IOException("Bad redirect")
                    url = URL(URL(url), next).toString()
                    connection.disconnect()
                    if (Site.isOldLogin(url) || Site.isStaffLogin(url)) {
                        throw IOException("Please sign in again, then retry the download.")
                    }
                }
                else -> { connection.disconnect(); throw IOException("HTTP $code") }
            }
        }
        throw IOException("Too many redirects")
    }

    private fun fileName(url: String, disposition: String?, type: String): String {
        val given = disposition?.let { Regex("filename=\"?([^\";]+)").find(it)?.groupValues?.get(1)?.trim() }
        return given ?: URLUtil.guessFileName(url, disposition, type.ifBlank { null })
    }

    private fun save(rawName: String, type: String, input: InputStream) {
        val name = rawName.replace(Regex("[\\\\/:*?\"<>|\\p{Cntrl}]"), "_").takeLast(120).ifBlank { "medimine-file" }
        val mime = MimeTypeMap.getSingleton()
            .getMimeTypeFromExtension(name.substringAfterLast('.', "").lowercase())
            ?: type.ifBlank { "application/octet-stream" }
        val uri: Uri
        if (Build.VERSION.SDK_INT >= 29) {
            val resolver = activity.contentResolver
            uri = resolver.insert(MediaStore.Downloads.EXTERNAL_CONTENT_URI, ContentValues().apply {
                put(MediaStore.Downloads.DISPLAY_NAME, name)
                put(MediaStore.Downloads.MIME_TYPE, mime)
                put(MediaStore.Downloads.IS_PENDING, 1)
            }) ?: throw IOException("No Downloads folder")
            try {
                resolver.openOutputStream(uri)!!.use { input.copyTo(it) }
            } catch (e: Exception) {
                resolver.delete(uri, null, null)
                throw e
            }
            resolver.update(uri, ContentValues().apply { put(MediaStore.Downloads.IS_PENDING, 0) }, null, null)
        } else {
            // Older phones would need a storage permission, so keep the file with the app; Open and Share still work.
            val file = File(activity.getExternalFilesDir(Environment.DIRECTORY_DOWNLOADS), name)
            file.outputStream().use { input.copyTo(it) }
            uri = FileProvider.getUriForFile(activity, "${activity.packageName}.files", file)
        }
        activity.runOnUiThread { offer(name, mime, uri) }
    }

    private fun offer(name: String, mime: String, uri: Uri) {
        if (activity.isFinishing || activity.isDestroyed) return
        AlertDialog.Builder(activity)
            .setTitle("File saved")
            .setMessage(if (Build.VERSION.SDK_INT >= 29) "$name is in your Downloads folder." else name)
            .setPositiveButton("Open") { _, _ ->
                launch(Intent(Intent.ACTION_VIEW).setDataAndType(uri, mime))
            }
            .setNeutralButton("Share") { _, _ ->
                val send = Intent(Intent.ACTION_SEND).setType(mime).putExtra(Intent.EXTRA_STREAM, uri)
                send.clipData = ClipData.newRawUri(name, uri)
                launch(Intent.createChooser(send.addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION), name))
            }
            .setNegativeButton("Close", null)
            .show()
    }

    private fun launch(intent: Intent) = try {
        activity.startActivity(intent.addFlags(Intent.FLAG_GRANT_READ_URI_PERMISSION))
    } catch (e: ActivityNotFoundException) {
        failed("No app on this phone can open this file.")
    }
}
