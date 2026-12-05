<?php
$user = current_user();
ensure_return_requests_table(db());

$number = strtoupper(trim((string) ($_GET['number'] ?? '')));
$email = trim((string) ($_GET['email'] ?? ($user['email'] ?? '')));
$lookup = null;
$lookup_error = '';
if ($number !== '') {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $lookup_error = 'Enter the email address used on the order.';
    } else {
        $lookup = find_order_for_tracking($number, $email);
        if (!$lookup) {
            $lookup_error = 'No order matches that number and email address.';
        } elseif ($lookup['status'] === 'cancelled') {
            $lookup = null;
            $lookup_error = 'Cancelled orders are not eligible for a return.';
        }
    }
}
$lines = $lookup ? order_items_for((int) $lookup['id']) : [];
$courier = $lookup ? order_courier_details($lookup) : null;

$ref = trim((string) ($_GET['ref'] ?? ''));
$view_return = null;
if ($ref !== '') {
    $candidate = find_return_request(db(), $ref);
    if ($candidate) {
        $session_refs = $_SESSION['_returns'] ?? [];
        $session_match = isset($session_refs[$candidate['return_number']])
            && strtolower((string) $session_refs[$candidate['return_number']]) === strtolower((string) $candidate['email']);
        $owner_match = $user && (int) $candidate['user_id'] === (int) $user['id'];
        if ($session_match || $owner_match) {
            $view_return = $candidate;
        }
    }
}
$my_returns = $user ? returns_for_user(db(), (int) $user['id']) : [];

$return_stages = ['Requested', 'Approved', 'Pickup arranged', 'Received', 'Refunded'];
$return_progress = $view_return ? match ($view_return['status']) {
    'approved' => 1,
    'pickup' => 2,
    'received' => 3,
    'refunded' => 4,
    default => 0,
} : -1;
$reasons = return_reasons();
$resolutions = return_resolutions();
?>
<?php page_banner('returns', [
    'meta' => 'Fifteen-day window · insured pickup · replies within one working day',
]); ?>

