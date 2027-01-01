<?php
require_once __DIR__ . "/auth_system/session.php";
sp_start_session();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SkillProof | About</title>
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
    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-6">
        <section class="sp-information-hero bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white rounded-3xl p-6 sm:p-10">
            <p class="text-sm text-blue-100 font-semibold mb-4">Independent academic project</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold">About SkillProof</h1>
            <p class="mt-4 text-slate-300 leading-8 max-w-2xl">SkillProof is an academic prototype that helps developers and recruiters explore technical skills through public GitHub project evidence.</p>
        </section>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <article class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-8 space-y-4 shadow-sm">
                <h2 class="text-xl font-bold">How assessments work</h2>
                <p>SkillProof analyses public repository information, project structure and documentation to produce automated skill estimates and identify potential learning gaps. Users can save an analysis and review its evidence.</p>
                <p>Scores are not professional certifications, guarantees of competence or hiring recommendations. GitHub account ownership is not verified.</p>
                <a href="/skills.php" class="text-blue-700 font-bold underline">Explore the assessment features</a>
            </article>
            <article class="bg-white border border-slate-200 rounded-3xl p-5 sm:p-8 space-y-4 shadow-sm">
                <h2 class="text-xl font-bold">Who runs SkillProof</h2>
                <p>SkillProof Project Team — developers and maintainers of this academic prototype.</p>
                <p>SkillProof is independently developed and is not operated, endorsed or affiliated with GitHub or any university's official account system.</p>
                <a href="https://github.com/mdrakibmia1358/Skill_Proof" class="text-blue-700 font-bold underline">View the project source code</a>
            </article>
        </div>
        <section class="bg-blue-50 rounded-2xl border border-slate-200 p-5 sm:p-6 space-y-3">
            <h2 class="text-xl font-bold">Your account and data</h2>
            <p>Use a unique password for SkillProof. We never need your GitHub password. A GitHub username is used to retrieve publicly available project information.</p>
            <p><a href="/privacy.php" class="text-blue-700 font-bold underline">Privacy &amp; data use</a> · <a href="/contact.php" class="text-blue-700 font-bold underline">Project contact information</a></p>
        </section>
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
