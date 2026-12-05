<?php
$desk_flashes = take_flashes();
?>
<!doctype html>
<html lang="en" dir="ltr" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b0b0b">
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/svg+xml" href="assets/images/logo/aurea-mark.svg">
  <title>Atelier desk sign-in | Aurea</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400..700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=shop-20261117e">
  <link rel="stylesheet" href="assets/css/responsive.css?v=shop-20261117e">
  <link rel="stylesheet" href="assets/css/admin.css?v=shop-20261117e">
</head>
<body class="au-desk-page">
<main class="au-desk" id="main">
  <section class="au-desk__scene">
    <div class="au-desk__brand">
      <a class="au-brand au-desk__wordmark" href="<?= e(page_url('home')) ?>">
        <span>Aurea</span><small>fine jewellery</small>
      </a>
      <span class="au-desk__badge">Atelier desk</span>
    </div>
    <div class="au-desk__copy">
      <span class="au-eyebrow">Administration · restricted</span>
      <h1>The house, <em>in numbers.</em></h1>
      <p>Orders, the catalogue, coupons and client ledgers — the working view of the Aurea atelier.</p>
      <ul class="au-desk__points">
        <li><span>01</span><div><b>Orders and dispatch</b><small>Move a parcel from the bench to delivered.</small></div></li>
        <li><span>02</span><div><b>Catalogue and pricing</b><small>Publish, retire and reprice in the same ledger.</small></div></li>
        <li><span>03</span><div><b>Clients and reviews</b><small>Moderate notes and keep accounts active.</small></div></li>
      </ul>
    </div>
    <p class="au-desk__footnote">Staff access only. Client accounts sign in through the <a href="<?= e(page_url('login')) ?>">storefront</a>.</p>
  </section>
  <section class="au-desk__panel">
    <div class="au-desk__card">
      <?php if ($desk_flashes): ?>
        <div class="au-toast-notification" aria-live="polite">
          <?php foreach ($desk_flashes as $notice): ?>
            <div class="au-flash au-flash--<?= e($notice['type']) ?>"><?= e($notice['message']) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <form class="au-form-card au-auth-form" method="post" action="<?= e(page_url('admin')) ?>" data-validate novalidate>
        <span class="au-eyebrow">Staff access</span>
        <h2>Sign in to <em>the desk.</em></h2>
        <p>Use your atelier email address and password. Sessions expire when the browser closes.</p>
        <?= csrf_field() ?><input type="hidden" name="action" value="login"><input type="hidden" name="next" value="admin"><input type="hidden" name="return_to" value="index.php?page=admin">
        <div class="au-field"><label for="desk-email">Email address</label><input id="desk-email" name="email" type="email" autocomplete="username" required></div>
        <div class="au-field">
          <label for="desk-password">Password</label>
          <div class="au-field-control"><input id="desk-password" name="password" type="password" autocomplete="current-password" required><button class="au-field-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div>
        </div>
        <button class="au-button au-button--full" type="submit">Enter the desk ↗</button>
        <p class="au-form-switch"><a href="<?= e(page_url('home')) ?>">← Back to the storefront</a></p>
      </form>
    </div>
  </section>
</main>
<script src="assets/js/main.js?v=shop-20261117e" defer></script>
</body>
</html>
