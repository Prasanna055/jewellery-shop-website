<?php
declare(strict_types=1);

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    $statement = db()->prepare('SELECT id, name, email, phone, role FROM users WHERE id = ? AND is_active = 1');
    $statement->execute([(int) $_SESSION['user_id']]);
    $user = $statement->fetch();
    if (!$user) {
        unset($_SESSION['user_id']);
        return null;
    }
    return $user;
}

function require_login(string $next = 'account'): array
{
    $user = current_user();
    if (!$user) {
        flash('error', 'Please sign in to continue.');
        redirect(page_url('login', ['next' => $next]));
    }
    return $user;
}

function require_admin(string $next = 'admin'): array
{
    $user = require_login($next);
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
    return $user;
}
