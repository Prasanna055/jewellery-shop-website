<?php
$badge = trim((string) ($product['badge'] ?? ''));
$badge_repeats = $badge !== '' && (
    strcasecmp($badge, (string) $product['category']) === 0
    || strcasecmp($badge, (string) ($product['collection_name'] ?? '')) === 0
);
?>
<article class="au-product-card">
  <a class="au-product-image" href="<?= e(page_url('product', ['sku' => $product['sku']])) ?>">
    <img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy" width="600" height="750">
  </a>
  <div class="au-product-card-info">
    <div class="au-product-kicker">
      <span><?= e($product['category']) ?><?= !empty($product['collection_name']) ? ' · ' . e($product['collection_name']) : '' ?></span>
      <?php if ($badge !== '' && !$badge_repeats): ?><span class="au-product-badge"><?= e($badge) ?></span><?php endif; ?>
    </div>
    <a class="au-product-name" href="<?= e(page_url('product', ['sku' => $product['sku']])) ?>"><?= e($product['name']) ?></a>
    <p class="au-product-meta"><?= e($product['meta']) ?></p>
    <div class="au-product-price"><strong><?= money($product['price']) ?></strong></div>
    <form method="post" action="<?= e(page_url('shop')) ?>" class="au-card-actions">
      <?= csrf_field() ?><input type="hidden" name="action" value="add-to-cart"><input type="hidden" name="sku" value="<?= e($product['sku']) ?>"><input type="hidden" name="return_to" value="<?= e($_SERVER['REQUEST_URI'] ?? page_url('shop')) ?>">
      <button class="au-button au-button--ghost au-button--small" type="submit" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>><?= (int) $product['stock'] < 1 ? 'Sold out' : 'Add to bag' ?></button>
    </form>
  </div>
</article>
