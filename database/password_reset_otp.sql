-- Password reset OTP ledger.
-- Stores only a bcrypt hash of each six-digit code, never the code itself.
-- The application also creates this table on first use, so existing
-- installations do not need to run this file manually.

CREATE TABLE IF NOT EXISTS password_reset_otps (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  email VARCHAR(160) NOT NULL,
  otp_hash VARCHAR(255) NOT NULL,
  attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  send_count SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  window_started_at INT UNSIGNED NOT NULL,
  last_sent_at INT UNSIGNED NOT NULL,
  expires_at INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pwdreset_user (user_id),
  INDEX idx_pwdreset_email (email),
  CONSTRAINT fk_pwdreset_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
