<?php
// recruiter_dashboard.php
// FR-8: Recruiter Dashboard and PDF Report Generation

require_once __DIR__ . "/session.php";
sp_start_session();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

require_once __DIR__ . "/db_connect.php";

function safe_output($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// 1. Session guard - only logged-in Recruiters may view this page.
if (!isset($_SESSION["user_email"])) {
    header("Location: login.php");
    exit();
}

if (($_SESSION["user_role"] ?? "") !== "Recruiter") {
    // Developers who somehow land here are sent back to their own dashboard.
    header("Location: dashboard.php");
    exit();
}


$user_email = $_SESSION["user_email"];
$pdo = skillproof_db();

$recruiterStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND role = 'Recruiter' LIMIT 1");
$recruiterStmt->execute([$user_email]);
if (!$recruiterStmt->fetch()) {
    header("Location: dashboard.php");
    exit();
}

// 2. Read filters from the query string (GET so results are shareable/bookmarkable).
$skillFilter = trim($_GET["skill"] ?? "");
$minTrust    = isset($_GET["min_trust"]) && $_GET["min_trust"] !== "" ? max(0, min(100, (int) $_GET["min_trust"])) : 0;
$maxTrust    = isset($_GET["max_trust"]) && $_GET["max_trust"] !== "" ? max(0, min(100, (int) $_GET["max_trust"])) : 100;

if ($minTrust > $maxTrust) {
    [$minTrust, $maxTrust] = [$maxTrust, $minTrust];
}

// 3. Build the developer search query.
//    - Only the LATEST analysis per developer is considered (subquery picks MAX(analysis_id) per user).
//    - Skill filter matches against skill_scores for that latest analysis (score >= 50 = meaningful evidence).
$sql = "
    SELECT u.user_id, u.full_name, u.email, u.github_username AS registered_github, u.bio,
           sa.analysis_id, sa.github_username AS analyzed_github, sa.total_repositories, sa.total_stars, sa.languages_detected,
           sa.trust_score, sa.career_score, sa.analyzed_at
    FROM users u
    INNER JOIN (
        SELECT sa1.*
        FROM skill_analyses sa1
        INNER JOIN (
            SELECT user_id, MAX(analysis_id) AS max_id
            FROM skill_analyses
            GROUP BY user_id
        ) latest ON latest.user_id = sa1.user_id AND latest.max_id = sa1.analysis_id
    ) sa ON sa.user_id = u.user_id
    WHERE u.role = 'Developer'
      AND sa.trust_score BETWEEN :min_trust AND :max_trust
";

$params = [
    "min_trust" => $minTrust,
    "max_trust" => $maxTrust,
];

if ($skillFilter !== "") {
    $sql .= " AND EXISTS (
        SELECT 1 FROM skill_scores ss
        WHERE ss.analysis_id = sa.analysis_id
          AND (ss.skill_name = :skill_exact OR ss.skill_name LIKE :skill_filter)
          AND ss.score >= 50
    )";
    $params["skill_exact"]  = $skillFilter;
    $params["skill_filter"] = $skillFilter . "%";
}

$sql .= " ORDER BY sa.trust_score DESC, u.full_name ASC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$developers = $stmt->fetchAll();

// 4. For each result, pull its top 3 verified skills (small per-row query, result set is capped at 50).
$topSkillsStmt = $pdo->prepare(
    "SELECT skill_name, score FROM skill_scores
     WHERE analysis_id = ? AND score > 0
     ORDER BY score DESC LIMIT 3"
);

foreach ($developers as &$dev) {
    $topSkillsStmt->execute([$dev["analysis_id"]]);
    $dev["top_skills"] = $topSkillsStmt->fetchAll();
}
unset($dev);

// 5. Quick platform-wide counters for the summary cards.
$totalDevelopersStmt = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role = 'Developer'");
$totalDevelopers = (int) ($totalDevelopersStmt->fetch()["c"] ?? 0);

