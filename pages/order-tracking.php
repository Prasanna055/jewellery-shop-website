<?php
$user = current_user();
$lookup = null;
$lookup_error = '';
$number = trim((string) ($_GET['number'] ?? ''));
$email = trim((string) ($_GET['email'] ?? ''));

if ($email !== '') {
    $lookup = find_order_for_tracking($number, $email);
    if (!$lookup) {
        $lookup_error = 'No order matches that number and email address.';
    }
}

$orders = [];
if ($user) {
    if ($number !== '' && $lookup === null) {
        $query = db()->prepare('SELECT * FROM orders WHERE user_id = ? AND order_number = ?');
        $query->execute([(int) $user['id'], strtoupper($number)]);
    } else {
        $query = db()->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
        $query->execute([(int) $user['id']]);
    }
    $orders = $query->fetchAll();
}
if (!$user && $lookup) {
    $orders = [$lookup];
}

function render_track_card(array $order, ?array $viewer): void
{
    $stages = ['Order placed', 'In the atelier', 'On its way', 'Delivered'];
    $lines = order_items_for((int) $order['id']);
    $progress = order_progress_index((string) $order['status']);
    $cancelled = $order['status'] === 'cancelled';
    $courier = order_courier_details($order);
    $events = order_tracking_events($order);
    $owner = $viewer && (int) $viewer['id'] === (int) $order['user_id'];
    ?>
    <article class="au-track-card">
      <div class="au-track-card__head">
        <div><span class="au-nx-mono"><?= e($order['order_number']) ?></span><h3><?= e(date('d F Y', strtotime((string) $order['created_at']))) ?></h3></div>
        <span class="au-nx-status au-nx-status--<?= e($order['status']) ?>"><?= e(ucfirst((string) $order['status'])) ?></span>
      </div>
      <ol class="au-track-steps<?= $cancelled ? ' is-cancelled' : '' ?>">
        <?php foreach ($stages as $index => $stage): ?>
          <li class="<?= $index <= $progress ? 'is-done' : '' ?><?= $index === $progress ? ' is-current' : '' ?>"><span class="au-track-steps__dot"><?= $index <= $progress ? '✓' : $index + 1 ?></span><span><?= e($stage) ?></span></li>
        <?php endforeach; ?>
      </ol>

      <div class="au-track-meta">
        <div><span>Courier</span><strong><?= e($courier['partner']) ?></strong><small class="au-nx-mono"><?= e($courier['waybill']) ?></small></div>
        <div><span>Payment</span><strong><?= e(payment_method_label((string) $order['payment_method'])) ?></strong><small><?= e(payment_status_label((string) $order['payment_status'])) ?></small></div>
        <div><span>Expected</span><strong><?= e($courier['eta']) ?></strong><small><?= $cancelled ? 'Order cancelled' : e($courier['service']) ?></small></div>
      </div>

      <ol class="au-ship-events">
        <?php foreach ($events as $event): ?>
          <li class="is-<?= e($event['state']) ?>"><span class="au-ship-events__dot" aria-hidden="true"><?= $event['state'] === 'pending' ? '' : '✓' ?></span><div><strong><?= e($event['title']) ?></strong><p><?= e($event['copy']) ?></p></div><time><?= e($event['date']) ?></time></li>
        <?php endforeach; ?>
      </ol>

      <div class="au-track-lines">
        <?php foreach ($lines as $line): ?>
          <div class="au-track-line"><img src="<?= e(image_url($line['image'])) ?>" alt="" width="64" height="74"><span><strong><?= e($line['product_name']) ?></strong><small>Qty <?= (int) $line['quantity'] ?> · <?= money($line['price']) ?></small></span></div>
        <?php endforeach; ?>
      </div>
      <div class="au-track-total"><span>Total · <?= e(payment_method_label((string) $order['payment_method'])) ?></span><strong><?= money($order['total']) ?></strong></div>
      <p class="au-track-address">Delivering to <?= e($order['ship_name']) ?>, <?= e($order['ship_line']) ?>, <?= e($order['ship_city']) ?> <?= e($order['ship_pincode']) ?>.</p>
      <div class="au-track-actions">
        <?php if ($owner): ?><a class="au-button au-button--outline" href="<?= e(page_url('order', ['number' => $order['order_number']])) ?>">View the receipt ↗</a><?php endif; ?>
        <a class="au-button" href="<?= e(page_url('returns', ['number' => $order['order_number'], 'email' => $order['email']])) ?>">Request a return</a>
        <?php if (!$owner): ?><a class="au-text-link" href="<?= e(page_url('login', ['next' => 'tracking'])) ?>">Sign in to keep this record ↗</a><?php endif; ?>
      </div>
    </article>
    <?php
}
?>
<?php page_banner('tracking', [
    'meta' => $user ? 'Signed in as ' . $user['email'] : 'Guest tracking · no sign-in needed',
    'links' => $user ? [['Back to account', page_url('account'), true]] : [['Sign in', page_url('login')]],
]); ?>

