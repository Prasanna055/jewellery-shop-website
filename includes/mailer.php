<?php
declare(strict_types=1);

/**
 * Transactional mail for the password reset code.
 *
 * SMTP only. PHP mail() is deliberately not used: on shared hosts it can
 * report success while nothing is delivered, which would show a false
 * success to the visitor. A send is reported as ok only after the SMTP
 * server accepts the message body (250 after DATA).
 *
 * Credentials are read from AUREA_SMTP_* environment variables or the
 * git-ignored config/mail.local.php. Passwords are never written to logs.
 *
 * Every attempt is appended to logs/mail.log (server-side only). On local
 * development the generated code is also logged there so the flow can be
 * exercised without a real mailbox; that line never appears in production.
 */

function aurea_mail_config(): array
{
    static $config = null;
    if (is_array($config)) {
        return $config;
    }

    $config = require __DIR__ . '/../config/mail.php';
    $local = __DIR__ . '/../config/mail.local.php';
    if (is_file($local)) {
        $override = require $local;
        if (is_array($override)) {
            $config = array_replace_recursive($config, $override);
        }
    }

    return is_array($config) ? $config : [];
}

function aurea_mail_log(string $message): void
{
    $dir = __DIR__ . '/../logs';
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) {
        return;
    }
    $line = '[' . date('c') . '] ' . trim((string) preg_replace('/[\r\n]+/', ' ', $message)) . PHP_EOL;
    $file = $dir . '/mail.log';
    if (@file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false && PHP_OS_FAMILY !== 'Windows') {
        @chmod($file, 0600);
    }
}

/* Placeholder senders (such as the old care@aurea.example default) can never
   receive bounces and are rejected by real relays, so they count as unset. */
function aurea_mail_is_placeholder(string $email): bool
{
    $domain = strtolower((string) substr(strrchr($email, '@') ?: '', 1));
    if ($domain === '') {
        return true;
    }
    foreach (['example.com', 'example.org', 'example.net', 'example', 'invalid', 'test', 'localhost'] as $reserved) {
        if ($domain === $reserved || str_ends_with($domain, '.' . $reserved)) {
            return true;
        }
    }
    return false;
}

/* A configured real sender wins. Otherwise derive no-reply@<site host> for a
   public domain. Shared relays usually require From to match the authenticated
   mailbox, so production should always set AUREA_MAIL_FROM explicitly. */
function aurea_mail_from_address(array $config): string
{
    $configured = trim((string) ($config['from_email'] ?? ''));
    if ($configured !== '' && filter_var($configured, FILTER_VALIDATE_EMAIL) && !aurea_mail_is_placeholder($configured)) {
        return $configured;
    }

    $host = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? '')));
    $host = trim((string) preg_replace('/:\d+$/', '', $host), '[]');
    if (
        $host !== ''
        && str_contains($host, '.')
        && filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
        && !in_array($host, ['localhost', '127.0.0.1', '::1'], true)
        && !aurea_mail_is_placeholder('no-reply@' . $host)
    ) {
        return 'no-reply@' . $host;
    }

    return '';
}

/**
 * @return array{ok: bool, transport: string, error: string}
 */
function aurea_send_mail(string $to, string $subject, string $body, string $name = ''): array
{
    $to = strtolower(trim($to));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid recipient email address.';
        aurea_mail_log('rejected recipient="' . $to . '": ' . $error);
        return ['ok' => false, 'transport' => 'none', 'error' => $error];
    }

    $config = aurea_mail_config();
    $from_email = aurea_mail_from_address($config);
    if ($from_email === '') {
        $error = 'Sender address is not configured. Set AUREA_MAIL_FROM to a real mailbox on the SMTP domain.';
        aurea_mail_log('config error: ' . $error);
        return ['ok' => false, 'transport' => 'config', 'error' => $error];
    }

    $smtp = is_array($config['smtp'] ?? null) ? $config['smtp'] : [];
    $host = trim((string) ($smtp['host'] ?? ''));
    if ($host === '') {
        $error = 'SMTP is not configured. Set AUREA_SMTP_HOST, AUREA_SMTP_PORT, AUREA_SMTP_USER, '
            . 'AUREA_SMTP_PASSWORD and AUREA_SMTP_ENCRYPTION, or create config/mail.local.php.';
        aurea_mail_log('config error: ' . $error);
        return ['ok' => false, 'transport' => 'config', 'error' => $error];
    }

    $from_name = trim((string) preg_replace('/[\r\n]+/', ' ', (string) ($config['from_name'] ?? '')));
    $port = max(1, min(65535, (int) ($smtp['port'] ?? 587)));
    $encryption = strtolower(trim((string) ($smtp['encryption'] ?? '')));

    aurea_mail_log(sprintf(
        'attempt to=%s host=%s:%d encryption=%s from=%s subject="%s"',
        $to,
        $host,
        $port,
        $encryption === '' ? 'plain' : $encryption,
        $from_email,
        $subject
    ));

    try {
        aurea_smtp_send($smtp, $from_email, $from_name, $to, $subject, $body);
        aurea_mail_log('success to=' . $to . ' transport=smtp');
        return ['ok' => true, 'transport' => 'smtp', 'error' => ''];
    } catch (Throwable $error) {
        $message = $error->getMessage();
        aurea_mail_log('failure to=' . $to . ' transport=smtp error=' . $message);
        return ['ok' => false, 'transport' => 'smtp', 'error' => $message];
    }
}

