# Medimine Admin Android app

Opens the staff admin area of medimine.com.bd, HAO administration and the MHS portal in one app.
Pages come live from the website, so a change to the admin area shows in the app without a new version.
Staff sign in with their normal account, and the website decides what each role may see.
(The separate Medimine Tasks app is in `application/views/Android`.)

- `Site.kt`: the addresses and the home screen shortcuts. Edit this to add or remove a tile.
- `MainActivity.kt`: screens, tabs, web pages, uploads, printing, sign-out.
- `Downloads.kt`: saves files to the phone. `AppLock.kt`: fingerprint / PIN lock.
- `assets/page.js`: gives web pages working print buttons and file exports.

## Build

1. Create `local.properties` with `sdk.dir=<Android SDK folder>`.
2. For an installable release, copy `keystore.properties` next to this file. It names the signing key
   and its password. Neither is in git. Every update must be signed with the same key, or phones
   refuse to install it over the old version.
3. Raise `versionCode` and `versionName` in `app/build.gradle.kts`.
4. Run `./gradlew assembleRelease`. The file is `app/build/outputs/apk/release/app-release.apk`.

To try it against a local test server: `./gradlew assembleDebug -PsiteUrl=http://10.0.2.2:8000`.
