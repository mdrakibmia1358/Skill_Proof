<?php
// All entry points use the same cookie policy and inactivity timeout.
function sp_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    // Only allow non-Secure cookies on the built-in local development server.
    $host = strtolower($_SERVER["HTTP_HOST"] ?? "");
    $local = PHP_SAPI === "cli-server"
        && in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)
        && preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:[0-9]+)?$/D', $host);
    ini_set("session.use_strict_mode", "1");
    ini_set("session.use_only_cookies", "1");
    ini_set("session.use_trans_sid", "0");
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => !$local,
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("X-Content-Type-Options: nosniff");
    header("X-Frame-Options: DENY");
    header("Referrer-Policy: strict-origin-when-cross-origin");

    if (isset($_SESSION["user_email"])) {
        if (!isset($_SESSION["last_activity"]) || time() - (int) $_SESSION["last_activity"] > 300) {
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION["login_flash"] = "Session timed out due to inactivity";
        } else {
            $_SESSION["last_activity"] = time();
        }
    }
}
