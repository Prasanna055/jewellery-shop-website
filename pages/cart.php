<?php
$items = cart_items();
$subtotal = array_sum(array_column($items, 'line_total'));
$count = array_sum(array_column($items, 'qty'));
$checkout_url = page_url(current_user() ? 'checkout' : 'login', current_user() ? [] : ['next' => 'checkout']);
?>
<?php page_banner('cart', [
    'meta' => $count . ' ' . ($count === 1 ? 'piece' : 'pieces') . ' · ' . money($subtotal),
]); ?>

<section class="au-section au-tray-section"><div class="au-container">
  <header class="au-tray-head">
    <div>
      <span class="au-eyebrow">The atelier tray</span>
      <h2>Your selection, <em>laid out.</em></h2>
      <p>Each piece is checked by hand, wrapped in the atelier box and sent insured. Nothing leaves the bench in a hurry.</p>
    </div>
    <div class="au-tray-head__count">
      <b><?= str_pad((string) $count, 2, '0', STR_PAD_LEFT) ?></b>
      <span><?= $count === 1 ? 'piece in the tray' : 'pieces in the tray' ?></span>
    </div>
  </header>

  <?php if ($items): ?>
    <div class="au-tray">
      <div class="au-tray__main">
        <ul class="au-tray-assurances">
          <li><span aria-hidden="true">◈</span>Hand-checked before packing</li>
          <li><span aria-hidden="true">◇</span>Insured delivery, complimentary</li>
          <li><span aria-hidden="true">○</span>Fifteen days to return</li>
        </ul>

        <form class="au-tray-list" method="post" action="<?= e(page_url('cart')) ?>">
          <?= csrf_field() ?><input type="hidden" name="action" value="update-cart">
          <?php foreach ($items as $index => $item): ?>
            <article class="au-tray-item" style="--i: <?= (int) $index ?>" data-tray-item data-price="<?= e((string) $item['price']) ?>">
              <span class="au-tray-item__index" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <a class="au-tray-item__media" href="<?= e(page_url('product', ['sku' => $item['sku']])) ?>">
                <img src="<?= e(image_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" width="180" height="220">
                <span class="au-tray-item__tag">In the tray</span>
              </a>
              <div class="au-tray-item__copy">
                <span class="au-eyebrow"><?= e($item['category']) ?><?= !empty($item['collection_name']) ? ' · ' . e($item['collection_name']) : '' ?></span>
                <a class="au-product-name" href="<?= e(page_url('product', ['sku' => $item['sku']])) ?>"><?= e($item['name']) ?></a>
                <p><?= e($item['meta']) ?></p>
                <span class="au-tray-item__stock"><?= (int) $item['stock'] > 2 ? 'In the vitrine' : ((int) $item['stock'] === 1 ? 'The last one' : 'Only ' . (int) $item['stock'] . ' left') ?> · <?= money($item['price']) ?> each</span>
              </div>
              <div class="au-tray-item__qty">
                <span>Quantity</span>
                <div class="au-stepper" data-stepper>
                  <button type="button" data-step="-1" aria-label="Decrease quantity of <?= e($item['name']) ?>">−</button>
                  <input type="number" name="qty[<?= e($item['sku']) ?>]" value="<?= (int) $item['qty'] ?>" min="0" max="<?= max(1, (int) $item['stock']) ?>" inputmode="numeric" aria-label="Quantity of <?= e($item['name']) ?>">
                  <button type="button" data-step="1" aria-label="Increase quantity of <?= e($item['name']) ?>">+</button>
                </div>
              </div>
              <div class="au-tray-item__line"><span>Line total</span><strong data-line-total><?= money($item['line_total']) ?></strong></div>
              <button class="au-tray-item__remove" type="submit" form="remove-<?= e($item['sku']) ?>" aria-label="Remove <?= e($item['name']) ?>">Remove</button>
            </article>
          <?php endforeach; ?>
          <div class="au-tray-actions">
            <button class="au-button au-button--outline" type="submit" data-cart-update>Update tray ↗</button>
            <a class="au-text-link" href="<?= e(page_url('shop')) ?>">Keep browsing</a>
          </div>
        </form>
        <?php foreach ($items as $item): ?><form id="remove-<?= e($item['sku']) ?>" method="post" action="<?= e(page_url('cart')) ?>" hidden><?= csrf_field() ?><input type="hidden" name="action" value="remove-cart"><input type="hidden" name="sku" value="<?= e($item['sku']) ?>"></form><?php endforeach; ?>
      </div>

      <aside class="au-tray-summary" aria-label="Order summary">
        <span class="au-tray-summary__stamp">Aurea · atelier ledger</span>
        <h2>A quiet <em>account.</em></h2>
        <div class="au-tray-summary__rows">
          <div><span>Pieces</span><strong><?= $count ?></strong></div>
          <div><span>Subtotal</span><strong data-cart-subtotal><?= money($subtotal) ?></strong></div>
          <div><span>Insured delivery</span><strong>Complimentary</strong></div>
          <div><span>Offers</span><strong>At checkout</strong></div>
        </div>
        <div class="au-tray-summary__total"><span>Total</span><strong data-cart-total><?= money($subtotal) ?></strong><small>Taxes included</small></div>
        <a class="au-button au-button--light au-button--full" href="<?= e($checkout_url) ?>">Continue to checkout ↗</a>
        <a class="au-tray-summary__link" href="<?= e(page_url('wishlist')) ?>">See the wishlist</a>
        <p class="au-tray-summary__note">Payment on UPI, cards, net banking, EMI or cash on delivery — chosen at checkout.</p>
        <div class="au-tray-summary__pays"><span>UPI</span><span>Cards</span><span>Net banking</span><span>EMI</span><span>COD</span></div>
        <div class="au-tray-summary__seal" aria-hidden="true"><span>A</span><small>hallmarked · numbered</small></div>
      </aside>
    </div>
  <?php else: ?>
    <div class="au-tray-empty">
      <span class="au-tray-empty__seal" aria-hidden="true">A</span>
      <div>
        <span class="au-eyebrow">Nothing in the atelier box</span>
        <h2>The tray is <em>waiting.</em></h2>
        <p>Choose a piece and it will be laid out here, with its price noted and its stock held.</p>
        <div class="au-tray-empty__actions"><a class="au-button" href="<?= e(page_url('shop')) ?>">Explore the boutique</a><a class="au-button au-button--outline" href="<?= e(page_url('wishlist')) ?>">Open the wishlist</a></div>
      </div>
    </div>
  <?php endif; ?>
</div></section>