<section class="au-section au-ret-section"><div class="au-container au-ret-layout">
  <aside class="au-ret-rail">
    <form class="au-ret-lookup" method="get" action="index.php" data-validate novalidate>
      <input type="hidden" name="page" value="returns">
      <span class="au-eyebrow">Return lookup</span>
      <h2>Open the <em>record.</em></h2>
      <p>Enter the order number and the email used at checkout. The return form appears for every piece on that order.</p>
      <div class="au-field"><label for="ret-number">Order number</label><input id="ret-number" name="number" value="<?= e($number) ?>" placeholder="AU-261114-A1B2C3" maxlength="40" required></div>
      <div class="au-field"><label for="ret-email">Email address</label><input id="ret-email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required></div>
      <button class="au-button au-button--full" type="submit">Find the order ↗</button>
      <?php if ($lookup_error !== ''): ?><p class="au-ret-error" role="alert"><?= e($lookup_error) ?></p><?php endif; ?>
    </form>

    <div class="au-ret-policy">
      <span class="au-eyebrow">The short policy</span>
      <dl>
        <div><dt>Window</dt><dd>15 days from delivery</dd></div>
        <div><dt>Condition</dt><dd>Unworn, with tags and box</dd></div>
        <div><dt>Pickup</dt><dd>Insured, arranged by us</dd></div>
        <div><dt>Refund</dt><dd>3–5 working days after check</dd></div>
      </dl>
      <p>Engraved or resized pieces are made to your instruction and cannot be returned.</p>
    </div>
  </aside>

  <div class="au-ret-results">
    <?php if ($ref !== '' && !$view_return): ?>
      <article class="au-ret-empty">
        <span class="au-eyebrow">Return record</span>
        <h2>Sign in to open <em>this return.</em></h2>
        <p>The record <strong class="au-nx-mono"><?= e($ref) ?></strong> is held against the account that placed the order. Sign in, or look up the order number and email in the panel.</p>
        <a class="au-button" href="<?= e(page_url('login', ['next' => 'returns'])) ?>">Sign in ↗</a>
      </article>
    <?php endif; ?>

    <?php if ($view_return): ?>
      <article class="au-ret-success">
        <span class="au-ret-success__seal" aria-hidden="true">↩</span>
        <div class="au-ret-success__copy">
          <span class="au-eyebrow">Return requested</span>
          <h2><?= e($view_return['product_name']) ?> <em>is on its way back.</em></h2>
          <p>Keep return <strong class="au-nx-mono"><?= e($view_return['return_number']) ?></strong> to hand. The atelier replies within one working day with a pickup window.</p>
        </div>
        <span class="au-nx-status"><?= e(return_status_label((string) $view_return['status'])) ?></span>
        <dl class="au-ret-success__facts">
          <div><dt>Piece</dt><dd><?= e($view_return['product_name']) ?> · Qty <?= (int) $view_return['quantity'] ?></dd></div>
          <div><dt>Reason</dt><dd><?= e($reasons[$view_return['reason']] ?? ucfirst((string) $view_return['reason'])) ?></dd></div>
          <div><dt>Resolution</dt><dd><?= e($resolutions[$view_return['resolution']] ?? ucfirst((string) $view_return['resolution'])) ?></dd></div>
          <div><dt>Pickup</dt><dd>Expected <?= e(date('d F', strtotime('+2 days'))) ?>, between 10:00 and 18:00</dd></div>
        </dl>
        <ol class="au-ret-timeline">
          <?php foreach ($return_stages as $index => $stage): ?>
            <li class="<?= $index <= $return_progress ? 'is-done' : '' ?><?= $index === $return_progress ? ' is-current' : '' ?>"><span><?= $index <= $return_progress ? '✓' : $index + 1 ?></span><b><?= e($stage) ?></b></li>
          <?php endforeach; ?>
        </ol>
        <p class="au-ret-demo">Demonstration record — no courier is actually booked from this page.</p>
      </article>
    <?php endif; ?>

    <?php if ($lookup): ?>
      <article class="au-ret-order">
        <header class="au-ret-order__head">
          <div><span class="au-eyebrow">Order found</span><h2><?= e($lookup['order_number']) ?> · <em>choose a piece.</em></h2></div>
          <span class="au-nx-status au-nx-status--<?= e($lookup['status']) ?>"><?= e(ucfirst((string) $lookup['status'])) ?></span>
        </header>
        <p class="au-muted">Placed <?= e(date('d F Y', strtotime((string) $lookup['created_at']))) ?>. The return window closes <?= e($courier['return_by']) ?>. Deliveries are collected by an insured courier.</p>

        <?php foreach ($lines as $line): $open = has_open_return(db(), (int) $lookup['id'], (string) $line['product_sku']); ?>
          <article class="au-ret-item">
            <header class="au-ret-item__head">
              <img src="<?= e(image_url($line['image'])) ?>" alt="<?= e($line['product_name']) ?>" width="72" height="90">
              <div><strong><?= e($line['product_name']) ?></strong><small><?= e($line['product_sku']) ?> · Qty <?= (int) $line['quantity'] ?> · <?= money($line['price']) ?></small></div>
              <span class="au-ret-tag"><?= $open ? 'Return open' : 'Eligible' ?></span>
            </header>
            <?php if ($open): ?>
              <p class="au-ret-item__closed">A return for this piece is already in the ledger. Track it from your return history.</p>
            <?php else: ?>
              <form class="au-ret-form" method="post" action="<?= e(page_url('returns')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="request-return">
                <input type="hidden" name="return_to" value="<?= e(page_url('returns', ['number' => $lookup['order_number'], 'email' => $lookup['email']])) ?>">
                <input type="hidden" name="order_number" value="<?= e($lookup['order_number']) ?>">
                <input type="hidden" name="email" value="<?= e($lookup['email']) ?>">
                <input type="hidden" name="sku" value="<?= e($line['product_sku']) ?>">
                <div class="au-ret-fields">
                  <div class="au-field"><label for="ret-qty-<?= e($line['product_sku']) ?>">Quantity</label><input id="ret-qty-<?= e($line['product_sku']) ?>" name="quantity" type="number" value="1" min="1" max="<?= (int) $line['quantity'] ?>" required></div>
                  <div class="au-field"><label for="ret-reason-<?= e($line['product_sku']) ?>">Reason</label><select id="ret-reason-<?= e($line['product_sku']) ?>" name="reason" required><?php foreach ($reasons as $key => $label): ?><option value="<?= e($key) ?>"><?= e($label) ?></option><?php endforeach; ?></select></div>
                  <div class="au-field"><label for="ret-resolution-<?= e($line['product_sku']) ?>">Resolution</label><select id="ret-resolution-<?= e($line['product_sku']) ?>" name="resolution" required><?php foreach ($resolutions as $key => $label): ?><option value="<?= e($key) ?>"><?= e($label) ?></option><?php endforeach; ?></select></div>
                  <div class="au-field au-ret-fields__note"><label for="ret-note-<?= e($line['product_sku']) ?>">Anything we should know? <span class="au-muted">optional</span></label><textarea id="ret-note-<?= e($line['product_sku']) ?>" name="note" rows="3" maxlength="500"></textarea></div>
                </div>
                <label class="au-ret-check"><input type="checkbox" name="condition" value="yes" required> The piece is unworn, with its tags, certificate and original box.</label>
                <button class="au-button" type="submit">Request this return ↗</button>
              </form>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </article>
    <?php elseif (!$view_return && $ref === ''): ?>
      <article class="au-ret-empty">
        <span class="au-eyebrow">How a return travels</span>
        <h2>Four steps, <em>both ways insured.</em></h2>
        <ol class="au-ret-how">
          <li><span>01</span><div><strong>Open the record</strong><p>Order number and email confirm the purchase.</p></div></li>
          <li><span>02</span><div><strong>Choose the piece</strong><p>Pick a reason and whether you prefer a refund, exchange or credit.</p></div></li>
          <li><span>03</span><div><strong>Pickup arranged</strong><p>The courier arrives in a sealed insured pouch within two working days.</p></div></li>
          <li><span>04</span><div><strong>Checked and settled</strong><p>The atelier verifies the piece, then refunds or exchanges within five working days.</p></div></li>
        </ol>
        <div class="au-ret-empty__note"><strong>Nothing to return just yet?</strong><p>Orders appear here once the parcel is recorded. Sign in to see your own returns, or track a delivery first.</p><a class="au-text-link" href="<?= e(page_url('tracking')) ?>">Track an order ↗</a></div>
      </article>
    <?php endif; ?>
  </div>