/**
 * @return array{ok: bool, transport: string, error: string}
 */
function send_password_reset_email(string $to, string $name, string $otp): array
{
    $safe_name = trim((string) preg_replace('/[\r\n]+/', ' ', $name));

    try {
        $result = aurea_send_mail($to, 'Your Aurea password reset code', aurea_password_otp_body($safe_name, $otp), $safe_name);
    } catch (Throwable $error) {
        $result = ['ok' => false, 'transport' => 'error', 'error' => $error->getMessage()];
        aurea_mail_log('unexpected failure to=' . $to . ' error=' . $error->getMessage());
    }

    if ((db_config()['db_env'] ?? '') === 'local') {
        aurea_log_local_mail($to, $otp, $result['transport'], $result['ok']);
    }
    if (!$result['ok']) {
        db_log('Password reset email failed (' . $result['transport'] . '): ' . $result['error']);
    }

    return $result;
}

function aurea_password_otp_body(string $name, string $otp): string
{
    $greeting = $name !== '' ? 'Hello ' . $name . ',' : 'Hello,';
    return implode("\r\n", [
        $greeting,
        '',
        'Your Aurea password reset code is:',
        '',
        '    ' . $otp,
        '',
        'Enter it on the reset page within 5 minutes. The code also allows a',
        'limited number of attempts; request a new one if it expires.',
        '',
        'If you did not ask to reset your password, you can ignore this email',
        'and your current password will stay unchanged.',
        '',
        'Aurea Jewellery',
    ]);
}

function aurea_log_local_mail(string $to, string $otp, string $transport, bool $sent): void
{
    aurea_mail_log(sprintf(
        'local-dev code to=%s code=%s transport=%s delivered=%s (remove logs/mail.log before deploying)',
        $to,
        $otp,
        $transport,
        $sent ? 'yes' : 'no'
    ));
}

function aurea_mail_from(string $email, string $name): string
{
    if ($name === '') {
        return $email;
    }
    return '"' . addcslashes($name, '"\\') . '" <' . $email . '>';
}

function aurea_smtp_hostname(): string
{
    $host = (string) ($_SERVER['SERVER_NAME'] ?? '');
    $host = trim((string) preg_replace('/[^A-Za-z0-9.\-]/', '', $host), '.');
    return $host !== '' ? $host : 'localhost';
}

function aurea_smtp_read($socket): array
{
    $buffer = '';
    while (true) {
        $line = fgets($socket, 515);
        if ($line === false) {
            $meta = is_resource($socket) ? stream_get_meta_data($socket) : [];
            $reason = !empty($meta['timed_out']) ? 'socket timed out' : 'connection closed';
            throw new RuntimeException('SMTP reply not received (' . $reason . ').');
        }
        $buffer .= $line;
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }
    return [(int) substr($buffer, 0, 3), trim($buffer)];
}

function aurea_smtp_expect($socket, array $codes, string $stage): string
{
    [$code, $text] = aurea_smtp_read($socket);
    if (!in_array($code, $codes, true)) {
        $clean = trim((string) preg_replace('/\s+/', ' ', $text));
        if (strlen($clean) > 300) {
            $clean = substr($clean, 0, 300) . '...';
        }
        throw new RuntimeException(sprintf('SMTP %s failed: server replied "%s" (code %d).', $stage, $clean, $code));
    }
    return $text;
}

function aurea_smtp_command($socket, string $command, array $codes, string $stage): string
{
    if (@fwrite($socket, $command . "\r\n") === false) {
        throw new RuntimeException('SMTP write failed at ' . $stage . '.');
    }
    return aurea_smtp_expect($socket, $codes, $stage);
}

