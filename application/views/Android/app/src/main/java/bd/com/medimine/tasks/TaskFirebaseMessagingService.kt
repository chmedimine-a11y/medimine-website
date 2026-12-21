package bd.com.medimine.tasks

import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.Intent
import android.os.Build
import android.provider.Settings
import android.util.Log
import android.view.View
import androidx.core.app.NotificationCompat
import android.widget.RemoteViews
import com.google.firebase.messaging.FirebaseMessagingService
import com.google.firebase.messaging.RemoteMessage
import java.net.HttpURLConnection
import java.net.URL
import org.json.JSONObject

class TaskFirebaseMessagingService : FirebaseMessagingService() {

    override fun onNewToken(token: String) {
        getSharedPreferences("task-app", MODE_PRIVATE).edit().putString("fcm_token", token).apply()
        val authToken = getSharedPreferences("task-app", MODE_PRIVATE).getString("auth_token", null)
        if (!authToken.isNullOrBlank()) Thread { registerToken(authToken, token) }.start()
    }

    override fun onMessageReceived(message: RemoteMessage) {
        val title = message.data["title"] ?: message.notification?.title ?: "New task assigned"
        val body = message.data["body"] ?: message.notification?.body ?: ""
        val assignerName = message.data["assigner_name"] ?: ""
        val roleName = message.data["role_name"] ?: message.data["assigner_role"] ?: ""

        val manager = getSystemService(NotificationManager::class.java)

        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
            val channel = NotificationChannel("tasks", "Tasks", NotificationManager.IMPORTANCE_HIGH).apply {
                setSound(
                    Settings.System.DEFAULT_NOTIFICATION_URI,
                    android.media.AudioAttributes.Builder()
                        .setUsage(android.media.AudioAttributes.USAGE_NOTIFICATION)
                        .build()
                )
                enableVibration(true)
                lockscreenVisibility = android.app.Notification.VISIBILITY_PUBLIC
            }
            manager.createNotificationChannel(channel)
        }

        val taskId = (message.data["action"] ?: message.data["task_id"])?.substringAfter("task:")
        val intent = Intent(this, MainActivity::class.java).apply { putExtra("task_id", taskId) }
        val notificationId = taskId?.toIntOrNull() ?: (System.currentTimeMillis() and 0x7fffffff).toInt()
        val pending = PendingIntent.getActivity(
            this,
            notificationId,
            intent,
            PendingIntent.FLAG_IMMUTABLE or PendingIntent.FLAG_UPDATE_CURRENT
        )

        val notificationView = RemoteViews(packageName, R.layout.notification_task).apply {
            setTextViewText(R.id.notification_title, title)

            // Hide assigner name view if empty to eliminate unwanted vertical gap
            if (assignerName.isNotEmpty()) {
                setTextViewText(R.id.notification_sender, assignerName)
                setViewVisibility(R.id.notification_sender, View.VISIBLE)
            } else {
                setViewVisibility(R.id.notification_sender, View.GONE)
            }

            // Hide role view if empty to eliminate unwanted vertical gap
            if (roleName.isNotEmpty()) {
                setTextViewText(R.id.notification_role, roleName)
                setViewVisibility(R.id.notification_role, View.VISIBLE)
            } else {
                setViewVisibility(R.id.notification_role, View.GONE)
            }

            // Hide body view if empty
            if (body.isNotEmpty()) {
                setTextViewText(R.id.notification_body, body)
                setViewVisibility(R.id.notification_body, View.VISIBLE)
            } else {
                setViewVisibility(R.id.notification_body, View.GONE)
            }

            setImageViewResource(R.id.notification_logo, R.drawable.medimine)
        }

        val notification = NotificationCompat.Builder(this, "tasks")
            .setSmallIcon(R.drawable.medimine) // Note: Replace this with a white alpha vector drawable icon if system icon tint is dark
            .setColor(android.graphics.Color.rgb(13, 78, 125))
            .setPriority(NotificationCompat.PRIORITY_HIGH)
            .setCategory(NotificationCompat.CATEGORY_MESSAGE)
            .setVisibility(NotificationCompat.VISIBILITY_PUBLIC)
            .setDefaults(NotificationCompat.DEFAULT_SOUND or NotificationCompat.DEFAULT_VIBRATE)
            .setContentTitle(title)
            .setCustomContentView(notificationView)
            .setCustomBigContentView(notificationView)
            .setStyle(NotificationCompat.DecoratedCustomViewStyle())
            .setWhen(System.currentTimeMillis())
            .setShowWhen(true)
            .setContentIntent(pending)
            .setAutoCancel(true)
            .setGroup("medimine_tasks")
            .build()

        manager.notify(notificationId, notification)
    }

    private fun registerToken(authToken: String, token: String) {
        val connection = (URL("https://medimine.com.bd/api/task/device-token").openConnection() as HttpURLConnection).apply {
            requestMethod = "POST"
            doOutput = true
            setRequestProperty("Authorization", "Bearer $authToken")
            setRequestProperty("Content-Type", "application/json")
        }
        try {
            connection.outputStream.use { it.write(JSONObject(mapOf("token" to token)).toString().toByteArray()) }
            val responseCode = connection.responseCode
            val response = (if (responseCode in 200..299) connection.inputStream else connection.errorStream)?.bufferedReader()?.use { it.readText() }.orEmpty()
            if (responseCode !in 200..299) throw IllegalStateException("HTTP $responseCode $response")
            Log.i("TaskNotifications", "FCM token registered: $response")
        } catch (exception: Exception) {
            Log.e("TaskNotifications", "FCM token registration failed", exception)
        } finally {
            connection.disconnect()
        }
    }
}