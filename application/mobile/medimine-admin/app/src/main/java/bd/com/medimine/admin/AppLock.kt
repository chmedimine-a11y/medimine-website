package bd.com.medimine.admin

import android.os.SystemClock
import androidx.appcompat.app.AppCompatActivity
import androidx.biometric.BiometricManager
import androidx.biometric.BiometricManager.Authenticators.BIOMETRIC_WEAK
import androidx.biometric.BiometricManager.Authenticators.DEVICE_CREDENTIAL
import androidx.biometric.BiometricPrompt
import androidx.core.content.ContextCompat

/** Asks for the phone's own fingerprint, face or PIN on opening, and again after a few minutes away. */
class AppLock(private val activity: AppCompatActivity, private val onChange: (locked: Boolean) -> Unit) {
    private val prefs = activity.getSharedPreferences("app", 0)
    private val methods = BIOMETRIC_WEAK or DEVICE_CREDENTIAL
    private var leftAt = 0L
    private var asking = false
    private var locked = true
    private var refusedAt = -REFUSED_PAUSE_MS

    val available get() = BiometricManager.from(activity).canAuthenticate(methods) == BiometricManager.BIOMETRIC_SUCCESS

    var enabled: Boolean
        get() = prefs.getBoolean("lock", true)
        set(value) = prefs.edit().putBoolean("lock", value).apply()

    fun left() { if (!locked) leftAt = SystemClock.elapsedRealtime() }

    fun returned() {
        if (!enabled || !available) return set(false)
        if (!locked && SystemClock.elapsedRealtime() - leftAt < AWAY_LIMIT_MS) return
        set(true)
        // On older phones the PIN screen is a separate screen; do not reopen it straight after a cancel.
        if (SystemClock.elapsedRealtime() - refusedAt > REFUSED_PAUSE_MS) ask()
    }

    fun ask() {
        if (asking) return
        asking = true
        val prompt = BiometricPrompt(activity, ContextCompat.getMainExecutor(activity),
            object : BiometricPrompt.AuthenticationCallback() {
                override fun onAuthenticationSucceeded(result: BiometricPrompt.AuthenticationResult) {
                    asking = false
                    leftAt = SystemClock.elapsedRealtime()
                    set(false)
                }
                override fun onAuthenticationError(code: Int, message: CharSequence) {
                    asking = false
                    refusedAt = SystemClock.elapsedRealtime()
                }
            })
        prompt.authenticate(BiometricPrompt.PromptInfo.Builder()
            .setTitle("Unlock Medimine Admin")
            .setAllowedAuthenticators(methods)
            .build())
    }

    private fun set(value: Boolean) { locked = value; onChange(value) }

    private companion object {
        const val AWAY_LIMIT_MS = 5 * 60 * 1000L
        const val REFUSED_PAUSE_MS = 1500L
    }
}
