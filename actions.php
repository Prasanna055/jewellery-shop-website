<?php
declare(strict_types=1);

if (!defined('AUREA_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

require __DIR__ . '/actions/auth-actions.php';
require __DIR__ . '/actions/password-reset-actions.php';
require __DIR__ . '/actions/cart-actions.php';
require __DIR__ . '/actions/wishlist-actions.php';
require __DIR__ . '/actions/checkout-actions.php';
require __DIR__ . '/actions/contact-actions.php';
require __DIR__ . '/actions/order-actions.php';
require __DIR__ . '/actions/return-actions.php';
require __DIR__ . '/actions/admin-actions.php';

function handle_post(string $action): void
{
    $pdo = db();
    if (handle_auth_action($action, $pdo)) {
        return;
    }
    if (handle_password_reset_action($action, $pdo)) {
        return;
    }
    if (handle_cart_action($action, $pdo)) {
        return;
    }
    if (handle_wishlist_action($action, $pdo)) {
        return;
    }
    if (handle_checkout_action($action, $pdo)) {
        return;
    }
    if (handle_contact_action($action, $pdo)) {
        return;
    }
    if (handle_return_action($action, $pdo)) {
        return;
    }
    if (handle_admin_action($action, $pdo)) {
        return;
    }
    throw new DomainException('That action is not available.');
}

function auth_next_url(string $fallback): string
{
    $next = (string) ($_POST['next'] ?? '');
    $allowed = [
        'checkout' => page_url('checkout'),
        'cart' => page_url('cart'),
        'wishlist' => page_url('wishlist'),
        'tracking' => page_url('tracking'),
        'account' => page_url('account'),
        'admin' => page_url('admin'),
    ];
    return $allowed[$next] ?? $fallback;
}
