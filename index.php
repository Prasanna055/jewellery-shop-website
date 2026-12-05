<?php
declare(strict_types=1);

require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/navbar.php';
require __DIR__ . '/includes/sections.php';
require __DIR__ . '/includes/banners.php';
require __DIR__ . '/includes/sections-plus.php';
require __DIR__ . '/includes/page-extras.php';
require __DIR__ . '/includes/five-sections.php';
require __DIR__ . '/includes/page-sections.php';
define('AUREA_BOOTSTRAPPED', true);
require __DIR__ . '/actions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        handle_post((string) ($_POST['action'] ?? ''));
    } catch (DomainException $error) {
        flash('error', $error->getMessage());
        $back = local_return_url((string) ($_POST['return_to'] ?? ''), page_url('home'));
        redirect($back);
    }
}

$page = (string) ($_GET['page'] ?? 'home');
$aliases = ['product-details' => 'product', 'my-account' => 'account', 'orders' => 'tracking', 'order-tracking' => 'tracking', 'order-confirmation' => 'order', 'return' => 'returns'];
if (isset($aliases[$page])) {
    $page = $aliases[$page];
}
$allowed_pages = ['home', 'shop', 'product', 'categories', 'wishlist', 'cart', 'checkout', 'login', 'register', 'forgot-password', 'account', 'tracking', 'order', 'returns', 'contact', 'admin'];
if (!in_array($page, $allowed_pages, true)) {
    $page = 'home';
}

$titles = [
    'home' => 'Aurea | Fine jewellery',
    'shop' => 'Shop jewellery | Aurea',
    'product' => 'Product details | Aurea',
    'categories' => 'Categories | Aurea',
    'wishlist' => 'Wishlist | Aurea',
    'cart' => 'Your bag | Aurea',
    'checkout' => 'Checkout | Aurea',
    'login' => 'Sign in | Aurea',
    'register' => 'Create an account | Aurea',
    'forgot-password' => 'Reset your password | Aurea',
    'account' => 'My account | Aurea',
    'tracking' => 'Order tracking | Aurea',
    'order' => 'Order confirmation | Aurea',
    'returns' => 'Returns and exchanges | Aurea',
    'contact' => 'Contact the atelier | Aurea',
    'admin' => 'Admin dashboard | Aurea',
];
$title = $titles[$page];
if ($page === 'login' && ($_GET['access'] ?? '') === 'staff') {
    $title = ($_GET['mode'] ?? '') === 'register' ? 'Staff onboarding | Aurea' : 'Staff access | Aurea';
}

if (in_array($page, ['checkout', 'account', 'order'], true)) {
    require_login($page);
}
if ($page === 'forgot-password' && isset($_GET['restart'])) {
    unset($_SESSION['_pwdreset_email'], $_SESSION['_pwdreset_verified'], $_SESSION['_pwdreset_next_send']);
    redirect(page_url('forgot-password'));
}
if ($page === 'checkout' && !cart_items()) {
    flash('error', 'Your bag is empty.');
    redirect(page_url('shop'));
}
if ($page === 'product' && !product_by_sku(trim((string) ($_GET['sku'] ?? '')))) {
    flash('error', 'That piece is no longer in the vitrine.');
    redirect(page_url('shop'));
}
if ($page === 'admin') {
    $desk_user = current_user();
    if (!$desk_user) {
        require __DIR__ . '/pages/admin/login.php';
        exit;
    }
    if ($desk_user['role'] !== 'admin') {
        http_response_code(403);
        exit('You do not have permission to view this page.');
    }
    require __DIR__ . '/pages/admin/dashboard.php';
    exit;
}

if (in_array($page, ['login', 'register', 'forgot-password'], true)) {
    require __DIR__ . '/includes/auth-shell.php';
    require __DIR__ . '/pages/' . $page . '.php';
    require __DIR__ . '/includes/auth-shell-end.php';
    exit;
}

require __DIR__ . '/includes/header.php';

$files = [
    'product' => 'product-details.php',
    'account' => 'my-account.php',
    'tracking' => 'order-tracking.php',
];
$view = __DIR__ . '/pages/' . ($files[$page] ?? $page . '.php');
require $view;

if ($page === 'home') {
    render_page_extras('home');
}
if ($page === 'shop') {
    render_five_sections($page, (string) ($_GET['cat'] ?? ''));
}
if ($page === 'contact') {
    render_five_sections('contact');
}
render_page_sections($page);

require __DIR__ . '/includes/footer.php';