<section class="au-section au-track-section"><div class="au-container au-track-layout">
  <form class="au-form-card au-track-form" method="get" action="index.php" data-validate novalidate>
    <input type="hidden" name="page" value="tracking">
    <span class="au-eyebrow">Order lookup</span>
    <h2>Find the <em>parcel.</em></h2>
    <p>Every order travels with its numbered atelier record. Use the same email address you entered at checkout.</p>
    <div class="au-field"><label for="track-number">Order number</label><input id="track-number" name="number" value="<?= e($number) ?>" placeholder="AU-261114-A1B2C3" required maxlength="40"></div>
    <div class="au-field"><label for="track-email">Email address</label><input id="track-email" name="email" type="email" value="<?= e($email !== '' ? $email : ($user['email'] ?? '')) ?>" required autocomplete="email"></div>
    <button class="au-button au-button--full" type="submit">Track order ↗</button>
    <?php if ($lookup_error): ?><p class="au-track-error" role="alert"><?= e($lookup_error) ?></p><?php endif; ?>
    <?php if (!$user): ?><p class="au-form-switch">Signed in clients see every order automatically. <a href="<?= e(page_url('login', ['next' => 'tracking'])) ?>">Sign in</a></p><?php endif; ?>
    <p class="au-track-form__alt">Parcel arrived and changed your mind? <a class="au-text-link" href="<?= e(page_url('returns')) ?>">Open the return centre ↗</a></p>
  </form>

  <div class="au-track-results">
    <?php if ($orders): ?>
      <div class="au-track-head"><span class="au-eyebrow"><?= $user ? 'Your orders' : 'Order found' ?></span><span class="au-muted"><?= count($orders) ?> <?= count($orders) === 1 ? 'order' : 'orders' ?></span></div>
      <?php foreach ($orders as $order): render_track_card($order, $user); endforeach; ?>
    <?php elseif ($user): ?>
      <div class="au-empty-state au-empty-state--compact"><span class="au-eyebrow">The ledger is quiet</span><h2>No orders yet.</h2><p>Orders appear here the moment checkout is complete.</p><a class="au-button" href="<?= e(page_url('shop')) ?>">Explore jewellery</a></div>
    <?php else: ?>
      <div class="au-track-placeholder">
        <span class="au-eyebrow">While you wait</span>
        <h2>What the stages <em>mean.</em></h2>
        <ol class="au-track-legend">
          <li><span>01</span><div><strong>Order placed</strong><p>The order is recorded and the address confirmed by email.</p></div></li>
          <li><span>02</span><div><strong>In the atelier</strong><p>Stone, setting and stock are checked before packing.</p></div></li>
          <li><span>03</span><div><strong>On its way</strong><p>Sealed, insured and handed to the courier with a waybill number.</p></div></li>
          <li><span>04</span><div><strong>Delivered</strong><p>Signed for at the door, with the atelier record inside.</p></div></li>
        </ol>
        <div class="au-track-placeholder__foot"><p>Every parcel carries an insured waybill and a fifteen-day return window.</p><a class="au-text-link" href="<?= e(page_url('returns')) ?>">How returns work ↗</a></div>
      </div>
    <?php endif; ?>
  </div>
</div></section>
