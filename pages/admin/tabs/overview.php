<div class="au-desk-stack">
  <article class="au-desk-hero" data-reveal>
    <div class="au-desk-hero__copy">
      <span class="au-eyebrow">Overview</span>
      <h3>House health, <em>at a glance.</em></h3>
      <p>Catalogue, orders and client notes share one ledger. Check the pipeline, watch stock, and move today&rsquo;s work forward.</p>
      <div class="au-desk-actions">
        <a class="au-desk-action" href="<?= e(page_url('admin', ['tab' => 'products'])) ?>">Add a piece<span aria-hidden="true">↗</span></a>
        <a class="au-desk-action" href="<?= e(page_url('admin', ['tab' => 'orders'])) ?>">Review orders<span aria-hidden="true">↗</span></a>
        <a class="au-desk-action" href="<?= e(page_url('admin', ['tab' => 'coupons'])) ?>">Plan an offer<span aria-hidden="true">↗</span></a>
        <a class="au-desk-action" href="<?= e(page_url('home')) ?>">Storefront<span aria-hidden="true">↗</span></a>
      </div>
    </div>
    <div class="au-desk-hero__metric">
      <span>Order value</span>
      <strong><?= e(money($stats['revenue'])) ?></strong>
      <small>Avg <?= e(money($average_order)) ?> · <?= $stats['orders'] ?> order<?= $stats['orders'] === 1 ? '' : 's' ?></small>
    </div>
  </article>

  <div class="au-desk-kpis">
    <article class="au-desk-kpi" data-reveal>
      <span>Active pieces</span>
      <strong><?= $stats['products'] ?></strong>
      <small><?= max(0, $stats['catalogue'] - $stats['products']) ?> in draft</small>
      <i class="au-desk-kpi__bar" style="--fill: <?= $stats['catalogue'] > 0 ? round($stats['products'] / $stats['catalogue'] * 100) : 0 ?>%"></i>
    </article>
    <article class="au-desk-kpi" data-reveal>
      <span>Orders</span>
      <strong><?= $stats['orders'] ?></strong>
      <small>All time</small>
      <i class="au-desk-kpi__bar" style="--fill: <?= $stats['orders'] > 0 ? 100 : 0 ?>%"></i>
    </article>
    <article class="au-desk-kpi" data-reveal>
      <span>Clients</span>
      <strong><?= $stats['customers'] ?></strong>
      <small>Registered accounts</small>
      <i class="au-desk-kpi__bar" style="--fill: <?= $stats['customers'] > 0 ? 100 : 0 ?>%"></i>
    </article>
    <article class="au-desk-kpi" data-reveal>
      <span>Units on hand</span>
      <strong><?= $stock_units ?></strong>
      <small><?= count($low_stock) ?> piece<?= count($low_stock) === 1 ? '' : 's' ?> below two</small>
      <i class="au-desk-kpi__bar" style="--fill: <?= $stock_units > 0 ? 100 : 0 ?>%"></i>
    </article>
  </div>

  <div class="au-desk-grid">
    <section class="au-desk-card" data-reveal>
      <header class="au-desk-card__head">
        <div><span class="au-eyebrow">Fulfilment</span><h4>Order pipeline</h4></div>
        <span class="au-desk-chip"><?= $stats['orders'] ?> total</span>
      </header>
      <?php if ($stats['orders']): ?>
        <ul class="au-desk-bars">
          <?php foreach ($status_order as $status): $count = $status_counts[$status]; ?>
            <li>
              <span><?= e(ucfirst($status)) ?></span>
              <div class="au-desk-bar"><i style="width: <?= (int) round($count / $status_max * 100) ?>%"></i></div>
              <b><?= $count ?></b>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <ol class="au-desk-quiet">
          <li><b>01</b><span><strong>Placed</strong>The order lands in the ledger with the client&rsquo;s note attached.</span></li>
          <li><b>02</b><span><strong>Processing</strong>Stock is reserved and the setting is checked at the bench.</span></li>
          <li><b>03</b><span><strong>Delivered</strong>Hallmark and certificate travel with the piece.</span></li>
        </ol>
      <?php endif; ?>
    </section>

    <section class="au-desk-card" data-reveal>
      <header class="au-desk-card__head">
        <div><span class="au-eyebrow">Catalogue</span><h4>Mix by category</h4></div>
        <span class="au-desk-chip"><?= count($category_mix) ?> live</span>
      </header>
      <?php if ($category_mix): ?>
        <ul class="au-desk-bars">
          <?php foreach ($category_mix as $category): ?>
            <li>
              <span><?= e($category['name']) ?></span>
              <div class="au-desk-bar"><i style="width: <?= (int) round((int) $category['product_count'] / $category_max * 100) ?>%"></i></div>
              <b><?= (int) $category['product_count'] ?></b>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="au-desk-empty">No pieces are placed in the vitrine yet.</p>
      <?php endif; ?>
    </section>
  </div>

  <div class="au-desk-grid au-desk-grid--wide">
    <section class="au-desk-card" data-reveal>
      <header class="au-desk-card__head">
        <div><span class="au-eyebrow">Bench</span><h4>Stock watch</h4></div>
        <a class="au-text-link" href="<?= e(page_url('admin', ['tab' => 'products'])) ?>">Ledger ↗</a>
      </header>
      <?php if ($low_stock): ?>
        <ul class="au-desk-stock">
          <?php foreach (array_slice($low_stock, 0, 6) as $piece): ?>
            <li>
              <span class="au-desk-thumb"><?php if (!empty($piece['image'])): ?><img src="<?= e(image_url($piece['image'])) ?>" alt="" loading="lazy"><?php endif; ?></span>
              <span class="au-desk-stock__meta"><strong><?= e($piece['name']) ?></strong><small><?= e($piece['sku']) ?> · <?= e($piece['category']) ?></small></span>
              <span class="au-desk-pill<?= (int) $piece['stock'] === 0 ? ' is-out' : '' ?>"><?= (int) $piece['stock'] ?> left</span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="au-desk-empty">Every piece has at least two units on hand.</p>
      <?php endif; ?>
    </section>

    <section class="au-desk-card" data-reveal>
      <header class="au-desk-card__head">
        <div><span class="au-eyebrow">Last five</span><h4>Recent orders</h4></div>
        <a class="au-text-link" href="<?= e(page_url('admin', ['tab' => 'orders'])) ?>">All orders ↗</a>
      </header>
      <?php if ($recent_orders): ?>
        <div class="au-admin-table-wrap"><table class="au-admin-table au-admin-table--compact"><thead><tr><th>Order</th><th>Client</th><th>Total</th><th>Status</th></tr></thead><tbody>
          <?php foreach ($recent_orders as $order): ?>
            <tr><td><?= e($order['order_number']) ?></td><td><?= e($order['customer_name']) ?></td><td><?= e(money($order['total'])) ?></td><td><span class="au-admin-status is-<?= e($order['status']) ?>"><?= e($order['status']) ?></span></td></tr>
          <?php endforeach; ?>
        </tbody></table></div>
      <?php else: ?>
        <p class="au-desk-empty">No orders yet. The ledger is ready for the first one.</p>
      <?php endif; ?>
    </section>
  </div>

  <?php if ($latest_review): ?>
    <article class="au-desk-note" data-reveal>
      <div>
        <span class="au-eyebrow">Latest client note</span>
        <p>&ldquo;<?= e($latest_review['body']) ?>&rdquo;</p>
        <small><?= e($latest_review['name']) ?> on <?= e($latest_review['product_name']) ?> · <?= (int) $latest_review['rating'] ?>/5</small>
      </div>
      <a class="au-text-link" href="<?= e(page_url('admin', ['tab' => 'reviews'])) ?>">Review all ↗</a>
    </article>
  <?php endif; ?>
</div>
