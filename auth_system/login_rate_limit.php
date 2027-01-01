<?php
// Count attempts across browser sessions. Use the actual peer address, not
// user-controlled forwarding headers. Fixed 15-minute windows.
function sp_allow_login_attempt(PDO $pdo, string $email): bool {
    $ip = $_SERVER["REMOTE_ADDR"] ?? "unknown";
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        $ip = "unknown";
    }
    $now = time();
    $window = intdiv($now, 900) * 900;
    $buckets = [
        [hash("sha256", "ip:" . $ip), 60],
        [hash("sha256", "account-ip:" . strtolower($email) . "\n" . $ip), 12],
    ];
    // Consistent locking order for parallel attempts.
    usort($buckets, static function ($a, $b) { return strcmp($a[0], $b[0]); });
    $allowed = true;
    $pdo->beginTransaction();
    try {
        $increment = $pdo->prepare(
            "INSERT INTO login_rate_limits (bucket_key, window_start, attempts) VALUES (?, ?, 1)
             ON DUPLICATE KEY UPDATE attempts = LEAST(attempts + 1, 1000000)"
        );
        $read = $pdo->prepare("SELECT attempts FROM login_rate_limits WHERE bucket_key = ? AND window_start = ?");
        foreach ($buckets as [$key, $limit]) {
            $increment->execute([$key, $window]);
            $read->execute([$key, $window]);
            if ((int) $read->fetchColumn() > $limit) {
                $allowed = false;
            }
            $read->closeCursor();
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    // Best-effort bounded cleanup; login safety is not dependent on cleanup.
    if (mt_rand(1, 10) === 1) {
        try {
            $delete = $pdo->prepare("DELETE FROM login_rate_limits WHERE window_start < ? LIMIT 500");
            $delete->execute([$window - 900]);
        } catch (Throwable $e) {
            error_log("SkillProof rate-limit cleanup failed.");
        }
    }
    if (!$allowed) {
        http_response_code(429);
        header("Retry-After: " . max(1, $window + 900 - $now));
    }
    return $allowed;
}
