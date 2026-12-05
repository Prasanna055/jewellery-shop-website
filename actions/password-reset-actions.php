<?php
declare(strict_types=1);

/*
 * Password reset with a six-digit email OTP.
 *
 * The code is stored only as a bcrypt hash. One ledger row per user holds
 * the code, its expiry (5 minutes), the failed-attempt count (maximum 5)
 * and send counters for the 60-second cooldown and 5-per-hour limit.
 */

require_once __DIR__ . '/../includes/mailer.php';

if (!defined('AUREA_OTP_TTL')) {
    define('AUREA_OTP_TTL', 300);
}
if (!defined('AUREA_OTP_MAX_ATTEMPTS')) {
    define('AUREA_OTP_MAX_ATTEMPTS', 5);
}
if (!defined('AUREA_OTP_RESEND_COOLDOWN')) {
    define('AUREA_OTP_RESEND_COOLDOWN', 60);
}
if (!defined('AUREA_OTP_HOURLY_LIMIT')) {
    define('AUREA_OTP_HOURLY_LIMIT', 5);
}
if (!defined('AUREA_OTP_VERIFIED_TTL')) {
    define('AUREA_OTP_VERIFIED_TTL', 900);
}

function ensure_password_reset_table(PDO $pdo): void
{
    static $ready = false;
    if ($ready) {
        return;
    }
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS password_reset_otps (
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
        ) ENGINE=InnoDB"
    );
    $ready = true;
}

function password_reset_email(): string
{
    return strtolower(trim((string) ($_SESSION['_pwdreset_email'] ?? '')));
}

function password_reset_forget(): void
{
    unset($_SESSION['_pwdreset_email'], $_SESSION['_pwdreset_verified'], $_SESSION['_pwdreset_next_send']);
}

/* Session-level ceiling stops a single browser hammering the endpoint.
   Clearing cookies bypasses it, so the per-account database limits below
   remain the real protection. */
function password_reset_request_allowed(): bool
{
    $now = time();
    $window = 900;
    $hits = array_values(array_filter(
        (array) ($_SESSION['_pwdreset_requests'] ?? []),
        static fn ($stamp): bool => is_int($stamp) && $now - $stamp < $window
    ));
    if (count($hits) >= 10) {
        $_SESSION['_pwdreset_requests'] = $hits;
        return false;
    }
    $hits[] = $now;
    $_SESSION['_pwdreset_requests'] = $hits;
    return true;
}

/**
 * @return array{status: string, next: int, delivery: array{ok: bool, transport: string, error: string}|null}
 */
