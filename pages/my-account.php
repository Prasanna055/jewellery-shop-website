<?php
$user = require_login();
$uid = (int) $user['id'];

$recent = db()->prepare('SELECT order_number, total, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 6');
$recent->execute([$uid]);
$recent_orders = $recent->fetchAll();

$count_query = db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
$count_query->execute([$uid]);
$order_count = (int) $count_query->fetchColumn();

$piece_query = db()->prepare('SELECT COALESCE(SUM(oi.quantity), 0) FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.user_id = ? AND o.status != "cancelled"');
$piece_query->execute([$uid]);
$piece_total = (int) $piece_query->fetchColumn();

$spent_query = db()->prepare('SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = ? AND status != "cancelled"');
$spent_query->execute([$uid]);
$total_spent = (float) $spent_query->fetchColumn();

$wishlist_count = count(wishlist_skus());
$member_since = date('M Y', strtotime($user['created_at'] ?? 'now'));
$status_labels = ['placed' => 'Order placed', 'paid' => 'Paid', 'processing' => 'In the atelier', 'shipped' => 'On its way', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'];
$stage_rank = ['placed' => 1, 'paid' => 2, 'processing' => 3, 'shipped' => 4, 'delivered' => 5];

$name_bits = preg_split('/\s+/', trim($user['name'])) ?: [$user['name']];
$initials = strtoupper(substr($name_bits[0], 0, 1) . (count($name_bits) > 1 ? substr(end($name_bits), 0, 1) : ''));
?>
<?php page_banner('account', [
    'title' => 'Hello, <em>' . e(explode(' ', $user['name'])[0]) . '.</em>',
    'body' => 'Your orders, saved pieces and details, held in one quiet ledger.',
    'meta' => $order_count . ' ' . ($order_count === 1 ? 'order' : 'orders') . ' on record',
]); ?>

<section class="au-section au-acct"><div class="au-container au-acct__grid">
  <aside class="au-acct-rail" aria-label="Account">
    <div class="au-acct-rail__card">
      <span class="au-acct-seal" aria-hidden="true"><?= e($initials) ?></span>
      <strong class="au-acct-rail__name"><?= e($user['name']) ?></strong>
      <span class="au-acct-rail__since">Client since <?= e($member_since) ?></span>
    </div>
    <nav class="au-acct-nav" aria-label="Account sections">
      <a class="is-current" href="<?= e(page_url('account')) ?>" aria-current="page"><span>01</span><b>Overview</b></a>
      <a href="<?= e(page_url('tracking')) ?>"><span>02</span><b>My orders</b></a>
      <a href="<?= e(page_url('wishlist')) ?>"><span>03</span><b>Wishlist</b><i><?= $wishlist_count ?></i></a>
      <a href="<?= e(page_url('cart')) ?>"><span>04</span><b>Your bag</b></a>
    </nav>
    <form class="au-acct-signout" method="post" action="<?= e(page_url('account')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit">Sign out</button></form>
  </aside>

  <div class="au-acct-main">
    <section class="au-acct-tally" aria-labelledby="acct-tally-title">
      <span class="au-acct-tally__mark" aria-hidden="true">A</span>
      <div class="au-acct-tally__head">
        <span class="au-eyebrow">The running tally</span>
        <h2 id="acct-tally-title">Held with <em>the house.</em></h2>
      </div>
      <dl class="au-acct-figures">
        <div class="au-acct-figure"><dt>Orders</dt><dd><strong><?= $order_count ?></strong><span><?= $order_count === 1 ? 'One order' : 'All time' ?></span></dd></div>
        <div class="au-acct-figure"><dt>Pieces owned</dt><dd><strong><?= $piece_total ?></strong><span><?= $piece_total === 1 ? 'One piece' : ($piece_total === 0 ? 'Nothing yet' : 'Across every order') ?></span></dd></div>
        <div class="au-acct-figure"><dt>Saved pieces</dt><dd><strong><?= $wishlist_count ?></strong><span><?= $wishlist_count > 0 ? 'In the wishlist' : 'Nothing saved yet' ?></span></dd></div>
        <div class="au-acct-figure"><dt>With the house</dt><dd><strong><?= money($total_spent) ?></strong><span>Member since <?= e($member_since) ?></span></dd></div>
      </dl>
    </section>

    <section class="au-acct-entries" aria-labelledby="acct-orders-title">
      <div class="au-acct-heading">
        <div><span class="au-eyebrow">Recent orders</span><h2 id="acct-orders-title">From the <em>ledger.</em></h2></div>
        <a class="au-text-link" href="<?= e(page_url('tracking')) ?>">All orders ↗</a>
      </div>
      <?php if ($recent_orders): ?>
        <ol class="au-acct-timeline">
          <?php foreach ($recent_orders as $order): $rank = $stage_rank[$order['status']] ?? 0; ?>
            <li>
              <a class="au-acct-entry" href="<?= e(page_url('tracking', ['number' => $order['order_number']])) ?>">
                <span class="au-acct-entry__when"><time datetime="<?= e(date('Y-m-d', strtotime($order['created_at']))) ?>"><?= e(date('d M', strtotime($order['created_at']))) ?></time><small><?= e(date('Y', strtotime($order['created_at']))) ?></small></span>
                <span class="au-acct-entry__ref"><strong><?= e($order['order_number']) ?></strong><span class="au-nx-status au-nx-status--<?= e($order['status']) ?>"><?= e($status_labels[$order['status']] ?? ucfirst($order['status'])) ?></span></span>
                <span class="au-acct-entry__track" aria-hidden="true"><?php for ($tick = 1; $tick <= 5; $tick++): ?><i class="<?= $rank >= $tick ? 'is-done' : '' ?>"></i><?php endfor; ?></span>
                <span class="au-acct-entry__amount"><?= money($order['total']) ?></span>
                <span class="au-acct-entry__go" aria-hidden="true">↗</span>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php else: ?>
        <div class="au-acct-empty">
          <h3>The first entry is yet to be written.</h3>
          <p>Your orders will appear here, dated and kept.</p>
          <a class="au-button" href="<?= e(page_url('shop')) ?>">Browse the boutique</a>
        </div>
      <?php endif; ?>
    </section>

    <section class="au-acct-profile" aria-labelledby="acct-profile-title">
      <div class="au-acct-profile__aside">
        <span class="au-eyebrow">Your details</span>
        <h2 id="acct-profile-title">Keep the record <em>current.</em></h2>
        <p>We use these details only for orders, delivery notes and care reminders.</p>
        <dl class="au-acct-profile__facts">
          <div><dt>Email on file</dt><dd><?= e($user['email']) ?></dd></div>
          <div><dt>Member since</dt><dd><?= e($member_since) ?></dd></div>
        </dl>
      </div>
      <form class="au-form-card" method="post" action="<?= e(page_url('account')) ?>" data-validate novalidate>
        <?= csrf_field() ?><input type="hidden" name="action" value="save-profile">
        <div class="au-field"><label for="ac-name">Name</label><input id="ac-name" name="name" value="<?= e($user['name']) ?>" required minlength="2" maxlength="80" autocomplete="name"></div>
        <div class="au-field"><label for="ac-email">Email address</label><input id="ac-email" value="<?= e($user['email']) ?>" disabled><small>Write to the atelier to change your email.</small></div>
        <div class="au-field"><label for="ac-phone">Phone <span class="au-muted">optional</span></label><input id="ac-phone" name="phone" type="tel" value="<?= e($user['phone']) ?>" maxlength="30" autocomplete="tel"></div>
        <button class="au-button" type="submit">Save details</button>
      </form>
    </section>
  </div>
</div></section>