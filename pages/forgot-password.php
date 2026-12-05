<?php
$login_url = page_url('login');
$staff_login_url = page_url('login', ['access' => 'staff']);
$self = page_url('forgot-password');
$reset_email = strtolower(trim((string) ($_SESSION['_pwdreset_email'] ?? '')));
$reset_verified = $_SESSION['_pwdreset_verified'] ?? null;
$reset_step = 1;
if ($reset_email !== '') {
    $reset_step = 2;
    if (
        is_array($reset_verified)
        && ($reset_verified['email'] ?? '') === $reset_email
        && time() - (int) ($reset_verified['at'] ?? 0) <= AUREA_OTP_VERIFIED_TTL
    ) {
        $reset_step = 3;
    }
}
$resend_wait = max(0, (int) ($_SESSION['_pwdreset_next_send'] ?? 0) - time());
?>
<?php if ($reset_step === 1): ?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('forgot-password')) ?>" data-validate novalidate>
  <header class="au-auth-head">
    <span class="au-auth-kicker">Password recovery</span>
    <h1>Forgot Password</h1>
    <p>Enter the email address registered to your Aurea account and we will send a six-digit code.</p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="action" value="request-password-reset"><input type="hidden" name="return_to" value="<?= e($self) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reset-email">Email Address</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
      </span>
      <input id="reset-email" name="email" type="email" autocomplete="email" placeholder="Email Address" maxlength="160" required>
    </div>
  </div>
  <button class="au-auth-submit" type="submit">
    <span>Send Reset Code</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <div class="au-auth-divider"><span>OR</span></div>
  <p class="au-auth-switch">
    Remembered your password?
    <a href="<?= e($login_url) ?>">Customer Sign In</a>
    <span class="au-auth-sep" aria-hidden="true"></span>
    <a href="<?= e($staff_login_url) ?>">Staff Sign In</a>
  </p>
</form>
<?php elseif ($reset_step === 2): ?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('forgot-password')) ?>" data-validate novalidate>
  <header class="au-auth-head">
    <span class="au-auth-kicker">Step 2 of 3</span>
    <h1>Enter Your Code</h1>
    <p>We sent a six-digit code to <strong><?= e($reset_email) ?></strong>. It expires in 5 minutes.</p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="return_to" value="<?= e($self) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reset-otp">Six-digit code</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><path d="M12 3 5 6v6c0 4.4 3 7.4 7 9 4-1.6 7-4.6 7-9V6l-7-3Z"/><circle cx="12" cy="11" r="2"/><path d="M12 13v3"/></svg>
      </span>
      <input class="au-otp-input" id="reset-otp" name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="Enter code" required data-otp data-error="Enter the six-digit code from the email.">
    </div>
  </div>
  <button class="au-auth-submit" type="submit" name="action" value="verify-password-reset">
    <span>Verify Code</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <button class="au-auth-resend" type="submit" name="action" value="resend-password-reset" formnovalidate data-resend-cooldown="<?= $resend_wait ?>"<?= $resend_wait > 0 ? ' disabled' : '' ?>>
    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 12a9 9 0 0 1 15.3-6.4L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.3 6.4L3 16"/><path d="M3 21v-5h5"/></svg>
    <span data-resend-label><?= $resend_wait > 0 ? 'Resend in ' . $resend_wait . 's' : 'Resend code' ?></span>
  </button>
  <p class="au-auth-switch">
    Wrong email?
    <a href="<?= e(page_url('forgot-password', ['restart' => '1'])) ?>">Use a different address</a>
  </p>
  <p class="au-auth-legal">Check your spam folder if the code has not arrived. For your security we never confirm whether an address is registered.</p>
</form>
<?php else: ?>
<form class="au-auth-panel" method="post" action="<?= e(page_url('forgot-password')) ?>" data-validate novalidate>
  <header class="au-auth-head">
    <span class="au-auth-kicker">Step 3 of 3</span>
    <h1>Choose a New Password</h1>
    <p>Your code is verified. Set a new password for <strong><?= e($reset_email) ?></strong>.</p>
  </header>
  <?= csrf_field() ?><input type="hidden" name="action" value="reset-password"><input type="hidden" name="return_to" value="<?= e($self) ?>">
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reset-password">New Password</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
      </span>
      <input id="reset-password" name="password" type="password" autocomplete="new-password" placeholder="New Password" required minlength="10" maxlength="200" aria-describedby="reset-strength">
      <button class="au-auth-field__toggle" type="button" data-password-toggle="reset-password" aria-label="Show password" aria-pressed="false">
        <svg class="au-auth-eye-open" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="au-auth-eye-closed" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.2 18.2 0 0 1-2.1 2.9M6.6 6.6C3.6 8.4 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
      </button>
    </div>
    <div class="au-strength" id="reset-strength" data-strength="#reset-password" data-level="0"><span class="au-strength__track"><span class="au-strength__fill" data-strength-fill></span></span><span class="au-strength__label" data-strength-label>Use 10 characters or more</span></div>
  </div>
  <div class="au-auth-field au-field">
    <label class="au-sr-only" for="reset-password-confirm">Confirm Password</label>
    <div class="au-auth-field__control">
      <span class="au-auth-field__icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" focusable="false"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/><path d="m9.5 15.5 2 2 3.5-3.5"/></svg>
      </span>
      <input id="reset-password-confirm" name="password_confirm" type="password" autocomplete="new-password" placeholder="Confirm Password" required minlength="10" maxlength="200" data-match="#reset-password" data-error="The two passwords do not match.">
      <button class="au-auth-field__toggle" type="button" data-password-toggle="reset-password-confirm" aria-label="Show password" aria-pressed="false">
        <svg class="au-auth-eye-open" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
        <svg class="au-auth-eye-closed" viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 3 18 18"/><path d="M10.6 6.2A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.2 18.2 0 0 1-2.1 2.9M6.6 6.6C3.6 8.4 2 12 2 12s3.5 6 10 6a10.9 10.9 0 0 0 4.1-.8"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
      </button>
    </div>
  </div>
  <button class="au-auth-submit" type="submit">
    <span>Update Password</span>
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </button>
  <div class="au-auth-divider"><span>OR</span></div>
  <p class="au-auth-switch">
    Changed your mind?
    <a href="<?= e($login_url) ?>">Back to sign in</a>
  </p>
</form>
<?php endif; ?>
