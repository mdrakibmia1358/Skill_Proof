<?php
// Local CLI-only regression; no real HTTP calls or real accounts.
// Run with -d disable_functions=curl_init,curl_setopt_array,curl_exec,curl_getinfo,curl_error,curl_close.
if (PHP_SAPI !== 'cli') { exit(1); }
if (function_exists('curl_init') || function_exists('curl_exec') || function_exists('curl_setopt_array') || function_exists('curl_getinfo') || function_exists('curl_error')) {
    fwrite(STDERR, "Refusing to run with native cURL enabled. See command in README.\n");
    exit(1);
}
foreach (['CURLOPT_URL','CURLOPT_RETURNTRANSFER','CURLOPT_CONNECTTIMEOUT','CURLOPT_TIMEOUT','CURLOPT_HTTPHEADER','CURLINFO_HTTP_CODE'] as $i => $name) {
    if (!defined($name)) define($name, $i + 100);
}
// Conditional declaration so the guard above runs before mock functions exist.
if (!function_exists('curl_init')) {
    function curl_init() { return (object) ['url' => '', 'status' => 0]; }
    function curl_setopt_array($ch, $opts) { $ch->url = $opts[CURLOPT_URL]; return true; }
    function curl_exec($ch) {
        global $fixture, $calls;
        $calls[] = $ch->url;
        if (!array_key_exists($ch->url, $fixture)) {
            throw new LogicException("Unexpected mocked request: " . $ch->url);
        }
        [$ch->status, $body] = $fixture[$ch->url];
        return is_string($body) ? $body : json_encode($body);
    }
    function curl_getinfo($ch, $opt) { return $ch->status; }
    function curl_error($ch) { return ''; }
}
require __DIR__ . '/../auth_system/engine/skillproof_engine.php';
function check($ok, $label) {
    if (!$ok) throw new RuntimeException("FAIL: " . $label);
    echo "PASS: " . $label . PHP_EOL;
}
$user = "synthetic-test";
$api = "https://api.github.com";
$empty = "$api/repos/$user/empty";
$normal = "$api/repos/$user/project";
$repo = ["fork"=>false, "stargazers_count"=>0, "forks_count"=>0,
    "description"=>"Synthetic fixture", "language"=>null,
    "updated_at"=>"2026-12-01T00:00:00Z", "license"=>null, "topics"=>[], "size"=>0];
$fixture = [
    "$api/users/$user" => [200, ["login"=>$user]],
    "$api/users/$user/repos?per_page=100&sort=updated" => [200, [
        array_merge($repo, ["name"=>"empty"]),
        array_merge($repo, ["name"=>"project","size"=>12,"language"=>"PHP"])
    ]],
    "$empty/contents" => [404, ["message"=>"This repository is empty.","status"=>"404"]],
    "$normal/contents" => [200, [["name"=>".gitignore","path"=>".gitignore"],["name"=>"README.md","path"=>"README.md"]]],
    "$normal/languages" => [200, ["PHP"=>1024]],
    "$normal/readme" => [200, ["path"=>"README.md"]]
];
$calls = [];
$r = skillproof_analyze_github_user($user);
check($r["connected"] && $r["error"] === "", "confirmed empty repository does not block valid repository");
check($r["repoStats"]["total"] === 2 && $r["repoStats"]["sample_count"] === 2 && $r["repoStats"]["readme_count"] === 1, "metadata totals preserved; missing README not invented");
check(!in_array("$empty/languages",$calls,true) && !in_array("$empty/readme",$calls,true), "no extra calls for confirmed empty repository");
check(in_array("$normal/languages",$calls,true) && $r["repoStats"]["languages_count"] === 1, "valid repository analyzed");
foreach ([
    [404, ["message"=>"Not Found"], "ordinary required 404 still fails"],
    [403, ["message"=>"API rate limit exceeded"], "rate-limit still fails"],
    [500, ["message"=>"Server Error"], "server error still fails"],
    [200, "not valid json", "invalid JSON still fails"]
] as [$status,$body,$label]) {
    $fixture["$empty/contents"] = [$status,$body];
    $calls = [];
    $r = skillproof_analyze_github_user($user);
    check(!$r["connected"] && $r["error"] !== "", $label);
}
$fixture["$empty/contents"] = [404, ["message"=>"This repository is empty."]];
$fixture["$normal/readme"] = [404, ["message"=>"Not Found"]];
$calls = [];
$r = skillproof_analyze_github_user($user);
check($r["connected"] && $r["repoStats"]["readme_count"] === 0, "optional README absence remains allowed");
$fixture["$api/users/$user"] = [404, ["message"=>"This repository is empty."]];
$r = skillproof_analyze_github_user($user);
check(!$r["connected"] && $r["error"] !== "", "empty message is not accepted for user profile");
echo "ALL EMPTY REPOSITORY REGRESSION CHECKS PASSED\n";
