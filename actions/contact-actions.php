<?php
declare(strict_types=1);

/**
 * Contact and private-viewing requests. Messages are stored in
 * contact_messages and read from the atelier desk (phpMyAdmin).
 */
function handle_contact_action(string $action, PDO $pdo): bool
{
    if ($action !== 'contact') {
        return false;
    }

    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        throw new DomainException('That message could not be sent.');
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $kind = ($_POST['kind'] ?? '') === 'appointment' ? 'appointment' : 'contact';

    if (
        mb_strlen($name) < 2 || mb_strlen($name) > 100
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160
        || mb_strlen($phone) > 30
        || mb_strlen($subject) > 180
        || mb_strlen($message) < 10 || mb_strlen($message) > 4000
    ) {
        throw new DomainException('Please add your name, a valid email address and a message of at least ten characters.');
    }

    $pdo->prepare(
        'INSERT INTO contact_messages (name, email, phone, subject, message, kind) VALUES (?, ?, ?, ?, ?, ?)'
    )->execute([$name, $email, $phone, $subject, $message, $kind]);

    flash('success', 'Your note is with the atelier. We reply the same working day.');
    redirect(page_url('contact'));
}
