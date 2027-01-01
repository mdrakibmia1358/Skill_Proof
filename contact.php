<?php
require_once __DIR__ . "/auth_system/session.php";
sp_start_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillProof | Contact</title>
    <link rel="stylesheet" href="/assets/css/tailwind.css?v=20261110">
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>
<body class="sp-v3 sp-public sp-information bg-slate-50 text-slate-800 font-sans">
    <header class="bg-slate-950 text-white">
        <nav aria-label="Main navigation" class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="/home.php" class="sp-brand text-2xl font-extrabold"><img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44"><span>SkillProof</span></a>
            <div class="flex flex-wrap gap-4 text-sm font-semibold">
                <a href="/home.php">Home</a>
                <a href="/about.php">About</a>
                <a href="/contact.php">Contact</a>
                <a href="/privacy.php">Privacy</a>
            </div>
        </nav>
    </header>
    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-6">
        <section class="sp-information-hero bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white rounded-3xl p-6 sm:p-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold">Contact SkillProof</h1>
            <p class="mt-4 text-slate-300 leading-8">Project contact information for the academic prototype. This project does not provide a public support mailbox.</p>
        </section>
        <article class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-8 shadow-sm space-y-5">
            <h2 class="text-xl font-bold">Project support</h2>
            <p>SkillProof Project Team</p>
            <div class="bg-blue-50 border border-slate-200 rounded-xl p-4 space-y-2">
                <p class="text-sm font-bold">Project repository</p>
                <a href="https://github.com/mdrakibmia1358/Skill_Proof" class="text-blue-700 font-bold underline">View SkillProof on GitHub</a>
                <p class="text-sm text-slate-700">The repository provides project information and source code. No private public-facing support channel is currently provided. Do not post account data or sensitive information publicly.</p>
            </div>

            <div class="bg-blue-50 border border-slate-200 rounded-xl p-4">
                <strong>Do not send passwords, access tokens, or sensitive personal information.</strong>
            </div>
            <p><a href="/about.php" class="text-blue-700 font-bold underline">About SkillProof</a> · <a href="/privacy.php" class="text-blue-700 font-bold underline">Privacy &amp; data use</a></p>
        </article>
    </main>
    <footer class="bg-slate-950 text-slate-400 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-wrap justify-between gap-4 text-sm">
            <p>SkillProof · Independent academic project</p>
            <div class="flex flex-wrap gap-4">
                <a href="/about.php">About</a>
                <a href="/contact.php">Contact</a>
                <a href="/privacy.php">Privacy &amp; data use</a>
                <a href="https://github.com/mdrakibmia1358/Skill_Proof">Source code</a>
            </div>
        </div>
    </footer>
</body>
</html>
