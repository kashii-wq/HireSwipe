# HireSwipe (test copy)

Your current site and database are not touched if you follow these steps.

## Install (Windows XAMPP)
1. Start Apache and MySQL.
2. Extract so that `C:\xampp\htdocs\HireSwipeTest\index.php` exists.
3. Open http://localhost/phpmyadmin, click New, create `hireswipe_test`.
4. Choose ONE:
   - Empty test site: select `hireswipe_test`, Import `hireswipe_database.sql`. Optionally import `demo_data.sql` (employer@demo.com, seeker@demo.com, seeker2@demo.com; password Demo@123).
   - Copy of your data: export your current database (Export tab), select `hireswipe_test`, import that export, then import `migration.sql`. Also copy your old `uploads` folder into HireSwipeTest.
5. Open http://localhost/HireSwipeTest/

Database settings are in `config.php` (timezone there is Asia/Kolkata). Do not put demo accounts on a public server.

## Google Sign-In (needs your own Google account)
1. Go to https://console.cloud.google.com and create a project.
2. Open Google Auth Platform, set the app name and support email, choose External, and add your Gmail under Audience > Test users.
3. Create a client: type Web application. Authorised redirect URI, exactly: `http://localhost/HireSwipeTest/google.php`
4. Copy `google_config.sample.php` to `google_config.php` and paste the Client ID and Client Secret. Never share that file.
5. cURL must be on (XAMPP default: `extension=curl` in php.ini).

An existing password user signs in, opens Profile and clicks Link Google. New Google users choose a role.

## Phone OTP
Profile > Verify phone. The test code is shown on screen (no SMS), lasts 5 minutes, 5 attempts.

## Interviews
Employer: accept an application, then schedule. Reschedule keeps the link; Cancel hides it.
Limits: meet.jit.si may require the first person (the host) to sign in. Anyone with a link can open the room, and cancelling cannot close a room already shared.

## Not tested
No PHP or MySQL was available, so nothing has been run. Test: sign up, login, profile, post/edit job, apply, match, invite, accept, OTP (wrong and right code), Google, schedule, reschedule, cancel, notifications.
Other limits: map, payments and Facebook are placeholders; most older forms have no CSRF protection, so keep this local.
