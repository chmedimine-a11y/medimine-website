# Medimine ERP Deployment Workflow

## Branches

- `main`: stable integration branch.
- `production`: code that is allowed to go live.
- `dev/<your-name>`: your working branch.
- `dev/<other-developer-name>`: other developer's working branch.

Do not push unfinished work directly to `production`.

## Before first GitHub push

1. Keep the latest Hostinger `public_html` backup and database export in a safe local folder.
2. Create a private GitHub repository, for example `medimine-erp`.
3. Push this project from `C:\Medimine ERP\public_html`.
4. Confirm that ignored files are not uploaded:
   - `application/config/database.php`
   - `application/config/license.php`
   - `uploads/`
   - `backup/`
   - `temp/`
   - zip/sql backup files

## Developer workflow

1. Pull latest `main`.
2. Create or switch to your own branch, for example `dev/medimine-hr`.
3. Make changes locally.
4. Test locally.
5. Push your branch.
6. Open a pull request into `main`.
7. Resolve conflicts with the other developer before merge.

## Database workflow

Database structure changes must be committed as SQL files in:

`database/migrations/`

Run migration files first on staging, then on live.

For the current HR work, run:

`database/migrations/20260512_001_hr_system.sql`

Do not commit live patient, payroll, salary, attendance, password, or uploaded-file data to GitHub.

## Production deploy

1. Export the live database again immediately before deployment.
2. Merge tested code into `production`.
3. Run new SQL migrations on live database.
4. Deploy the `production` branch to Hostinger.
5. Test:
   - Login
   - User Directory
   - Employee Master
   - My HR Profile
   - Attendance Import
   - Leave Apply
   - Payroll
   - Chamber Doctors
   - HR Dashboard