</div></section>

<?php if ($my_returns): ?>
<section class="au-ret-history"><div class="au-container">
  <div class="au-ret-history__head"><div><span class="au-eyebrow">The return ledger</span><h2>Requests <em>on record.</em></h2></div><span class="au-muted"><?= count($my_returns) ?> <?= count($my_returns) === 1 ? 'request' : 'requests' ?></span></div>
  <div class="au-ret-list">
    <?php foreach ($my_returns as $entry): ?>
      <a class="au-ret-list__row" href="<?= e(page_url('returns', ['ref' => $entry['return_number']])) ?>">
        <span class="au-nx-mono"><?= e($entry['return_number']) ?></span>
        <span class="au-ret-list__piece"><strong><?= e($entry['product_name']) ?></strong><small><?= e(date('d M Y', strtotime((string) $entry['created_at']))) ?> · <?= e($resolutions[$entry['resolution']] ?? ucfirst((string) $entry['resolution'])) ?></small></span>
        <span class="au-nx-status"><?= e(return_status_label((string) $entry['status'])) ?></span>
        <span class="au-ret-list__go" aria-hidden="true">↗</span>
      </a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<section class="au-section au-ret-guide"><div class="au-container">
  <div class="au-ret-guide__head"><span class="au-eyebrow">Before you send it back</span><h2>What qualifies, <em>plainly.</em></h2></div>
  <div class="au-ret-guide__grid">
    <article><span>01</span><h3>Unworn and complete</h3><p>The piece must be unworn, with its hallmark tag, certificate and the travel box it arrived in.</p></article>
    <article><span>02</span><h3>Fifteen days</h3><p>The window opens on delivery. A written request before the fifteenth day is enough; the pickup can follow.</p></article>
    <article><span>03</span><h3>Made-to-order pieces</h3><p>Engraved, resized or bespoke pieces are cut to your instruction and are not returnable. The atelier will say so before making.</p></article>
  </div>
  <p class="au-ret-guide__note">Questions about a piece on its way back? Write to <strong>care@aurea.example</strong> with the return number, or call the atelier on <strong>+91 80 4123 8890</strong>.</p>
</div></section>