function aurea_smtp_send(array $smtp, string $from_email, string $from_name, string $to, string $subject, string $body): void
{
    $host = trim((string) ($smtp['host'] ?? ''));
    $port = max(1, min(65535, (int) ($smtp['port'] ?? 587)));
    $encryption = strtolower(trim((string) ($smtp['encryption'] ?? '')));
    if ($encryption === 'none') {
        $encryption = '';
    }
    if (!in_array($encryption, ['', 'tls', 'ssl'], true)) {
        throw new RuntimeException('Unsupported SMTP encryption "' . $encryption . '". Use tls, ssl or none.');
    }
    $timeout = max(5, min(30, (int) ($smtp['timeout'] ?? 12)));
    $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;

    $context = stream_context_create([
        'ssl' => [
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false,
        ],
    ]);

    $errno = 0;
    $errstr = '';
    $socket = @stream_socket_client($remote, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
    if (!is_resource($socket)) {
        throw new RuntimeException(sprintf(
            'SMTP connection to %s:%d (%s) failed: %s (errno %d).',
            $host,
            $port,
            $encryption === '' ? 'plain' : $encryption,
            $errstr !== '' ? $errstr : 'no error text',
            $errno
        ));
    }
    stream_set_timeout($socket, $timeout);

    try {
        aurea_smtp_expect($socket, [220], 'greeting');
        $ehlo = 'EHLO ' . aurea_smtp_hostname();
        $ehlo_text = aurea_smtp_command($socket, $ehlo, [250], 'EHLO');

        if ($encryption === 'tls') {
            if (stripos($ehlo_text, 'STARTTLS') === false) {
                throw new RuntimeException('SMTP server does not advertise STARTTLS. Use port 465 with encryption "ssl" or set encryption to "none".');
            }
            aurea_smtp_command($socket, 'STARTTLS', [220], 'STARTTLS');
            $method = defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT')
                ? STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT
                : STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (!@stream_socket_enable_crypto($socket, true, $method)) {
                throw new RuntimeException('SMTP TLS negotiation failed. Check encryption (tls on 587, ssl on 465).');
            }
            $meta = stream_get_meta_data($socket);
            $protocol = (string) ($meta['crypto']['protocol'] ?? 'TLS');
            aurea_mail_log('tls active protocol=' . $protocol);
            $ehlo_text = aurea_smtp_command($socket, $ehlo, [250], 'EHLO after STARTTLS');
        }

        $username = trim((string) ($smtp['username'] ?? ''));
        if ($username !== '') {
            $password = (string) ($smtp['password'] ?? '');
            if ($password === '') {
                throw new RuntimeException('SMTP password is not configured. Set AUREA_SMTP_PASSWORD or smtp.password in config/mail.local.php.');
            }

            $methods = '';
            if (preg_match('/^250[- ]AUTH[ =](.+)$/mi', $ehlo_text, $match)) {
                $methods = strtoupper(str_replace("\r", '', $match[1]));
            }

            if (str_contains($methods, 'LOGIN')) {
                aurea_smtp_command($socket, 'AUTH LOGIN', [334], 'AUTH LOGIN');
                aurea_smtp_command($socket, base64_encode($username), [334], 'AUTH username');
                aurea_smtp_command($socket, base64_encode($password), [235], 'AUTH password');
            } elseif (str_contains($methods, 'PLAIN')) {
                aurea_smtp_command($socket, 'AUTH PLAIN ' . base64_encode("\0" . $username . "\0" . $password), [235], 'AUTH PLAIN');
            } else {
                throw new RuntimeException('SMTP server did not advertise AUTH LOGIN or AUTH PLAIN. Check the host and port, and whether authentication is required.');
            }
            aurea_mail_log('authenticated user=' . $username);
        }

        aurea_smtp_command($socket, 'MAIL FROM:<' . $from_email . '>', [250], 'MAIL FROM');
        aurea_smtp_command($socket, 'RCPT TO:<' . $to . '>', [250, 251], 'RCPT TO');
        aurea_smtp_command($socket, 'DATA', [354], 'DATA');

        $domain = (string) substr(strrchr($from_email, '@') ?: '', 1);
        $message_id = bin2hex(random_bytes(16)) . '@' . ($domain !== '' ? $domain : 'aurea.local');

        $payload = implode("\r\n", [
            'Date: ' . date(DATE_RFC2822),
            'Message-ID: <' . $message_id . '>',
            'From: ' . aurea_mail_from($from_email, $from_name),
            'To: <' . $to . '>',
            'Reply-To: ' . $from_email,
            'Subject: =?UTF-8?B?' . base64_encode($subject) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            '',
            $body,
        ]);
        $payload = preg_replace('/\r?\n/', "\r\n", $payload) ?? $payload;
        $payload = preg_replace('/^\./m', '..', $payload) ?? $payload;
        if (@fwrite($socket, $payload . "\r\n.\r\n") === false) {
            throw new RuntimeException('SMTP write failed while sending the message body.');
        }
        aurea_smtp_expect($socket, [250], 'message body');
        aurea_mail_log('accepted message-id=' . $message_id);
        @fwrite($socket, "QUIT\r\n");
    } finally {
        @fclose($socket);
    }
}
