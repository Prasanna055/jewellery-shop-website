<?php
$sku = trim((string) ($_GET['sku'] ?? ''));
$product = product_by_sku($sku);
if (!$product) {
    flash('error', 'That piece is no longer in the vitrine.');
    redirect(page_url('shop'));
}
$title = e($product['name']) . ' | Aurea';
$is_saved = in_array($sku, wishlist_skus(), true);
?>
<?php page_banner('product', [
    'eyebrow' => $product['category'] . ' · ' . ($product['collection_name'] ?: 'Signature'),
    'title' => e($product['name']),
    'body' => $product['meta'] . '. Finished by hand in the Bengaluru atelier and numbered before it leaves the bench.',
    'meta' => 'REF. ' . $product['sku'] . ' · ' . money($product['price']),
]); ?>
<div class="au-crumb-bar"><div class="au-container"><a href="<?= e(page_url('home')) ?>">Home</a> / <a href="<?= e(page_url('shop')) ?>">Jewellery</a> / <a href="<?= e(page_url('shop', ['cat' => strtolower($product['category'])])) ?>"><?= e($product['category']) ?></a> / <?= e($product['name']) ?></div></div>
<section class="au-section au-product-detail">
  <div class="au-container au-product-detail-grid">
    <div class="au-detail-image" data-zoom><img src="<?= e(image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" width="900" height="1100"><span class="au-detail-ref">REF. <?= e($product['sku']) ?></span></div>
    <div class="au-detail-copy">
      <span class="au-eyebrow"><?= e($product['category']) ?> · <?= e($product['collection_name'] ?: 'Signature') ?></span>
      <div class="au-detail-title"><h1><?= e($product['name']) ?></h1>
        <form method="post" action="<?= e(page_url('product', ['sku' => $sku])) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="toggle-wishlist"><input type="hidden" name="sku" value="<?= e($sku) ?>"><input type="hidden" name="return_to" value="<?= e(page_url('product', ['sku' => $sku])) ?>"><button class="au-heart-button" aria-label="<?= $is_saved ? 'Remove from wishlist' : 'Save to wishlist' ?>"><?= $is_saved ? '♥' : '♡' ?></button></form>
      </div>
      <div class="au-detail-rating">★★★★★ <span><?= number_format((float) $product['rating'], 1) ?> · <?= (int) $product['reviews_count'] ?> atelier notes</span></div>
      <div class="au-detail-price"><strong><?= money($product['price']) ?></strong><span class="au-detail-tax">Inclusive of all taxes</span></div>
      <p class="au-detail-description"><?= e($product['description']) ?></p>
      <div class="au-offer-note"><b>Atelier offers</b><p>Use <strong>AUREA20</strong> for 20% off, or <strong>AUREA10</strong> for 10% off your order.</p></div>
      <?php if (preg_match('/ring|band/i', $product['name'])): ?><label class="au-ring-size">Ring size<select name="ring_size" form="add-product"><?= implode('', array_map(static fn($size) => '<option>' . e($size) . '</option>', ['48', '50', '52', '54', '56'])) ?></select></label><?php endif; ?>
      <form id="add-product" class="au-detail-actions" method="post" action="<?= e(page_url('product', ['sku' => $sku])) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="add-to-cart"><input type="hidden" name="sku" value="<?= e($sku) ?>"><input type="hidden" name="return_to" value="<?= e(page_url('product', ['sku' => $sku])) ?>">
        <label class="au-quantity">Qty <input type="number" name="qty" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>"></label>
        <button class="au-button" type="submit" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>><?= (int) $product['stock'] < 1 ? 'Sold out' : 'Add to bag' ?> <span>↗</span></button>
      </form>
      <p class="au-stock-note"><?= (int) $product['stock'] > 0 ? (int) $product['stock'] . ' pieces in the vitrine · dispatch in 24 hours.' : 'Currently sold out — contact the atelier for the next release.' ?></p>
      <form class="au-pincode-check" data-pincode-form><label for="pincode">Check delivery availability</label><div><input id="pincode" inputmode="numeric" maxlength="6" placeholder="Six-digit pincode" required><button class="au-button au-button--outline" type="submit">Check</button></div><p class="au-form-feedback" aria-live="polite"></p></form>
      <div class="au-assurance-row"><span>BIS hallmarked</span><span>IGI certified</span><span>15-day returns</span></div>
      <details class="au-detail-accordion" open><summary>Details &amp; materials</summary><p><?= e($product['meta']) ?>. Hand-finished in our Bengaluru atelier and accompanied by its numbered atelier record.</p></details>
      <details class="au-detail-accordion"><summary>Delivery &amp; returns</summary><p>Free insured delivery across India in 3–5 working days. Returns are accepted within 15 days in original condition.</p></details>
      <details class="au-detail-accordion"><summary>Care &amp; exchange</summary><p>Warm water, a soft brush and an annual check at any Aurea showroom will keep the setting secure for generations.</p></details>
    </div>
  </div>
</section>
