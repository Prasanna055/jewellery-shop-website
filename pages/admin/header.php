<?php
$current_title = $title ?? 'Admin dashboard | Aurea';
$flashes = take_flashes();
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b0b0b">
  <link rel="icon" type="image/svg+xml" href="assets/images/logo/aurea-mark.svg">
  <title><?= e($current_title) ?></title>
  <script>try{if(localStorage.getItem('aurea:theme')==='dark')document.documentElement.dataset.theme='dark'}catch(e){}</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400..700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=shop-20261117e">
  <link rel="stylesheet" href="assets/css/responsive.css?v=shop-20261117e">
  <link rel="stylesheet" href="assets/css/admin.css?v=shop-20261117e">
</head>
<body class="au-admin-body">
<div class="au-admin-shell">
  <?php require __DIR__ . '/sidebar.php'; ?>
  <div class="au-admin-main">
    <header class="au-admin-topbar">
      <div>
        <span class="au-eyebrow">Aurea House · administration</span>
        <h1><?= e($admin_heading ?? 'The atelier desk') ?></h1>
      </div>
      <div class="au-admin-topbar__actions">
        <a class="au-admin-ghost" href="<?= e(page_url('home')) ?>">View storefront</a>
        <button class="au-theme-toggle" type="button" aria-label="Switch colour theme">◐</button>
        <button class="au-admin-ghost au-admin-dir" type="button" data-dir-toggle aria-label="Switch layout direction">RTL</button>
        <form method="post" action="<?= e(page_url('account')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button class="au-admin-ghost" type="submit">Sign out</button></form>
      </div>
    </header>
    <div class="au-admin-content">
      <?php if ($flashes): ?>
        <div class="au-toast-notification" aria-live="polite">
          <?php foreach ($flashes as $notice): ?><div class="au-flash au-flash--<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>
