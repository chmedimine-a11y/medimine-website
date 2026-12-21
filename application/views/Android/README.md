# Medimine Tasks Android app

This is a Kotlin/Jetpack Compose client for the mobile API under `api/task/*`.

1. In Firebase Console, select project `medimine-task-management-alert`.
2. Add an Android app with package name `bd.com.medimine.tasks`.
3. Download that Android app's real `google-services.json` and replace `app/google-services.json`. It must contain a real API key, not `dummy_key`.
4. Keep `config/medimine-task-management-alert-firebase-adminsdk-fbsvc-c1089b70e1.json` only on the PHP server. It is a server service-account credential, not an Android config file.
5. Enable Firebase Cloud Messaging API in Google Cloud and make sure the PHP server has cURL and OpenSSL enabled.
6. Set `API_BASE_URL` in `app/src/main/java/bd/com/medimine/tasks/MainActivity.kt` to the HTTPS URL of this installation.
7. Apply `database/migrations/20260920_add_staff_device_tokens.sql`. For an existing malformed table, apply `database/migrations/20260921_repair_staff_device_tokens.sql` once.
8. Run `./gradlew assembleDebug`, install the APK, allow notifications, and log in once. Confirm the token with `SELECT * FROM staff_device_tokens;`.

The Firebase Admin service-account JSON stays on the PHP server. Never copy it into this Android project or ship it in an APK.