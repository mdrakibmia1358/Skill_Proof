# SkillProof — V3.2

SkillProof is an evidence-based developer assessment platform that evaluates developers using real GitHub activity instead of self-reported CV claims.

## Project Overview

The platform analyzes public GitHub repository information, project structure, language usage and documentation to generate evidence-based skill estimates and a Developer Trust Score. SkillProof is an independent academic prototype, not a professional certification or a guarantee of developer competence.

## Main Features

- Developer registration and secure authentication
- Role-based Developer and Recruiter dashboards
- Public GitHub evidence analysis
- Skill scores, assessment dimensions and learning-gap recommendations
- Saved assessment history and manual GitHub synchronization
- Recruiter search and downloadable PDF reports
- Project information and privacy notices
- Responsive V3 interface and Logo C branding

## V3.2 Security Improvements

- Password hashing and prepared SQL statements
- CSRF protection and server-side input validation
- Strict Developer/Recruiter authorization
- Database-backed login rate limiting
- Five-minute inactivity timeout and session ID rotation
- Secure, HttpOnly and SameSite session cookie policy
- Transaction-based analysis persistence
- Private file access protection
- Authenticated PDF downloads with no-store cache policy

These are implemented and locally tested safeguards, not an independent
security certification or confirmation of public hosting security.

## Pages

- `home.php` - Homepage (also served by `index.php`)
- `skills.php`, `recruiter.php` - Public feature pages
- `auth_system/login.php`, `auth_system/register.php` - Account access
- `auth_system/dashboard.php`, `auth_system/recruiter_dashboard.php` - Role-specific dashboards
- `auth_system/profile.php` - Account profile
- `assets/css/tailwind.css` - Compiled production stylesheet
- `about.php`, `contact.php`, `privacy.php` - Project information and data-use notices
- `assets/css/skillproof-v3.css` - V3 branding and interface styling
- `auth_system/report_layout.php` - PDF assessment report layout
- `styles.css` - Supplementary stylesheet

## Technologies Used

- HTML5
- CSS3
- Flexbox
- CSS Grid
- Media Query
- PHP and MySQL
- Tailwind CSS v3 (compiled locally with Node.js)
- Git and GitHub

## Team Members

| Role | Name |
|---|---|
| Team Leader | Md. Rakib Mia |
| Member | Nondini Ghosh |
| Member | Sumaiya Khatun |
| Member | Maria Eyamin |

## Week 2 Lab Work

This repository includes:

- Shared GitHub repository setup
- Feature branch workflow
- Individual team member contributions
- Pull request based collaboration
- Responsive dashboard design
- Merge conflict simulation and resolution proof

## Week 3 Lab Work — Client-Side Interactivity & DOM Mechanics

The earlier frontend prototype demonstrated:

- Real-time form validation and email format checks
- Password strength indicators
- Reusable component-based card rendering
- Responsive Tailwind CSS styling

The original demonstration files remain in Git history. V3.2 uses
the integrated PHP application instead of standalone frontend demos.

## Week 4 Lab Work — Server-Side Basics & State Management

Implemented in [`auth_system/`](auth_system):

- `login.php` — server-side form validation, `password_verify()` authentication, `session_regenerate_id(true)` on login (session fixation protection)
- `dashboard.php` — session-guarded route; unauthenticated requests redirect to `login.php`; five-minute inactivity timeout through the shared session helper
- `logout.php` — unsets session variables, clears the session cookie, and destroys the server-side session file

## Week 5 Lab Work — Database Design, SQL & Midterm Prototype

- Normalized (3NF) relational schema in [`schema.sql`](schema.sql): `users`, `skill_analyses`, `skill_scores`, `dimension_scores`, `learning_gaps`, `recruiter_reports` — with relational constraints
- Entity-Relationship Diagram (Mermaid.js) in [`docs/Project_SRS.md`](docs/Project_SRS.md)
- `auth_system/db_connect.php` — PDO connection layer used by all server-side scripts, with prepared statements throughout for CRUD operations
- Midterm Prototype Demo: normalized database + responsive front-end + PHP/MySQL connectivity + active GitHub branch/PR workflow across all team members

## Week 6 Lab Work — Database Integration & Web Application Security

This week's tasks were distributed among all team members using dedicated feature branches. All branches will be merged into the main repository via Pull Requests (PRs).

| Member | GitHub Username | Assigned Task | Branch Name |
|---|---|---|---|
| Rakib (Leader) | mdrakibmia1358 | Audited `db_connect.php` PDO configuration, added error logging, added `.gitattributes` for cross-platform (Ubuntu/Windows) line-ending consistency, coordinated PR merges | `feature/week6-db-security-rakib` |
| Nondini | nandinighosh225-crypto | Verified `login.php` prepared statements, `password_verify()`, and session regeneration against SQL Injection payloads | `feature/week6-login-security-nondini` |
| Sumaiya | himu903 | Verified `register.php` password hashing (`password_hash`) and duplicate-email prepared statement checks | `feature/week6-register-security-sumaiya` |
| Maria | Maria3577 | Fixed debug error output in `profile.php`, verified `htmlspecialchars()` output escaping and parameterized profile `UPDATE` query against XSS payloads | `feature/week6-profile-xss-maria` |

Full evidence and screenshots for each requirement are documented in [`docs/week6-security-proof.md`](docs/week6-security-proof.md).

Security measures implemented this week:
- PDO with `ERRMODE_EXCEPTION` and disabled emulated prepares
- Parameterized queries (prepared statements) across all SQL operations
- Passwords hashed with `password_hash()` / verified with `password_verify()`
- Session ID regeneration on login (session fixation protection)
- Output escaping with `htmlspecialchars()` to prevent XSS

## How to Run

Serve this PHP application using PHP and MySQL or MariaDB.

For fresh installations, import `deployment/schema-production.sql` followed
by `database/01-add-login-rate-limits.sql` into a new database.

For an existing installation, use only the required additive migration.
Never import the development `schema.sql` over existing user data.

See [DEPLOYMENT.md](DEPLOYMENT.md) for configuration, local testing,
InfinityFree deployment and upgrade instructions.

The compiled production CSS is included at `assets/css/tailwind.css`. All
Tailwind pages load this local file; no runtime Tailwind CDN is required.

To change styles, install Node.js 20+ and run:

```sh
npm ci
npm run build:css
```

Use `npm run watch:css` while editing. Tailwind is pinned to **v3.4.17** and scans
PHP, HTML and JavaScript, excluding dependencies and tests. Its configuration
preserves the dynamic status/validation palette in a small explicit safelist.
Keep conditional classes as full strings (`bg-green-500`); arbitrary percentage
bar widths remain inline styles. Edit `assets/css/tailwind.input.css` or page
classes, then rebuild; do not edit the generated CSS by hand.

V3 interface styling is maintained in `assets/css/skillproof-v3.css`.
Run the regression checks described in [tests/README.md](tests/README.md),
including mobile viewport and local CSS checks, before uploading an update.
