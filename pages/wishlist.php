<?php
$saved_skus = wishlist_skus();
$saved_items = [];
if ($saved_skus) {
    $marks = implode(',', array_fill(0, count($saved_skus), '?'));
    $statement = db()->prepare("SELECT * FROM products WHERE sku IN ($marks) AND status = 'active'");
    $statement->execute($saved_skus);
    $saved_items = $statement->fetchAll();
}
$saved_total = array_sum(array_column($saved_items, 'price'));
$in_stock = count(array_filter($saved_items, static fn($item) => (int) $item['stock'] > 0));
$user = current_user();
?>
<?php page_banner('wishlist', [
    'meta' => count($saved_items) . ' ' . (count($saved_items) === 1 ? 'piece saved' : 'pieces saved') . ($saved_total > 0 ? ' · ' . money($saved_total) . ' noted' : ''),
]); ?>

<section class="au-section au-wl-section"><div class="au-container">
  <header class="au-wl-head">
    <div>
      <span class="au-eyebrow">The wishlist board</span>
      <h2>Pieces kept <em>for a second look.</em></h2>
      <p>Nothing here is reserved. A piece stays in the vitrine until it is taken home — the note simply keeps it close.</p>
    </div>
    <div class="au-wl-head__meter">
      <span>Saved</span>
      <b><?= str_pad((string) count($saved_items), 2, '0', STR_PAD_LEFT) ?></b>
      <small><?= $saved_total > 0 ? money($saved_total) . ' noted' : 'An empty board' ?></small>
    </div>
  </header>

  <?php if ($saved_items): ?>
    <div class="au-wl-layout">
      <aside class="au-wl-rail">
        <div class="au-wl-rail__plate">
          <span class="au-wl-rail__label">Your ledger</span>
          <dl class="au-wl-rail__facts">
            <div><dt>Pieces kept</dt><dd><?= count($saved_items) ?></dd></div>
            <div><dt>Value noted</dt><dd><?= money($saved_total) ?></dd></div>
            <div><dt>Available now</dt><dd><?= $in_stock ?> of <?= count($saved_items) ?></dd></div>
          </dl>
          <form method="post" action="<?= e(page_url('wishlist')) ?>">
            <?= csrf_field() ?><input type="hidden" name="action" value="wishlist-to-cart">
            <button class="au-button au-button--full" type="submit">Move all to the bag ↗</button>
          </form>
          <a class="au-wl-rail__link" href="<?= e(page_url('cart')) ?>">Open the bag</a>
          <a class="au-wl-rail__link" href="<?= e(page_url('shop')) ?>">Keep browsing</a>
        </div>
        <p class="au-wl-rail__note"><?= $user ? 'Signed in as ' . e($user['email']) . '. The board follows you across devices.' : 'Saved for this visit. Sign in to keep the board across devices.' ?></p>
      </aside>

      <div class="au-wl-board" data-wl-board>
        <div class="au-wl-toolbar">
          <span><strong><?= count($saved_items) ?></strong> <?= count($saved_items) === 1 ? 'piece' : 'pieces' ?> on the board</span>
          <label class="au-wl-sort">Arrange
            <select data-wl-sort>
              <option value="index">As kept</option>
              <option value="price-asc">Price · low to high</option>
              <option value="price-desc">Price · high to low</option>
              <option value="name">Name · A–Z</option>
            </select>
          </label>
        </div>

        <div class="au-wl-cards">
          <?php foreach ($saved_items as $index => $product): ?>
            <article class="au-wl-card" style="--i: <?= (int) $index ?>" data-wl-card data-index="<?= $index ?>" data-price="<?= e((string) $product['price']) ?>" data-name="<?= e(strtolower((string) $product['name'])) ?>">
              <span class="au-wl-card__num" aria-hidden="true"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <a class="au-wl-card__media" href="<?= e(page_url('product', ['sku' => $product['sku']])) ?>">
                <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy" width="600" height="750">
                <?php if (trim((string) $product['badge']) !== ''): ?><span class="au-wl-card__badge"><?= e($product['badge']) ?></span><?php endif; ?>
              </a>
              <div class="au-wl-card__copy">
                <span class="au-eyebrow"><?= e($product['category']) ?><?= !empty($product['collection_name']) ? ' · ' . e($product['collection_name']) : '' ?></span>
                <h3><a href="<?= e(page_url('product', ['sku' => $product['sku']])) ?>"><?= e($product['name']) ?></a></h3>
                <p><?= e($product['meta']) ?></p>
                <div class="au-wl-card__facts">
                  <span><?= (int) $product['stock'] > 2 ? 'In the vitrine' : ((int) $product['stock'] === 1 ? 'One left' : ((int) $product['stock'] === 0 ? 'Sold out' : 'A few left')) ?></span>
                  <span>BIS hallmarked</span>
                  <span><?= number_format((float) $product['rating'], 1) ?> rated</span>
                </div>
              </div>
              <div class="au-wl-card__buy">
                <strong><?= money($product['price']) ?></strong>
                <small>Inclusive of taxes</small>
                <form method="post" action="<?= e(page_url('wishlist')) ?>">
                  <?= csrf_field() ?><input type="hidden" name="action" value="add-to-cart"><input type="hidden" name="sku" value="<?= e($product['sku']) ?>"><input type="hidden" name="qty" value="1"><input type="hidden" name="return_to" value="<?= e(page_url('wishlist')) ?>">
                  <button class="au-button au-button--small" type="submit" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>><?= (int) $product['stock'] < 1 ? 'Sold out' : 'Add to bag' ?></button>
                </form>
                <form class="au-wl-card__remove" method="post" action="<?= e(page_url('wishlist')) ?>">
                  <?= csrf_field() ?><input type="hidden" name="action" value="toggle-wishlist"><input type="hidden" name="sku" value="<?= e($product['sku']) ?>"><input type="hidden" name="return_to" value="<?= e(page_url('wishlist')) ?>">
                  <button type="submit" aria-label="Remove <?= e($product['name']) ?> from the wishlist">Remove</button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="au-wl-empty">
      <span class="au-wl-empty__seal" aria-hidden="true">♡</span>
      <div>
        <span class="au-eyebrow">The board is empty</span>
        <h2>Begin with a <em>single piece.</em></h2>
        <p>Use the heart on any creation to pin it here. Prices are noted at the moment you save them, and the board follows you once you sign in.</p>
        <div class="au-wl-empty__actions"><a class="au-button" href="<?= e(page_url('shop')) ?>">Explore jewellery</a><a class="au-button au-button--outline" href="<?= e(page_url('categories')) ?>">Browse categories</a></div>
      </div>
    </div>
  <?php endif; ?>
</div></section>
