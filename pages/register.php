<?php
$next = (string) ($_GET['next'] ?? '');
$next = in_array($next, ['checkout', 'cart', 'wishlist', 'tracking', 'account'], true) ? $next : '';
$client_login_url = page_url('login', $next !== '' ? ['next' => $next] : []);
$staff_login_url = page_url('login', ['access' => 'staff']);
$staff_register_url = page_url('login', ['access' => 'staff', 'mode' => 'register']);
?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('register')) ?>" data-validate novalidate>
  <nav class="au-auth-tabs" aria-label="Registration type">
    <a class="au-auth-tab is-active" href="<?= e(page_url('register', $next !== '' ? ['next' => $next] : [])) ?>" aria-current="page">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Customer Registration</span>
    </a>
    <a class="au-auth-tab" href="<?= e($staff_register_url) ?>">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
      <span>Staff Registration</span>
    </a>
  </nav>
  <header class="au-auth-head">
    <h1>Create Your Account</h1>
    <p>Save the pieces you love and keep every order in one place.</p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="action" value="register"><input type="hidden" name="next" value="<?= e($next) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reg-name">Full Name</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
      </span>
      <input id="reg-name" name="name" type="text" autocomplete="name" placeholder="Full Name" required minlength="2" maxlength="80">
    </div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reg-email">Email Address</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
      </span>
      <input id="reg-email" name="email" type="email" autocomplete="email" placeholder="Email Address" required maxlength="160">
    </div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reg-password">Password</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      </span>
      <input id="reg-password" name="password" type="password" autocomplete="new-password" placeholder="Password" required minlength="10" aria-describedby="reg-strength">
      <button class="au-auth-field__toggle" type="button" data-password-toggle="reg-password" aria-label="Show password" aria-pressed="false">
        <svg class="au-auth-eye-open" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="au-auth-eye-closed" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.2 18.2 0 0 1-2.1 2.9M6.6 6.6C3.6 8.4 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
      </button>
    </div>
    <div class="au-strength" id="reg-strength" data-strength="#reg-password" data-level="0"><span class="au-strength__track"><span class="au-strength__fill" data-strength-fill></span></span><span class="au-strength__label" data-strength-label>Use 10 characters or more</span></div>
  </div>
  <button class="au-auth-submit" type="submit">
    <span>Create Account</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <div class="au-auth-divider"><span>OR</span></div>
  <p class="au-auth-switch">
    Already have an account?
    <a href="<?= e($client_login_url) ?>">Customer Sign In</a>
    <span class="au-auth-sep" aria-hidden="true"></span>
    <a href="<?= e($staff_login_url) ?>">Staff Sign In</a>
  </p>
  <p class="au-auth-legal">By creating an account you agree to the terms of sale and the privacy note.</p>
</form>
