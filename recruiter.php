<?php
require_once __DIR__ . "/auth_system/session.php";
sp_start_session();
$is_logged_in = isset($_SESSION["user_email"]);
$dashboard_link = (($_SESSION["user_role"] ?? "") === "Recruiter") ? "auth_system/recruiter_dashboard.php" : "auth_system/dashboard.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillProof - Recruiter Portal</title>
    <link rel="stylesheet" href="assets/css/tailwind.css?v=20261110">
    <script src="assets/js/navigation.js?v=20261110" defer></script>
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>

<body class="sp-v3 sp-public bg-slate-50 text-slate-800 font-sans">

    <!-- Navigation -->
    <header class="bg-slate-950 text-white sticky top-0 z-50 shadow-lg">
        <nav aria-label="Main navigation" class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-3">

            <a href="home.php" class="flex shrink-0 items-center gap-3">
                <img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44">

                <div>
                    <h1 class="text-2xl font-extrabold tracking-wide leading-none">SkillProof</h1>
                    <p class="text-[11px] text-slate-400 mt-1">Developer Assessment</p>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-8 text-sm">
                <a href="home.php" class="text-slate-300 hover:text-white">Home</a>
                <a href="home.php#features" class="text-slate-300 hover:text-white">Features</a>
                <a href="home.php#process" class="text-slate-300 hover:text-white">How It Works</a>
                <a href="skills.php" class="text-slate-300 hover:text-white">Skills</a>
                <a href="recruiter.php" class="text-white font-semibold">Recruiters</a>
                <?php if ($is_logged_in): ?>
                    <a href="<?php echo $dashboard_link; ?>" class="text-slate-300 hover:text-white">Dashboard</a>
                    <a href="auth_system/profile.php" class="text-slate-300 hover:text-white">Profile</a>
                    <a
                        href="auth_system/logout.php"
                        class="bg-red-600 hover:bg-red-500 text-white px-5 py-2.5 rounded-xl font-bold transition"
                    >
                        Logout
                    </a>
                <?php else: ?>
                    <a href="/auth_system/login.php" class="text-slate-300 hover:text-white">Recruiter Login</a>
                    <a
                        href="/auth_system/login.php"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl font-bold transition"
                    >
                        Login
                    </a>
                <?php endif; ?>
            </div>

            <button id="menuButton" type="button" data-menu-breakpoint="1024" aria-controls="mobileMenu" aria-expanded="false" class="lg:hidden shrink-0 min-h-[44px] bg-slate-800 px-3 py-2 rounded-lg text-sm">
                Menu
            </button>
        </nav>

        <div id="mobileMenu" class="hidden lg:hidden max-h-[calc(100dvh-80px)] overflow-y-auto border-t border-slate-800 px-4 sm:px-6 pb-4 space-y-2 text-sm">
            <a href="home.php" class="block py-3 text-slate-300">Home</a>
            <a href="home.php#features" class="block py-3 text-slate-300">Features</a>
            <a href="home.php#process" class="block py-3 text-slate-300">How It Works</a>
            <a href="skills.php" class="block py-3 text-slate-300">Skills</a>
            <a href="recruiter.php" class="block py-3 text-white font-semibold">Recruiters</a>
            <?php if ($is_logged_in): ?>
                <a href="<?php echo $dashboard_link; ?>" class="block py-3 text-slate-300">Dashboard</a>
                <a href="auth_system/profile.php" class="block py-3 text-slate-300">Profile</a>
                <a href="auth_system/logout.php" class="block py-3 text-red-300 font-bold">Logout</a>
            <?php else: ?>
                <a href="/auth_system/login.php" class="block py-3 text-slate-300">Recruiter Login</a>
                <a href="/auth_system/login.php" class="block py-3 text-blue-300 font-bold">Login</a>
            <?php endif; ?>
        </div>
    </header>
    <aside class="bg-blue-50 border-b border-slate-200 text-slate-700 px-4 py-3 text-sm text-center">
        <strong>Academic project prototype.</strong> SkillProof analyzes public GitHub evidence; it does not verify account ownership or guarantee qualifications.
        <a href="/privacy.php" class="text-blue-700 font-bold underline">Privacy &amp; data use</a>
    </aside>

    <!-- Hero -->
    <section class="bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-16 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

            <div>
                <span class="inline-block bg-white/10 border border-white/10 rounded-full px-4 py-2 text-sm text-blue-100 mb-6">
                    Recruiter Trust Dashboard
                </span>

                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight">
                    Explore developer skills through public project evidence.
                </h2>

                <p class="mt-6 text-slate-300 leading-8 max-w-2xl">
                    SkillProof helps recruiters review trusted developer profiles, skill evidence,
                    verification status, and GitHub-backed technical activity before shortlisting candidates.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row sm:flex-wrap gap-4 text-center">
                    <a
                        href="<?php echo $is_logged_in ? $dashboard_link : '/auth_system/login.php'; ?>"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-7 py-3 rounded-xl font-bold transition"
                    >
                        Recruiter Login
                    </a>

                    <a
                        href="skills.php"
                        class="bg-white text-blue-950 px-7 py-3 rounded-xl font-bold hover:bg-blue-50 transition"
                    >
                        View Skills
                    </a>
                </div>
            </div>

            <div class="bg-white text-slate-800 rounded-3xl p-5 sm:p-8 shadow-2xl border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Example Recruiter Overview</h3>
                        <p class="text-sm text-slate-500 mt-1">Illustrative workflow preview — not actual usage data</p>
                    </div>

                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                        Example
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-8">
                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">Scores</p>
                        <p class="text-xs text-slate-500 mt-1">Evidence indicators</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">Skills</p>
                        <p class="text-xs text-slate-500 mt-1">Skill analysis</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">Reports</p>
                        <p class="text-xs text-slate-500 mt-1">PDF summaries</p>
                    </div>
                </div>

                <div class="mt-8 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 border rounded-xl p-4">
                        <div>
                            <p class="font-bold">Frontend Developer</p>
                            <p class="text-xs text-slate-500 mt-1">HTML, CSS, JavaScript</p>
                        </div>
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                            Verified
                        </span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-50 border rounded-xl p-4">
                        <div>
                            <p class="font-bold">Backend Developer</p>
                            <p class="text-xs text-slate-500 mt-1">PHP, SQL, Session</p>
                        </div>
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                            Review
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Recruiter Features -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-16">

        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                Recruiter Features
            </h2>

            <p class="mt-4 text-slate-500">
                SkillProof reduces hiring uncertainty by connecting candidate claims with real project evidence.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-blue-100 text-blue-700 rounded-xl flex items-center justify-center font-extrabold">
                    1
                </div>

                <h3 class="text-xl font-bold mt-5">Verified Profiles</h3>

                <p class="text-sm text-slate-500 mt-3 leading-6">
                    Recruiters can review developer profiles with verified skills, trust score, and evidence history.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-green-100 text-green-700 rounded-xl flex items-center justify-center font-extrabold">
                    2
                </div>

                <h3 class="text-xl font-bold mt-5">Evidence Review</h3>

                <p class="text-sm text-slate-500 mt-3 leading-6">
                    Skill claims are linked with real project work, repository activity, and documentation quality.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="w-12 h-12 bg-orange-100 text-orange-700 rounded-xl flex items-center justify-center font-extrabold">
                    3
                </div>

                <h3 class="text-xl font-bold mt-5">Better Shortlisting</h3>

                <p class="text-sm text-slate-500 mt-3 leading-6">
                    Recruiters can shortlist candidates based on verified skill evidence instead of only CV claims.
                </p>
            </div>
        </div>

        <!-- Candidate Table -->
        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-8 mt-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold tracking-widest text-blue-600 uppercase">
                        Example Candidate Insights
                    </span>

                    <h2 class="text-2xl font-extrabold text-slate-900 mt-2">
                        Developer Review List
                    </h2>

                    <p class="text-slate-500 mt-2">
                        This example table uses fictional candidates and illustrative scores only; it is not a list of real users.
                    </p>
                </div>

                <a
                    href="<?php echo $is_logged_in ? $dashboard_link : '/auth_system/login.php'; ?>"
                    class="shrink-0 text-center bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-xl font-bold text-sm"
                >
                    Recruiter Login
                </a>
            </div>

            <div class="overflow-x-auto mt-8" tabindex="0" role="region" aria-label="Scrollable candidate table">
                <table class="w-full min-w-[560px] text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="text-left px-4 py-3">Candidate</th>
                            <th class="text-left px-4 py-3">Top Skill</th>
                            <th class="text-left px-4 py-3">Trust Score</th>
                            <th class="text-left px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-4 font-semibold">Example A</td>
                            <td class="px-4 py-4 text-slate-600">JavaScript</td>
                            <td class="px-4 py-4 font-semibold">87%</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-semibold">Example B</td>
                            <td class="px-4 py-4 text-slate-600">PHP</td>
                            <td class="px-4 py-4 font-semibold">78%</td>
                            <td class="px-4 py-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Under Review</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-semibold">Example C</td>
                            <td class="px-4 py-4 text-slate-600">Git & GitHub</td>
                            <td class="px-4 py-4 font-semibold">88%</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- CTA -->
        <section class="bg-slate-950 text-white rounded-3xl p-5 sm:p-10 md:p-14 text-center shadow-xl mt-12">
            <h2 class="text-3xl md:text-4xl font-extrabold">
                Find trusted developers faster.
            </h2>

            <p class="text-slate-300 mt-4 max-w-2xl mx-auto">
                Use SkillProof to review verified skills, evidence records, and trust-based developer profiles.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row justify-center gap-4 sm:flex-wrap text-center">
                <?php if ($is_logged_in): ?>
                    <a
                        href="<?php echo $dashboard_link; ?>"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-7 py-3 rounded-xl font-bold transition"
                    >
                        Go to Dashboard
                    </a>

                    <a
                        href="auth_system/logout.php"
                        class="bg-white text-slate-950 px-7 py-3 rounded-xl font-bold hover:bg-slate-100 transition"
                    >
                        Logout
                    </a>
                <?php else: ?>
                    <a
                        href="/auth_system/login.php"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-7 py-3 rounded-xl font-bold transition"
                    >
                        Recruiter Login
                    </a>

                    <a
                        href="/auth_system/login.php"
                        class="bg-white text-slate-950 px-7 py-3 rounded-xl font-bold hover:bg-slate-100 transition"
                    >
                        Login
                    </a>
                <?php endif; ?>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between gap-4 text-sm">
            <p>© 2026 SkillProof. Evidence-Based Developer Assessment Platform.</p>

            <div class="flex flex-wrap gap-x-5 gap-y-3">
                <a href="/about.php" class="hover:text-white">About</a>
                <a href="/contact.php" class="hover:text-white">Contact</a>
                <a href="/privacy.php" class="hover:text-white">Privacy &amp; data use</a>
                <a href="https://github.com/mdrakibmia1358/Skill_Proof" class="hover:text-white">Source code</a>

                <a href="home.php" class="hover:text-white">Home</a>
                <a href="skills.php" class="hover:text-white">Skills</a>
                <?php if ($is_logged_in): ?>
                    <a href="<?php echo $dashboard_link; ?>" class="hover:text-white">Dashboard</a>
                <?php else: ?>
                    <a href="/auth_system/login.php" class="hover:text-white">Recruiter Login</a>
                    <a href="/auth_system/login.php" class="hover:text-white">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

</body>
</html>