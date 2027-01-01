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
    <title>SkillProof - Verified Skills</title>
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
                <a href="skills.php" class="text-white font-semibold">Skills</a>
                <a href="recruiter.php" class="text-slate-300 hover:text-white">Recruiters</a>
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
                    <a href="/auth_system/register.php" class="text-slate-300 hover:text-white">Sign Up</a>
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
            <a href="skills.php" class="block py-3 text-white font-semibold">Skills</a>
            <a href="recruiter.php" class="block py-3 text-slate-300">Recruiters</a>
            <?php if ($is_logged_in): ?>
                <a href="<?php echo $dashboard_link; ?>" class="block py-3 text-slate-300">Dashboard</a>
                <a href="auth_system/profile.php" class="block py-3 text-slate-300">Profile</a>
                <a href="auth_system/logout.php" class="block py-3 text-red-300 font-bold">Logout</a>
            <?php else: ?>
                <a href="/auth_system/register.php" class="block py-3 text-slate-300">Sign Up</a>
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
                    Verified Skill Analysis
                </span>

                <h2 class="text-3xl sm:text-4xl md:text-5xl font-extrabold leading-tight">
                    Measure developer skills using real project evidence.
                </h2>

                <p class="mt-6 text-slate-300 leading-8 max-w-2xl">
                    SkillProof reviews evidence such as repositories, project structure, commit history,
                    technical implementation, and documentation quality to build a trusted skill profile.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row sm:flex-wrap gap-4 text-center">
                    <?php if ($is_logged_in): ?>
                        <a
                            href="<?php echo $dashboard_link; ?>"
                            class="bg-blue-600 hover:bg-blue-500 text-white px-7 py-3 rounded-xl font-bold transition"
                        >
                            Submit Skill
                        </a>

                        <a
                            href="<?php echo $dashboard_link; ?>"
                            class="bg-white text-blue-950 px-7 py-3 rounded-xl font-bold hover:bg-blue-50 transition"
                        >
                            View Dashboard
                        </a>
                    <?php else: ?>
                        <a
                            href="/auth_system/register.php"
                            class="bg-blue-600 hover:bg-blue-500 text-white px-7 py-3 rounded-xl font-bold transition"
                        >
                            Submit Skill
                        </a>

                        <a
                            href="/auth_system/login.php"
                            class="bg-white text-blue-950 px-7 py-3 rounded-xl font-bold hover:bg-blue-50 transition"
                        >
                            View Dashboard
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white text-slate-800 rounded-3xl p-5 sm:p-8 shadow-2xl border border-slate-200">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-2xl font-extrabold text-slate-900">Example Skill Summary</h3>
                        <p class="text-sm text-slate-500 mt-1">Illustrative values only — not live data</p>
                    </div>

                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                        Example
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-8">
                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">12</p>
                        <p class="text-xs text-slate-500 mt-1">Skills Verified</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">24</p>
                        <p class="text-xs text-slate-500 mt-1">Repositories</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 sm:block bg-slate-50 rounded-2xl border p-4">
                        <p class="text-3xl font-extrabold text-blue-900">82%</p>
                        <p class="text-xs text-slate-500 mt-1">Average Score</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skill Cards -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-10 sm:py-16">

        <div class="text-center max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                Example Technical Skill Scores
            </h2>

            <p class="mt-4 text-slate-500">
                The scores below are illustrative examples, not an actual assessment. Live analyses use public GitHub repository and activity signals.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-12">

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">HTML & CSS</h3>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Advanced</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-green-500 rounded-full w-[90%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 90%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: Responsive layout, semantic HTML, Flexbox, and CSS grid usage.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">JavaScript</h3>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Intermediate</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-blue-600 rounded-full w-[76%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 76%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: DOM interaction, email validation, password strength, and UI behavior.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">PHP</h3>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Strong</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-green-500 rounded-full w-[84%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 84%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: Form handling, backend validation, session login, and protected dashboard.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">SQL</h3>
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Developing</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-yellow-500 rounded-full w-[72%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 72%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: Database schema planning, relational design, and query preparation.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">Git & GitHub</h3>
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Strong</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-green-500 rounded-full w-[88%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 88%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: Branching, commits, pull requests, merges, and conflict resolution.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <h3 class="text-xl font-bold">Documentation</h3>
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Good</span>
                </div>

                <div class="mt-5 h-2 bg-slate-200 rounded-full">
                    <div class="h-2 bg-blue-600 rounded-full w-[78%]"></div>
                </div>

                <p class="mt-4 font-bold">Score: 78%</p>
                <p class="text-sm text-slate-500 mt-2">
                    Evidence: README quality, project explanation, screenshots, and file organization.
                </p>
            </div>
        </div>

        <!-- Evidence Table -->
        <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-8 mt-12">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <span class="text-xs font-bold tracking-widest text-blue-600 uppercase">
                        GitHub Evidence
                    </span>

                    <h2 class="text-2xl font-extrabold text-slate-900 mt-2">
                        Example Skill Evidence
                    </h2>

                    <p class="text-slate-500 mt-2">
                        The following sample rows demonstrate the evidence display, not real verified qualifications.
                    </p>
                </div>

                <a
                    href="<?php echo $is_logged_in ? 'auth_system/dashboard.php' : '/auth_system/register.php'; ?>"
                    class="shrink-0 text-center bg-blue-600 hover:bg-blue-500 text-white px-5 py-3 rounded-xl font-bold text-sm"
                >
                    Submit Evidence
                </a>
            </div>

            <div class="overflow-x-auto mt-8" tabindex="0" role="region" aria-label="Scrollable evidence table">
                <table class="w-full min-w-[560px] text-sm">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                        <tr>
                            <th class="text-left px-4 py-3">Skill</th>
                            <th class="text-left px-4 py-3">Evidence Source</th>
                            <th class="text-left px-4 py-3">Score</th>
                            <th class="text-left px-4 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="px-4 py-4 font-semibold">HTML / CSS</td>
                            <td class="px-4 py-4 text-slate-600">Frontend files, semantic structure, responsive layout</td>
                            <td class="px-4 py-4 font-semibold">90%</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-semibold">Git & GitHub</td>
                            <td class="px-4 py-4 text-slate-600">Commits, branches, pull requests, merge history</td>
                            <td class="px-4 py-4 font-semibold">88%</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-semibold">PHP</td>
                            <td class="px-4 py-4 text-slate-600">Backend files and server-side project structure</td>
                            <td class="px-4 py-4 font-semibold">84%</td>
                            <td class="px-4 py-4">
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Verified</span>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-4 py-4 font-semibold">SQL</td>
                            <td class="px-4 py-4 text-slate-600">Database schema and query evidence</td>
                            <td class="px-4 py-4 font-semibold">72%</td>
                            <td class="px-4 py-4">
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">Needs Review</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
                <a href="recruiter.php" class="hover:text-white">Recruiters</a>
                <?php if ($is_logged_in): ?>
                    <a href="<?php echo $dashboard_link; ?>" class="hover:text-white">Dashboard</a>
                <?php else: ?>
                    <a href="/auth_system/register.php" class="hover:text-white">Sign Up</a>
                    <a href="/auth_system/login.php" class="hover:text-white">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </footer>

</body>
</html>