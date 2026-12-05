<?php
declare(strict_types=1);

/*
 * SMTP settings for transactional mail (password reset codes).
 *
 * SMTP is required. PHP mail() is intentionally not used because a
 * successful mail() call cannot prove the message was accepted for delivery,
 * which would let the site show a false "code sent" message.
 *
 * Keep secrets out of this file. Provide credentials through environment
 * variables, or copy the array into config/mail.local.php (git-ignored):
 *
 *   AUREA_SMTP_HOST        mail.your-provider.com
 *   AUREA_SMTP_PORT        587 (STARTTLS) or 465 (SSL)
 *   AUREA_SMTP_USER        mailbox login
 *   AUREA_SMTP_PASSWORD    app password / SMTP key
 *   AUREA_SMTP_ENCRYPTION  tls | ssl | none
 *   AUREA_MAIL_FROM        no-reply@yourdomain.com (must be allowed by the relay)
 *
 * Attempts and failures are written to logs/mail.log; passwords never are.
 */

return [
    'from_email' => (string) (getenv('AUREA_MAIL_FROM') ?: ''),
    'from_name' => 'Aurea Jewellery',
    'smtp' => [
        'host' => (string) (getenv('AUREA_SMTP_HOST') ?: ''),
        'port' => (int) (getenv('AUREA_SMTP_PORT') ?: 587),
        'username' => (string) (getenv('AUREA_SMTP_USER') ?: ''),
        'password' => (string) (getenv('AUREA_SMTP_PASSWORD') ?: ''),
        'encryption' => strtolower((string) (getenv('AUREA_SMTP_ENCRYPTION') ?: 'tls')),
        'timeout' => 15,
    ],
];