function password_reset_issue(PDO $pdo, array $user): array
{
    $now = time();
    $pdo->beginTransaction();
    try {
        $statement = $pdo->prepare('SELECT id, send_count, window_started_at, last_sent_at FROM password_reset_otps WHERE user_id = ? FOR UPDATE');
        $statement->execute([(int) $user['id']]);
        $row = $statement->fetch();

        if ($row) {
            $next = (int) $row['last_sent_at'] + AUREA_OTP_RESEND_COOLDOWN;
            if ($now < $next) {
                $pdo->commit();
                return ['status' => 'cooldown', 'next' => $next, 'delivery' => null];
            }
            $same_window = ($now - (int) $row['window_started_at']) < 3600;
            if ($same_window && (int) $row['send_count'] >= AUREA_OTP_HOURLY_LIMIT) {
                $pdo->commit();
                return ['status' => 'limited', 'next' => (int) $row['window_started_at'] + 3600, 'delivery' => null];
            }
            $send_count = $same_window ? (int) $row['send_count'] + 1 : 1;
            $window_start = $same_window ? (int) $row['window_started_at'] : $now;
        } else {
            $send_count = 1;
            $window_start = $now;
        }

        $otp = (string) random_int(100000, 999999);
        $pdo->prepare(
            'INSERT INTO password_reset_otps
                (user_id, email, otp_hash, attempts, send_count, window_started_at, last_sent_at, expires_at)
             VALUES (?, ?, ?, 0, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                email = VALUES(email),
                otp_hash = VALUES(otp_hash),
                attempts = 0,
                send_count = VALUES(send_count),
                window_started_at = VALUES(window_started_at),
                last_sent_at = VALUES(last_sent_at),
                expires_at = VALUES(expires_at)'
        )->execute([
            (int) $user['id'],
            (string) $user['email'],
            password_hash($otp, PASSWORD_DEFAULT),
            $send_count,
            $window_start,
            $now,
            $now + AUREA_OTP_TTL,
        ]);
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }

    $delivery = send_password_reset_email((string) $user['email'], (string) $user['name'], $otp);
    if (!$delivery['ok']) {
        /* Nothing reached the inbox, so the code must not stay verifiable.
           Removing the row also lifts the cooldown for an immediate retry. */
        $pdo->prepare('DELETE FROM password_reset_otps WHERE user_id = ?')->execute([(int) $user['id']]);
        return ['status' => 'delivery_failed', 'next' => $now, 'delivery' => $delivery];
    }

    return ['status' => 'sent', 'next' => $now + AUREA_OTP_RESEND_COOLDOWN, 'delivery' => $delivery];
}

function password_reset_delivery_message(array $delivery): string
{
    $message = 'We could not send the verification code. Please try again in a few minutes.';
    if (getenv('AUREA_DEBUG') === '1' && ($delivery['error'] ?? '') !== '') {
        $message .= ' Details: ' . $delivery['error'];
    }
    return $message;
}

function password_reset_request(PDO $pdo): void
{
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
        throw new DomainException('Enter a valid email address.');
    }
    if (!password_reset_request_allowed()) {
        throw new DomainException('Too many reset requests. Please try again later.');
    }

    ensure_password_reset_table($pdo);
    $statement = $pdo->prepare('SELECT id, name, email FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();

    if ($user) {
        $result = password_reset_issue($pdo, $user);
        db_log(sprintf(
            'Password reset code %s via %s for user id %d.',
            $result['status'],
            (string) ($result['delivery']['transport'] ?? 'none'),
            (int) $user['id']
        ));

        if ($result['status'] === 'delivery_failed') {
            password_reset_forget();
            flash('error', password_reset_delivery_message((array) $result['delivery']));
            redirect(page_url('forgot-password'));
        }
        if ($result['status'] === 'limited') {
            $_SESSION['_pwdreset_next_send'] = (int) $result['next'];
            flash('error', 'Several codes were requested for this address. Please try again in about an hour.');
            redirect(page_url('forgot-password'));
        }
        if ($result['status'] === 'cooldown') {
            $_SESSION['_pwdreset_email'] = $email;
            unset($_SESSION['_pwdreset_verified']);
            $_SESSION['_pwdreset_next_send'] = (int) $result['next'];
            flash('success', 'A code was sent to this address a moment ago. Enter it below, or resend once the countdown ends.');
            redirect(page_url('forgot-password'));
        }
    }

    /* Unknown addresses get the same screen and wording as a confirmed send
       so the form never reveals whether an account exists. */
    db_log('Password reset requested for an address with no active account.');
    $_SESSION['_pwdreset_email'] = $email;
    unset($_SESSION['_pwdreset_verified']);
    $_SESSION['_pwdreset_next_send'] = time() + AUREA_OTP_RESEND_COOLDOWN;
    flash('success', 'If that email is registered, we have sent a six-digit code. It expires in 5 minutes.');
    redirect(page_url('forgot-password'));
}

function password_reset_verify(PDO $pdo): void
{
    $email = password_reset_email();
    if ($email === '') {
        password_reset_forget();
        throw new DomainException('Start again with your registered email address.');
    }

    $otp = trim((string) ($_POST['otp'] ?? ''));
    if (!preg_match('/^\d{6}$/', $otp)) {
        throw new DomainException('Enter the six-digit code from the email.');
    }

    ensure_password_reset_table($pdo);
    $statement = $pdo->prepare(
        'SELECT o.id, o.user_id, o.otp_hash, o.attempts, o.expires_at, u.is_active
         FROM password_reset_otps o
         JOIN users u ON u.id = o.user_id
         WHERE o.email = ?
         LIMIT 1'
    );
    $statement->execute([$email]);
    $row = $statement->fetch();

    if (!$row || !$row['is_active']) {
        throw new DomainException('That code is not correct or has expired. Request a new code.');
    }
    if (time() > (int) $row['expires_at']) {
        $pdo->prepare('DELETE FROM password_reset_otps WHERE id = ?')->execute([(int) $row['id']]);
        throw new DomainException('That code has expired. Request a new code.');
    }
    if ((int) $row['attempts'] >= AUREA_OTP_MAX_ATTEMPTS) {
        $pdo->prepare('DELETE FROM password_reset_otps WHERE id = ?')->execute([(int) $row['id']]);
        throw new DomainException('Too many incorrect attempts. Request a new code.');
    }

    if (!password_verify($otp, (string) $row['otp_hash'])) {
        $attempts = (int) $row['attempts'] + 1;
        $pdo->prepare('UPDATE password_reset_otps SET attempts = ? WHERE id = ?')->execute([$attempts, (int) $row['id']]);
        if ($attempts >= AUREA_OTP_MAX_ATTEMPTS) {
            $pdo->prepare('DELETE FROM password_reset_otps WHERE id = ?')->execute([(int) $row['id']]);
            throw new DomainException('Too many incorrect attempts. Request a new code.');
        }
        throw new DomainException('That code is not correct. ' . (AUREA_OTP_MAX_ATTEMPTS - $attempts) . ' ' . ((AUREA_OTP_MAX_ATTEMPTS - $attempts) === 1 ? 'attempt' : 'attempts') . ' remaining.');
    }

    $pdo->prepare('DELETE FROM password_reset_otps WHERE id = ?')->execute([(int) $row['id']]);
    session_regenerate_id(true);
    $_SESSION['_pwdreset_verified'] = [
        'user_id' => (int) $row['user_id'],
        'email' => $email,
        'at' => time(),
    ];
    unset($_SESSION['_pwdreset_next_send']);
    flash('success', 'Code verified. Choose a new password.');
    redirect(page_url('forgot-password'));
}

function password_reset_resend(PDO $pdo): void
{
    $email = password_reset_email();
    if ($email === '') {
        throw new DomainException('Enter your registered email address first.');
    }
    if (!password_reset_request_allowed()) {
        throw new DomainException('Too many reset requests. Please try again later.');
    }

    ensure_password_reset_table($pdo);
    $statement = $pdo->prepare('SELECT id, name, email FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $statement->execute([$email]);
    $user = $statement->fetch();

    if (!$user) {
        $_SESSION['_pwdreset_next_send'] = time() + AUREA_OTP_RESEND_COOLDOWN;
        flash('success', 'If that email is registered, a new code is on its way.');
        redirect(page_url('forgot-password'));
    }

    $result = password_reset_issue($pdo, $user);
    $next = (int) $result['next'];
    $_SESSION['_pwdreset_next_send'] = $next;

    if ($result['status'] === 'sent') {
        flash('success', 'A new code is on its way. It expires in 5 minutes.');
    } elseif ($result['status'] === 'delivery_failed') {
        /* Let the visitor retry immediately; no code reached the inbox. */
        $_SESSION['_pwdreset_next_send'] = 0;
        unset($_SESSION['_pwdreset_verified']);
        flash('error', password_reset_delivery_message((array) $result['delivery']));
    } elseif ($result['status'] === 'cooldown') {
        flash('error', 'Please wait ' . max(1, $next - time()) . ' seconds before requesting another code.');
    } else {
        flash('error', 'This address has requested several codes. Please try again later.');
    }
    redirect(page_url('forgot-password'));
}

function password_reset_change_email(): void
{
    password_reset_forget();
    flash('info', 'Enter the email address for your account.');
    redirect(page_url('forgot-password'));
}

function password_reset_complete(PDO $pdo): void
{
    $email = password_reset_email();
    $verified = $_SESSION['_pwdreset_verified'] ?? null;
    if (
        $email === ''
        || !is_array($verified)
        || ($verified['email'] ?? '') !== $email
        || time() - (int) ($verified['at'] ?? 0) > AUREA_OTP_VERIFIED_TTL
    ) {
        password_reset_forget();
        throw new DomainException('Your reset session expired. Please start again.');
    }

    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');
    if (strlen($password) < 10 || strlen($password) > 200) {
        throw new DomainException('Choose a password with at least 10 characters.');
    }
    if (!hash_equals($password, $confirm)) {
        throw new DomainException('The two passwords do not match.');
    }

    $user_id = (int) $verified['user_id'];
    $statement = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ? AND email = ? AND is_active = 1');
    $statement->execute([password_hash($password, PASSWORD_DEFAULT), $user_id, $email]);
    if ($statement->rowCount() < 1) {
        password_reset_forget();
        throw new DomainException('We could not update that account. Please start again.');
    }

    $pdo->prepare('DELETE FROM password_reset_otps WHERE user_id = ?')->execute([$user_id]);
    password_reset_forget();
    unset($_SESSION['user_id'], $_SESSION['_remember_until'], $_SESSION['_csrf']);
    session_regenerate_id(true);
    db_log('Password reset completed for user id ' . $user_id . '.');
    flash('success', 'Your password has been updated. Sign in with the new password.');
    redirect(page_url('login'));
}

function handle_password_reset_action(string $action, PDO $pdo): bool
{
    switch ($action) {
        case 'request-password-reset':
            password_reset_request($pdo);
            return true;
        case 'verify-password-reset':
            password_reset_verify($pdo);
            return true;
        case 'resend-password-reset':
            password_reset_resend($pdo);
            return true;
        case 'change-reset-email':
            password_reset_change_email();
            return true;
        case 'reset-password':
            password_reset_complete($pdo);
            return true;
        default:
            return false;
    }
}
