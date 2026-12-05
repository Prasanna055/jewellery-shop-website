<?php
$current_user = current_user();
$cart_items_count = cart_count();
$wishlist_count = count(wishlist_skus());
$flashes = take_flashes();
$current_title = $title ?? 'Aurea | Fine jewellery';
$current_page = $page ?? 'home';
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#ffffff">
  <link rel="icon" type="image/svg+xml" href="assets/images/logo/aurea-mark.svg">
  <title><?= e($current_title) ?></title>
  <script>try{if(localStorage.getItem('aurea:theme')==='dark')document.documentElement.dataset.theme='dark'}catch(e){}</script>
  <meta name="description" content="Fine jewellery from the Aurea atelier in Bengaluru. BIS hallmarked platinum, IGI-certified white diamonds and complimentary insured delivery across India.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400..700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=shop-20261119j">
  <link rel="stylesheet" href="assets/css/responsive.css?v=shop-20261119j">
  <link rel="stylesheet" href="assets/css/home.css?v=shop-20261119j">
  <link rel="stylesheet" href="assets/css/animations.css?v=shop-20261119j">
  <link rel="stylesheet" href="assets/css/shop.css?v=shop-20261119j">
</head>
<body class="au-page-<?= e($current_page) ?>">
<a class="au-skip-link" href="#main">Skip to content</a>
<header class="au-site-header" data-header>
  <div class="au-container au-header-main">
    <button class="au-menu-toggle" type="button" aria-expanded="false" aria-controls="nav-drawer" aria-label="Open navigation">
      <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    </button>
    <a class="au-brand<?= $current_page === 'home' ? ' is-active' : '' ?>" href="<?= e(page_url('home')) ?>"<?= $current_page === 'home' ? ' aria-current="page"' : '' ?> aria-label="Aurea home">
        <span class="au-brand__text">Aurea</span><small>fine jewellery</small>
      </a>
    <?php navbar_primary_links($current_page); ?>
    <div class="au-header-actions">
      <?php if ($current_user): ?>
        <a class="au-dash-link<?= in_array($current_page, ['account', 'admin'], true) ? ' is-active' : '' ?>" href="<?= e(page_url($current_user['role'] === 'admin' ? 'admin' : 'account')) ?>"<?= in_array($current_page, ['account', 'admin'], true) ? ' aria-current="page"' : '' ?>>
          <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="9" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/><rect x="13.5" y="3.5" width="7" height="5" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/><rect x="13.5" y="11.5" width="7" height="9" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/><rect x="3.5" y="15.5" width="7" height="5" rx="1" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>
          <span class="au-dash-link__label">Dashboard</span>
        </a>
      <?php endif; ?>
      <button class="au-search-toggle" type="button" aria-expanded="false" aria-controls="search-panel" aria-label="Open search">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m16 16 4.2 4.2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
      <a class="au-account-link<?= in_array($current_page, ['account', 'login', 'register'], true) ? ' is-active' : '' ?>" href="<?= e(page_url($current_user ? 'account' : 'login')) ?>" aria-label="<?= $current_user ? 'My account' : 'Sign in' ?>"<?= $current_page === 'account' ? ' aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="8.4" r="3.4" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M5.4 19.6c.7-3.3 3.3-5.1 6.6-5.1s5.9 1.8 6.6 5.1" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </a>
      <a class="au-wishlist-link<?= $current_page === 'wishlist' ? ' is-active' : '' ?>" href="<?= e(page_url('wishlist')) ?>" aria-label="Wishlist"<?= $current_page === 'wishlist' ? ' aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 20s-7-4.35-7-9a4 4 0 0 1 7-2.65A4 4 0 0 1 19 11c0 4.65-7 9-7 9Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
        <span class="au-counter"><?= $wishlist_count ?></span>
      </a>
      <a class="au-cart-link<?= in_array($current_page, ['cart', 'checkout'], true) ? ' is-active' : '' ?>" href="<?= e(page_url('cart')) ?>" aria-label="Shopping bag"<?= in_array($current_page, ['cart', 'checkout'], true) ? ' aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M5 8h14l-1 12H6L5 8Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8V6a3 3 0 0 1 6 0v2" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        <span class="au-counter"><?= $cart_items_count ?></span>
      </a>
      <button class="au-theme-toggle" type="button" aria-label="Switch colour theme">◐</button>
    </div>
  </div>
  <div class="au-search-panel" id="search-panel" hidden>
    <div class="au-container">
      <form class="au-search-form" method="get" action="index.php" role="search">
        <input type="hidden" name="page" value="shop">
        <label class="au-sr-only" for="header-q">Search jewellery</label>
        <input id="header-q" name="q" type="search" placeholder="Search a stone, a piece or a category" value="<?= e($_GET['q'] ?? '') ?>" autocomplete="off">
        <button class="au-button" type="submit">Search</button>
      </form>
      <div class="au-search-quick">
        <span>Often searched</span>
        <a href="<?= e(page_url('shop', ['cat' => 'necklaces'])) ?>">Diamond necklaces</a>
        <a href="<?= e(page_url('shop', ['cat' => 'rings'])) ?>">Solitaire rings</a>
        <a href="<?= e(page_url('shop', ['cat' => 'bridal'])) ?>">Bridal sets</a>
        <a href="<?= e(page_url('categories')) ?>">All categories</a>
      </div>
    </div>
  </div>
</header>
<div class="au-nav-scrim" data-nav-close hidden></div>
<?php navbar_drawer($current_page); ?>
<main id="main">
<?php if ($flashes): ?>
  <div class="au-toast-notification" aria-live="polite">
    <?php foreach ($flashes as $notice): ?>
      <div class="au-flash au-flash--<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
