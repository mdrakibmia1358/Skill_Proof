-- Additive migration only. Select the existing SkillProof database first.
-- No user data or analysis records are changed.
CREATE TABLE IF NOT EXISTS login_rate_limits (
    bucket_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    window_start BIGINT UNSIGNED NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (bucket_key, window_start),
    KEY idx_rate_window (window_start)
) ENGINE=InnoDB;
