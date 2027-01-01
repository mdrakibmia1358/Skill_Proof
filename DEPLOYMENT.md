# SkillProof V3.2 — Deployment Guide

SkillProof requires PHP and MySQL/MariaDB. Static-only hosting cannot
provide the application's authentication or database functionality.

## Fresh installation

1. Create a new database in the hosting control panel.
2. Import `deployment/schema-production.sql`.
3. Import `database/01-add-login-rate-limits.sql`.
4. Configure the application's database connection using
   `auth_system/db_config.example.php` as a template for
   `auth_system/db_config.local.php`.
5. Use the actual host-assigned database hostname, database name,
   username and password. InfinityFree's database host is not localhost
   on the live hosting account.
6. Keep real credentials private and outside Git version control.
7. Verify HTTPS before accepting account credentials.

## Upgrade an existing installation

1. Create a fresh, private backup of all website files and the database.
2. Check the existing database schema and confirm the correct database.
3. Apply `database/01-add-login-rate-limits.sql` only if required.
4. Never import the development `schema.sql` into an existing live
   database. It contains destructive development setup statements.
5. Preserve existing user data and production database configuration.
6. Review host-specific access rules before replacing `.htaccess`.

## Runtime files to deploy

Upload only the intended application files, preserving their paths:

- Root `.htaccess`
- `index.php`, `home.php`, `skills.php`, `recruiter.php`
- `about.php`, `contact.php`, `privacy.php`, `styles.css`
- Compiled `assets/css/tailwind.css`
- `assets/css/skillproof-v3.css`
- `assets/js/navigation.js`
- `assets/brand/skillproof-mark.png`
- Runtime PHP files, access rules, engine and vendor files
  under `auth_system/`

Preserve the existing private database configuration and Google ownership
verification file when upgrading. Do not upload the example configuration
to the public runtime directory.

Do not upload Git history, database backups, development schemas,
SQL migrations, tests, npm files, logs or project documentation to htdocs.

The old standalone HTML demo files and dashboard-app directory are not
part of V3.2. Remove them from hosting only after confirming the backup
and checking that they are not used by any legitimate live feature.

## Local verification

Use a separate database and synthetic test accounts.

Check registration, authentication, role authorization, CSRF, login
rate limits, session expiry and rotation, saved analysis persistence,
PDF reports and database integrity.

Use isolated Apache HTTPS staging to verify cookie flags and access
restrictions. PHP's built-in server is for local development and does
not enforce Apache .htaccess rules.

## Live verification

After a controlled deployment, verify:

- Homepage and public project information pages
- Both login.php and login.php?i=1
- Compiled local CSS and JavaScript
- HTTPS and secure session cookie policy
- Authenticated Developer and Recruiter access
- Unauthorized report access blocking
- PDF response cache policy
- Sensitive files and directory listing restrictions
- Unexpected files, redirects and server errors

The project does not currently advertise a public support mailbox
or private account-support service. Do not represent demo contact
information as a working support channel. Resolve account-data handling
and support arrangements before unrestricted public registration.

## Google Safe Browsing

A local test pass or Search Console live URL accessibility check is
not security clearance.

Investigate the site-wide issue, fix the actual live content and verify
the results before requesting a security review through Search Console.
Do not submit repeated review requests while a review is pending.

Official guidance:
https://support.google.com/webmasters/answer/9044101

InfinityFree does not automatically deploy this repository. GitHub
updates and website file uploads are separate operations.

SkillProof is an academic prototype, not a security-certified
production service.
