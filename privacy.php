<?php
require_once __DIR__ . "/auth_system/session.php";
sp_start_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillProof | Privacy and data use</title>
    <link rel="stylesheet" href="assets/css/tailwind.css?v=20261110">
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>
<body class="sp-v3 sp-public sp-privacy bg-slate-50 text-slate-800 font-sans">
    <header class="bg-slate-950 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-5 flex flex-wrap items-center justify-between gap-4">
            <a href="/home.php" class="sp-brand text-2xl font-extrabold"><img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44"><span>SkillProof</span></a>
            <a href="/home.php" class="text-sm font-bold">Back to home</a>
        </div>
    </header>
    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <article class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-8 shadow-sm space-y-5">
            <h1 class="text-3xl font-extrabold text-slate-900">Privacy &amp; data use</h1>
            <p class="text-slate-600">SkillProof is an academic project prototype for evidence-based developer assessment. It is not an official GitHub service, an accredited certification provider, or a guarantee of employment or skills.</p>
            <h2 class="text-xl font-bold">Information collected</h2>
            <p>Registration stores your name, email address, GitHub username, account role, and a password hash. Your profile may include an optional bio. Analyses store public GitHub evidence, scores, and analysis timestamps. Recruiter report events are also recorded.</p>
            <h2 class="text-xl font-bold">How information is used and shared</h2>
            <p>We use this information to manage accounts, display profiles, assess publicly available GitHub activity, and generate reports. SkillProof requests public repository data through GitHub's API; it does not need your GitHub password. Enter only a username you are authorized to use. Ownership is not verified.</p>
            <p>Authorized recruiter accounts may view developer names, emails, GitHub usernames, bios and assessment results, and download reports. Reports may be retained by their recipients outside this site. Results are estimates, not independently verified credentials.</p>
            <h2 class="text-xl font-bold">Cookies and security</h2>
            <p>A session cookie supports login and session security. Login attempt counters use hashed combinations of client IP address and account identifier to limit repeated attempts. These hashes are not anonymous data. Old counters are periodically removed. The hosting provider may collect its own service and access logs.</p>
            <p>Choose a unique SkillProof password; do not enter credentials for GitHub, email, your university, or other services. Do not upload sensitive personal information or confidential project material.</p>
            <h2 class="text-xl font-bold">Your information</h2>
            <p>You can update your bio and GitHub username from your profile. For questions, corrections or deletion requests, use your existing private contact channel with the project maintainers. The <a href="/contact.php" class="text-blue-700 font-bold underline">Contact page</a> provides project repository information, not a private support service. A public private-data support channel and a formal retention policy have not yet been established. Do not post account data or passwords publicly.</p>
        <p><a href="/about.php" class="text-blue-700 font-bold underline">About SkillProof</a> · <a href="/contact.php" class="text-blue-700 font-bold underline">Contact information</a></p>
        </article>
    </main>
</body>
</html>
