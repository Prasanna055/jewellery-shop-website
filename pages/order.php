<?php
$user = require_login();
$number = strtoupper(trim((string) ($_GET['number'] ?? '')));
if ($number === '') {
    flash('error', 'Choose an order to view its record.');
    redirect(page_url('tracking'));
}
$statement = db()->prepare('SELECT * FROM orders WHERE order_number = ? AND user_id = ? LIMIT 1');
$statement->execute([$number, (int) $user['id']]);
$order = $statement->fetch();
if (!$order) {
    flash('error', 'No order on this account matches that number.');
    redirect(page_url('tracking'));
}

$lines = order_items_for((int) $order['id']);
$courier = order_courier_details($order);
$events = order_tracking_events($order);
$progress = order_progress_index((string) $order['status']);
$item_count = array_sum(array_map(static fn($line) => (int) $line['quantity'], $lines));
$status_labels = ['placed' => 'Order placed', 'paid' => 'Paid', 'processing' => 'In the atelier', 'shipped' => 'On its way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
$method = payment_method_label((string) $order['payment_method']);
$is_cod = $order['payment_method'] === 'cod';
$placed = date('d F Y', strtotime((string) $order['created_at']));
?>
<?php page_banner('order', [
    'meta' => $number . ' · ' . $placed,
    'links' => [['Track this order', page_url('tracking', ['number' => $number]), true]],
]); ?>

<section class="au-section au-receipt-section"><div class="au-container">
  <div class="au-receipt-hero">
    <span class="au-receipt-hero__seal" aria-hidden="true">✓</span>
    <div class="au-receipt-hero__copy">
      <span class="au-eyebrow">Order recorded in the ledger</span>
      <h2>A considered order, <em>numbered.</em></h2>
      <p>Thank you, <?= e(explode(' ', (string) $order['customer_name'])[0]) ?>. The atelier now checks the stone, setting and stock before the parcel is wrapped.</p>
    </div>
    <dl class="au-receipt-hero__facts">
      <div><dt>Order</dt><dd class="au-nx-mono"><?= e($order['order_number']) ?></dd></div>
      <div><dt>Placed</dt><dd><?= e($placed) ?></dd></div>
      <div><dt>Status</dt><dd><span class="au-nx-status au-nx-status--<?= e($order['status']) ?>"><?= e($status_labels[$order['status']] ?? ucfirst($order['status'])) ?></span></dd></div>
    </dl>
  </div>

  <div class="au-receipt">
    <div class="au-receipt__main">
      <article class="au-receipt-card">
        <header class="au-receipt-card__head">
          <div><span class="au-eyebrow">The receipt</span><h3><?= $item_count ?> <?= $item_count === 1 ? 'piece' : 'pieces' ?>, set aside</h3></div>
          <span class="au-nx-mono"><?= e($order['order_number']) ?></span>
        </header>
        <div class="au-receipt-lines">
          <?php foreach ($lines as $line): ?>
            <div class="au-receipt-line">
              <img src="<?= e(image_url($line['image'])) ?>" alt="<?= e($line['product_name']) ?>" width="72" height="90">
              <div><strong><?= e($line['product_name']) ?></strong><small><?= e($line['product_sku']) ?> · Qty <?= (int) $line['quantity'] ?></small></div>
              <span><?= money((float) $line['price'] * (int) $line['quantity']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="au-receipt-totals">
          <div><span>Subtotal</span><strong><?= money($order['subtotal']) ?></strong></div>
          <?php if ((float) $order['discount'] > 0): ?><div><span>Offer<?= $order['coupon_code'] !== '' ? ' · ' . e($order['coupon_code']) : '' ?></span><strong>− <?= money($order['discount']) ?></strong></div><?php endif; ?>
          <div><span>Insured delivery</span><strong>Complimentary</strong></div>
          <div class="au-receipt-totals__grand"><span>Total <?= $is_cod ? 'due on delivery' : 'paid' ?></span><strong><?= money($order['total']) ?></strong></div>
        </div>
        <p class="au-receipt-note">This record is a demonstration; payment details are illustrative and no amount is captured.</p>
      </article>

      <article class="au-receipt-next">
        <header><span class="au-eyebrow">What happens next</span><h3>From the ledger <em>to your door.</em></h3></header>
        <ol>
          <?php foreach ($events as $event): ?>
            <li class="is-<?= e($event['state']) ?>"><span class="au-ship-events__dot" aria-hidden="true"><?= $event['state'] === 'pending' ? '' : '✓' ?></span><div><strong><?= e($event['title']) ?></strong><p><?= e($event['copy']) ?></p><small><?= e($event['date']) ?></small></div></li>
          <?php endforeach; ?>
        </ol>
      </article>
    </div>

    <aside class="au-receipt__aside">
      <div class="au-receipt-fact">
        <span class="au-eyebrow">Delivering to</span>
        <p><strong><?= e($order['ship_name']) ?></strong><br><?= e($order['ship_line']) ?><br><?= e($order['ship_city']) ?>, <?= e($order['ship_state']) ?> <?= e($order['ship_pincode']) ?></p>
        <small><?= e($order['ship_phone']) ?></small>
      </div>
      <div class="au-receipt-fact">
        <span class="au-eyebrow">Payment</span>
        <p><strong><?= e($method) ?></strong> · <span class="au-nx-status"><?= e(payment_status_label((string) $order['payment_status'])) ?></span></p>
        <small><?= $is_cod ? 'Collected by the courier against signature.' : 'Recorded as settled in this demo checkout.' ?></small>
      </div>
      <div class="au-receipt-fact">
        <span class="au-eyebrow">Parcel record</span>
        <?php if ($progress >= 2 && $order['status'] !== 'cancelled'): ?>
          <p><strong><?= e($courier['partner']) ?></strong><br><span class="au-nx-mono"><?= e($courier['waybill']) ?></span></p>
          <small><?= e($courier['service']) ?> · expected <?= e($courier['eta']) ?></small>
        <?php else: ?>
          <p><strong>Awaiting the courier</strong><br>The waybill is issued when the parcel is packed.</p>
          <small>Expected <?= e($courier['eta']) ?></small>
        <?php endif; ?>
      </div>
      <div class="au-receipt-fact au-receipt-fact--paper">
        <span class="au-eyebrow">Care after the box</span>
        <p>Fifteen days to return, with insured pickup arranged by the atelier.</p>
        <small>Return window closes <?= e($courier['return_by']) ?>.</small>
      </div>
      <div class="au-receipt-actions">
        <a class="au-button au-button--full" href="<?= e(page_url('returns', ['number' => $order['order_number'], 'email' => $order['email']])) ?>">Request a return ↗</a>
        <a class="au-button au-button--outline au-button--full" href="<?= e(page_url('tracking', ['number' => $order['order_number']])) ?>">Track the parcel</a>
        <a class="au-text-link" href="<?= e(page_url('shop')) ?>">Continue browsing ↗</a>
      </div>
    </aside>
  </div>
</div></section>
