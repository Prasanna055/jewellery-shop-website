<?php
$auth_title = $title ?? 'Aurea | Fine jewellery';
$auth_flashes = take_flashes();
$auth_is_login = (($page ?? '') === 'login');
$auth_is_forgot = (($page ?? '') === 'forgot-password');
$auth_is_staff = $auth_is_login && ($_GET['access'] ?? '') === 'staff';
$auth_is_staff_register = $auth_is_staff && ($_GET['mode'] ?? '') === 'register';
$auth_is_register = (($page ?? '') === 'register') || $auth_is_staff_register;
$auth_form_design = $auth_is_login || $auth_is_register || $auth_is_forgot;
$auth_meta = $auth_is_staff_register
    ? 'Create a staff account for the Aurea atelier desk.'
    : ($auth_is_staff
        ? 'Staff access to the Aurea atelier desk.'
        : ($auth_is_register
            ? 'Create your Aurea account to save pieces and follow orders.'
            : ($auth_is_forgot
                ? 'Reset your Aurea account password with a six-digit email code.'
                : 'Sign in to your Aurea account.')));
$auth_welcome_strong = $auth_is_forgot
    ? 'A Quiet Reset'
    : ($auth_is_staff_register
        ? 'The Atelier Desk'
        : ($auth_is_register ? 'Begin Your Story' : 'Discover Timeless Beauty'));
$auth_welcome_text = $auth_is_forgot
    ? 'We will send a six-digit code to your registered email so you can choose a new password in private.'
    : ($auth_is_staff_register
        ? 'Create your staff account to manage orders, clients and the collection with confidence.'
        : ($auth_is_register
            ? 'Open an account to keep your orders, saved pieces and service notes beautifully together.'
            : 'Explore our exquisite jewellery collection and experience luxury like never before.'));
$auth_scene_image = $auth_is_staff_register
    ? 'assets/images/catalog/diamond-necklace-black-display.jpg'
    : ($auth_is_login || $auth_is_forgot
        ? 'assets/images/catalog/diamond-bangles-retail-display.jpg'
        : 'assets/images/catalog/bridal-diamond-necklace-portrait.jpg');
?>
<!doctype html>
<html lang="en" dir="ltr" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#ffffff">
  <link rel="icon" type="image/svg+xml" href="assets/images/logo/aurea-mark.svg">
  <title><?= e($auth_title) ?></title>
  <script>try{var r=document.documentElement;if(localStorage.getItem('aurea:theme')==='dark')r.dataset.theme='dark';if(localStorage.getItem('aurea:dir')==='rtl')r.setAttribute('dir','rtl')}catch(e){}</script>
  <meta name="description" content="<?= e($auth_meta) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400..700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=shop-20261119j">
  <link rel="stylesheet" href="assets/css/responsive.css?v=shop-20261119j">
</head>
<body class="au-auth-page<?= $auth_form_design ? ' au-auth-page--form' : '' ?>">
<a class="au-skip-link" href="#main">Skip to content</a>
<div class="au-auth-shell">
  <aside class="au-auth-scene">
    <img class="au-auth-scene__img" src="<?= e($auth_scene_image) ?>" alt="" width="1200" height="1500">
    <span class="au-auth-scene__veil" aria-hidden="true"></span>
    <div class="au-auth-scene__top">
      <a class="au-brand" href="<?= e(page_url('home')) ?>" aria-label="Aurea home">
        <span>Aurea</span><small>fine jewellery</small>
      </a>
      <a class="au-auth-scene__back" href="<?= e(page_url('shop')) ?>">The vitrine ↗</a>
    </div>
    <div class="au-auth-welcome">
      <span class="au-auth-welcome__script">Welcome to</span>
      <h2>Aurea Jewellery</h2>
      <span class="au-auth-welcome__ornament" aria-hidden="true">
        <svg viewBox="0 0 32 24" width="34" height="26" fill="none" stroke="currentColor" stroke-width="1.2" focusable="false"><path d="M16 2 30 12 16 22 2 12 16 2Z"/><path d="M16 7 24 12l-8 5-8-5 8-5Z"/></svg>
      </span>
      <strong><?= e($auth_welcome_strong) ?></strong>
      <p><?= e($auth_welcome_text) ?></p>
    </div>
  </aside>
  <main class="au-auth-page__main" id="main">
    <div class="au-auth-page__tools">
      <button class="au-theme-toggle" type="button" aria-label="Switch colour theme">◐</button>
      <button class="au-dir-toggle" type="button" data-dir-toggle aria-label="Switch to right-to-left layout" aria-pressed="false">RTL</button>
    </div>
    <div class="au-auth-page__inner">
      <?php if ($auth_flashes): ?>
        <div class="au-toast-notification" aria-live="polite">
          <?php foreach ($auth_flashes as $notice): ?>
            <div class="au-flash au-flash--<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
