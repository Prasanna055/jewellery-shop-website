<?php
$access = ($_GET['access'] ?? '') === 'staff' ? 'staff' : 'client';
$is_staff = $access === 'staff';
$staff_register = $is_staff && ($_GET['mode'] ?? '') === 'register';
$next = (string) ($_GET['next'] ?? '');
$next = in_array($next, ['checkout', 'cart', 'wishlist', 'tracking', 'account', 'admin'], true) ? $next : '';
$self = 'index.php?page=login';
if ($is_staff) {
    $self .= '&access=staff' . ($staff_register ? '&mode=register' : '');
} elseif ($next !== '') {
    $self .= '&next=' . rawurlencode($next);
}
$client_register_url = page_url('register', $next !== '' ? ['next' => $next] : []);
$staff_register_url = page_url('login', ['access' => 'staff', 'mode' => 'register']);
$client_login_url = page_url('login', $next !== '' ? ['next' => $next] : []);
$staff_login_url = page_url('login', ['access' => 'staff']);
?>
<?php if ($staff_register): ?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('login')) ?>" data-validate novalidate>
  <nav class="au-auth-tabs" aria-label="Registration type">
    <a class="au-auth-tab" href="<?= e($client_register_url) ?>">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Customer Registration</span>
    </a>
    <a class="au-auth-tab is-active" href="<?= e($staff_register_url) ?>" aria-current="page">
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
      <span>Staff Registration</span>
    </a>
  </nav>
  <header class="au-auth-head">
    <h1>Staff Registration</h1>
    <p>Create your atelier desk account to manage orders, clients and the collection.</p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="action" value="staff-register"><input type="hidden" name="return_to" value="<?= e($self) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="staff-name">Full Name</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
      </span>
      <input id="staff-name" name="name" type="text" autocomplete="name" placeholder="Full Name" maxlength="80" required>
    </div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="staff-email">Work Email Address</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
      </span>
      <input id="staff-email" name="email" type="email" autocomplete="email" placeholder="Work Email Address" maxlength="160" required>
    </div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="staff-password">Password</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      </span>
      <input id="staff-password" name="password" type="password" autocomplete="new-password" placeholder="Password" minlength="10" required aria-describedby="staff-strength">
      <button class="au-auth-field__toggle" type="button" data-password-toggle="staff-password" aria-label="Show password" aria-pressed="false">
        <svg class="au-auth-eye-open" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="au-auth-eye-closed" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.2 18.2 0 0 1-2.1 2.9M6.6 6.6C3.6 8.4 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
      </button>
    </div>
    <div class="au-strength" id="staff-strength" data-strength="#staff-password" data-level="0"><span class="au-strength__track"><span class="au-strength__fill" data-strength-fill></span></span><span class="au-strength__label" data-strength-label>Use 10 characters or more</span></div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="staff-code">Staff Invite Code</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M12 3 5 6v6c0 4.4 3 7.4 7 9 4-1.6 7-4.6 7-9V6l-7-3Z"/><circle cx="12" cy="11" r="2"/><path d="M12 13v3"/></svg>
      </span>
      <input id="staff-code" name="staff_code" type="text" autocomplete="off" spellcheck="false" placeholder="Staff Invite Code" required>
    </div>
  </div>
  <button class="au-auth-submit" type="submit">
    <span>Create Staff Account</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <div class="au-auth-divider"><span>OR</span></div>
  <p class="au-auth-switch">
    Already on staff?
    <a href="<?= e($staff_login_url) ?>">Staff Sign In</a>
    <span class="au-auth-sep" aria-hidden="true"></span>
    <a href="<?= e($client_login_url) ?>">Customer Sign In</a>
  </p>
</form>
<?php else: ?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('login')) ?>" data-validate novalidate>
  <nav class="au-auth-tabs" aria-label="Login type">
    <a class="au-auth-tab<?= $is_staff ? '' : ' is-active' ?>" href="<?= e($client_login_url) ?>"<?= $is_staff ? '' : ' aria-current="page"' ?>>
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Customer Login</span>
    </a>
    <a class="au-auth-tab<?= $is_staff ? ' is-active' : '' ?>" href="<?= e($staff_login_url) ?>"<?= $is_staff ? ' aria-current="page"' : '' ?>>
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="M3 12h18"/></svg>
      <span>Staff Login</span>
    </a>
  </nav>
  <header class="au-auth-head">
    <h1><?= $is_staff ? 'Staff Login' : 'Login to Your Account' ?></h1>
    <p><?= $is_staff
        ? 'Access the atelier desk to manage orders, clients and the catalogue.'
        : 'Access your account to continue shopping.' ?></p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="action" value="login"><input type="hidden" name="next" value="<?= e($is_staff ? 'admin' : $next) ?>"><input type="hidden" name="return_to" value="<?= e($self) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="login-email">Email Address</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
      </span>
      <input id="login-email" name="email" type="email" autocomplete="username" placeholder="Email Address" required>
    </div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="login-password">Password</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      </span>
      <input id="login-password" name="password" type="password" autocomplete="current-password" placeholder="Password" required>
      <button class="au-auth-field__toggle" type="button" data-password-toggle="login-password" aria-label="Show password" aria-pressed="false">
        <svg class="au-auth-eye-open" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="au-auth-eye-closed" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.2 18.2 0 0 1-2.1 2.9M6.6 6.6C3.6 8.4 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
      </button>
    </div>
  </div>
  <div class="au-auth-meta">
    <label class="au-auth-remember"><input type="checkbox" name="remember" value="1"><span>Remember Me</span></label>
  </div>
  <button class="au-auth-submit" type="submit">
    <span>Login</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <div class="au-auth-divider"><span>OR</span></div>
  <p class="au-auth-switch">
    <?= $is_staff ? 'New to the desk?' : 'New to Aurea?' ?>
    <a href="<?= e($client_register_url) ?>">Client Registration</a>
    <span class="au-auth-sep" aria-hidden="true"></span>
    <a href="<?= e($staff_register_url) ?>">Staff Registration</a>
  </p>
</form>
<?php endif; ?>