$verifiedDevelopersStmt = $pdo->query(
    "SELECT COUNT(DISTINCT user_id) AS c FROM skill_analyses WHERE trust_score >= 50"
);
$verifiedDevelopers = (int) ($verifiedDevelopersStmt->fetch()["c"] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillProof - Recruiter Dashboard</title>
    <link rel="stylesheet" href="../assets/css/tailwind.css?v=20261110">
    <script src="../assets/js/navigation.js?v=20261110" defer></script>
    <link rel="stylesheet" href="/assets/css/skillproof-v3.css?v=3">
    <link rel="icon" type="image/png" href="/assets/brand/skillproof-mark.png">
</head>

<body class="sp-v3 sp-dashboard sp-recruiter bg-slate-100 text-slate-900">

<div class="min-h-screen flex">

    <aside class="w-64 bg-slate-950 text-white fixed top-0 left-0 h-full hidden lg:flex flex-col overflow-y-auto">
        <div class="p-6 border-b border-slate-800 sp-sidebar-brand">
            <h1 class="sp-brand text-2xl font-extrabold"><img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44"><span>SkillProof</span></h1>
            <p class="text-xs text-slate-400 mt-1">Recruiter Portal</p>
        </div>

        <nav class="p-4 space-y-2 text-sm">
            <a href="../home.php" class="block px-4 py-3 rounded-lg hover:bg-slate-800 mb-2 border-b border-slate-800 pb-4">
                &larr; Back to Home
            </a>
            <a href="recruiter_dashboard.php" class="block px-4 py-3 rounded-lg bg-blue-600 font-bold">Search Developers</a>
        </nav>

        <div class="mt-auto p-4">
            <a href="logout.php" class="block text-center bg-red-600 hover:bg-red-500 text-white font-bold py-3 rounded-lg">
                Logout
            </a>
        </div>
    </aside>

    <main class="min-w-0 flex-1 lg:ml-64">
        <aside class="bg-blue-50 border border-slate-200 rounded-xl p-4 mb-5 text-sm text-slate-700">
            Academic prototype: assessments are automated estimates from public GitHub evidence; account ownership is not verified. Scores do not establish professional qualifications.
            <a href="/privacy.php" class="font-bold text-blue-700 underline">Privacy &amp; data use</a>
        </aside>

        <div class="lg:hidden bg-slate-950 text-white">
            <div class="px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
                <a href="../home.php" class="sp-brand text-xl font-extrabold"><img class="sp-mark" src="/assets/brand/skillproof-mark.png" alt="" width="44" height="44"><span>SkillProof</span></a>
                <button id="menuButton" type="button" aria-controls="mobileMenu" aria-expanded="false" aria-label="Toggle dashboard navigation" data-menu-breakpoint="1024" class="min-h-11 bg-slate-800 px-4 py-2 rounded-lg text-sm font-bold">Menu</button>
            </div>
            <nav id="mobileMenu" aria-label="Dashboard navigation" class="hidden lg:hidden border-t border-slate-800 p-4 space-y-2 text-sm">
                <a href="../home.php" class="block px-4 py-3 rounded-lg hover:bg-slate-800 mb-2 border-b border-slate-800 pb-4">
                    &larr; Back to Home
                </a>
                <a href="recruiter_dashboard.php" class="block px-4 py-3 rounded-lg bg-blue-600 font-bold">Search Developers</a>
                <a href="profile.php" class="block px-4 py-3 rounded-lg hover:bg-slate-800">My Profile</a>
                <a href="logout.php" class="block px-4 py-3 rounded-lg bg-red-600 hover:bg-red-500 font-bold">Logout</a>
            </nav>
        </div>

        <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-950">Recruiter Dashboard</h2>
                <p class="text-sm text-slate-500">
                    Signed in as <span class="font-bold text-blue-700 break-all"><?php echo safe_output($user_email); ?></span>
                </p>
            </div>
            <span class="px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-bold">Recruiter</span>
        </header>

        <section class="p-4 sm:p-6 space-y-6">

            <div class="sp-kpis grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Total Developers</p>
                    <h3 class="text-3xl font-extrabold mt-3"><?php echo safe_output($totalDevelopers); ?></h3>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Trust score ≥ 50</p>
                    <h3 class="text-3xl font-extrabold mt-3"><?php echo safe_output($verifiedDevelopers); ?></h3>
                </div>
                <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Matching Your Filters</p>
                    <h3 class="text-3xl font-extrabold mt-3"><?php echo safe_output(count($developers)); ?></h3>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 shadow-sm">
                <h3 class="text-xl font-extrabold mb-4">Search Developer Assessments</h3>

                <form method="GET" action="recruiter_dashboard.php" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Skill</label>
                        <input
                            type="text"
                            name="skill"
                            value="<?php echo safe_output($skillFilter); ?>"
                            placeholder="e.g. JavaScript, SQL, Documentation"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Min Trust Score</label>
                        <input
                            type="number" min="0" max="100" name="min_trust"
                            value="<?php echo safe_output($minTrust); ?>"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Max Trust Score</label>
                        <input
                            type="number" min="0" max="100" name="max_trust"
                            value="<?php echo safe_output($maxTrust); ?>"
                            class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        >
                    </div>
                    <div class="md:col-span-4 flex flex-wrap gap-3">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-xl font-bold">
                            Search
                        </button>
                        <a href="recruiter_dashboard.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-xl font-bold">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-slate-100">
                    <h3 class="text-xl font-extrabold">Results</h3>
                    <p class="text-sm text-slate-500">Only developers with at least one completed GitHub analysis are shown.</p>
                </div>

                <?php if (empty($developers)): ?>
                    <p class="p-4 sm:p-6 text-sm text-slate-400">
                        No developers match these filters yet. Try widening the trust score range or clearing the skill filter.
                    </p>
                <?php else: ?>
                    <div class="overflow-x-auto" role="region" aria-label="Developer results; scroll horizontally to see all columns" tabindex="0">
                        <table class="w-full min-w-[760px] text-sm">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                                <tr>
                                    <th class="text-left px-5 py-3">Developer</th>
                                    <th class="text-left px-5 py-3">GitHub</th>
                                    <th class="text-left px-5 py-3">Trust Score</th>
                                    <th class="text-left px-5 py-3">Career Readiness</th>
                                    <th class="text-left px-5 py-3">Top Skills</th>
                                    <th class="text-left px-5 py-3">Report</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php foreach ($developers as $dev): ?>
                                    <tr>
                                        <td class="px-5 py-4">
                                            <div class="font-bold"><?php echo safe_output($dev["full_name"]); ?></div>
                                            <div class="text-slate-400 text-xs"><?php echo safe_output($dev["email"]); ?></div>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">
                                            <div class="font-bold text-slate-800"><?php echo safe_output($dev["analyzed_github"]); ?></div>
                                            <?php if (!empty($dev["registered_github"]) && $dev["registered_github"] !== $dev["analyzed_github"]): ?>
                                                <div class="text-xs text-amber-600 mt-1">
                                                    Registered as "<?php echo safe_output($dev["registered_github"]); ?>"
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="font-extrabold text-blue-900"><?php echo safe_output($dev["trust_score"]); ?>%</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="font-extrabold text-slate-700"><?php echo safe_output($dev["career_score"]); ?>%</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <?php if (empty($dev["top_skills"])): ?>
                                                <span class="text-slate-400 text-xs">No verified skills yet</span>
                                            <?php else: ?>
                                                <div class="flex flex-wrap gap-1">
                                                    <?php foreach ($dev["top_skills"] as $skill): ?>
                                                        <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-2 py-1 rounded-full">
                                                            <?php echo safe_output($skill["skill_name"]); ?> (<?php echo safe_output($skill["score"]); ?>%)
                                                        </span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-5 py-4">
                                            <a href="report.php?user_id=<?php echo (int) $dev["user_id"]; ?>" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg text-xs font-bold">Download PDF</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </section>
    </main>
</div>

</body>
</html>
