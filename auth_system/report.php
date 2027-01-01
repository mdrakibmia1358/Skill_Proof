<?php
// report.php
// FR-8: PDF Report Generation
// Builds a PDF assessment report for one developer using FPDF (auth_system/vendor/fpdf.php)
// and logs the generation event in recruiter_reports (matches the RecruiterReport
// entity in the SRS domain class diagram).

require_once __DIR__ . "/session.php";
sp_start_session();
require_once __DIR__ . "/db_connect.php";

// 1. Only logged-in Recruiters may generate reports.
if (!isset($_SESSION["user_email"]) || ($_SESSION["user_role"] ?? "") !== "Recruiter") {
    header("Location: login.php");
    exit();
}

$developer_user_id = isset($_GET["user_id"]) ? (int) $_GET["user_id"] : 0;
if ($developer_user_id <= 0) {
    http_response_code(400);
    die("Invalid developer id.");
}

$pdo = skillproof_db();

$recruiterStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? AND role = 'Recruiter' LIMIT 1");
$recruiterStmt->execute([$_SESSION["user_email"]]);
if (!$recruiterStmt->fetch()) {
    header("Location: login.php");
    exit();
}

// 2. Resolve the recruiter's own user_id (for the recruiter_reports log).
$recruiterStmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
$recruiterStmt->execute([$_SESSION["user_email"]]);
$recruiterRow = $recruiterStmt->fetch();
$recruiter_id = $recruiterRow ? (int) $recruiterRow["user_id"] : null;

// 3. Load the developer and their latest analysis.
$devStmt = $pdo->prepare(
    "SELECT user_id, full_name, email, github_username, bio
     FROM users WHERE user_id = ? AND role = 'Developer' LIMIT 1"
);
$devStmt->execute([$developer_user_id]);
$developer = $devStmt->fetch();

if (!$developer) {
    http_response_code(404);
    die("Developer not found.");
}

$analysisStmt = $pdo->prepare(
    "SELECT * FROM skill_analyses WHERE user_id = ? ORDER BY analysis_id DESC LIMIT 1"
);
$analysisStmt->execute([$developer_user_id]);
$analysis = $analysisStmt->fetch();

$skills = [];
$dimensions = [];
$gaps = [];

if ($analysis) {
    $skillStmt = $pdo->prepare(
        "SELECT skill_name, score, level, evidence, status
         FROM skill_scores WHERE analysis_id = ? ORDER BY score DESC"
    );
    $skillStmt->execute([$analysis["analysis_id"]]);
    $skills = $skillStmt->fetchAll();

    $dimStmt = $pdo->prepare(
        "SELECT dimension_name, score, evidence
         FROM dimension_scores WHERE analysis_id = ? ORDER BY score DESC"
    );
    $dimStmt->execute([$analysis["analysis_id"]]);
    $dimensions = $dimStmt->fetchAll();

    $gapStmt = $pdo->prepare(
        "SELECT title, description, priority
         FROM learning_gaps WHERE analysis_id = ?"
    );
    $gapStmt->execute([$analysis["analysis_id"]]);
    $gaps = $gapStmt->fetchAll();
}

// 4. Log the report generation event.
if ($recruiter_id) {
    $logStmt = $pdo->prepare(
        "INSERT INTO recruiter_reports (recruiter_id, developer_id, analysis_id) VALUES (?, ?, ?)"
    );
    $logStmt->execute([$recruiter_id, $developer_user_id, $analysis["analysis_id"] ?? null]);
}

// Rendering only: authentication, data retrieval and report event logging above are unchanged.
require_once __DIR__ . "/report_layout.php";
$pdf = sp_build_assessment_report($developer, $analysis, $skills, $dimensions, $gaps);

$safeName = preg_replace("/[^a-zA-Z0-9_-]/", "_", $developer["full_name"]);
// Prevent caching of authenticated assessment reports.
header_register_callback(static function (): void {
    header("Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0", true);
    header("Pragma: no-cache", true);
    header("Expires: 0", true);
});

$pdf->Output("D", "SkillProof_Report_" . $safeName . ".pdf");
exit();