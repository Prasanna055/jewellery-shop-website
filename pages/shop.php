<?php
$filters = [
    'q' => trim((string) ($_GET['q'] ?? '')),
    'cat' => trim((string) ($_GET['cat'] ?? '')),
    'collection' => trim((string) ($_GET['collection'] ?? '')),
    'price' => trim((string) ($_GET['price'] ?? '')),
    'sort' => (string) ($_GET['sortBy'] ?? 'featured'),
];
$items = products($filters, 48);
$categories = category_list();
$requested_category = null;
foreach ($categories as $category) {
    if ($filters['cat'] !== '' && strcasecmp($category['name'], $filters['cat']) === 0) {
        $requested_category = $category;
        break;
    }
}
$category_empty = $requested_category !== null && (int) $requested_category['product_count'] === 0;
$heading = $filters['q'] !== '' ? 'Search results' : ($filters['cat'] ?: ($filters['collection'] ?: 'All jewellery'));
$query_without_page = array_filter($filters, static fn($value) => $value !== '');
?>
<?php page_banner('shop', [
    'title' => e(ucfirst($heading)) . ', <em>chosen for you.</em>',
    'meta' => $category_empty ? 'Made to order' : count($items) . ' ' . (count($items) === 1 ? 'piece' : 'pieces') . ' in the vitrine',
]); ?>

<section class="au-section au-shop-section">
  <div class="au-container au-shop-layout">
    <aside class="au-filters">
      <form method="get" action="index.php" class="au-filter-form">
        <input type="hidden" name="page" value="shop">
        <label>Search<input type="search" name="q" value="<?= e($filters['q']) ?>" placeholder="Search creations"></label>
        <label>Category<select name="cat"><option value="">All categories</option><?php foreach ($categories as $category): ?><option value="<?= e(strtolower($category['name'])) ?>" <?= strtolower($filters['cat']) === strtolower($category['name']) ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
        <label>Collection<select name="collection"><option value="">All collections</option><?php foreach (db()->query('SELECT c.name FROM collections c WHERE EXISTS (SELECT 1 FROM products p WHERE p.collection_name = c.name) ORDER BY c.sort_order')->fetchAll() as $collection): ?><option value="<?= e($collection['name']) ?>" <?= strcasecmp($filters['collection'], $collection['name']) === 0 ? 'selected' : '' ?>><?= e($collection['name']) ?></option><?php endforeach; ?></select></label>
        <label>Price<select name="price"><option value="">Any price</option><option value="under-100000" <?= $filters['price'] === 'under-100000' ? 'selected' : '' ?>>Under ₹1,00,000</option><option value="100000-250000" <?= $filters['price'] === '100000-250000' ? 'selected' : '' ?>>₹1,00,000–₹2,50,000</option><option value="over-250000" <?= $filters['price'] === 'over-250000' ? 'selected' : '' ?>>₹2,50,000 and above</option></select></label>
        <button class="au-button" type="submit">Apply filters</button><a class="au-clear-link" href="<?= e(page_url('shop')) ?>">Clear all</a>
      </form>
      <div class="au-filter-note"><span class="au-eyebrow">A note from the atelier</span><p>Every piece is made to order. Book a private viewing to compare stones and settings in person.</p><a class="au-text-link" href="<?= e(page_url('tracking')) ?>">Talk to the atelier ↗</a></div>
    </aside>
    <div class="au-shop-results">
      <?php if (!$category_empty): ?><div class="au-results-bar"><span><strong><?= count($items) ?></strong> pieces<?= $filters['q'] ? ' for “' . e($filters['q']) . '”' : '' ?></span>
        <form method="get" action="index.php" class="au-sort-form"><input type="hidden" name="page" value="shop"><?php foreach ($query_without_page as $key => $value): if ($key !== 'sort'): ?><input type="hidden" name="<?= e($key === 'sort' ? 'sortBy' : $key) ?>" value="<?= e($value) ?>"><?php endif; endforeach; ?><label for="sortBy">Sort</label><select name="sortBy" id="sortBy" onchange="this.form.submit()"><option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>>Featured</option><option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option><option value="price-asc" <?= $filters['sort'] === 'price-asc' ? 'selected' : '' ?>>Price: low to high</option><option value="price-desc" <?= $filters['sort'] === 'price-desc' ? 'selected' : '' ?>>Price: high to low</option><option value="name" <?= $filters['sort'] === 'name' ? 'selected' : '' ?>>Name</option></select></form>
      </div><?php endif; ?>
      <?php if ($items): ?><div class="au-product-grid"><?php foreach ($items as $product): require __DIR__ . '/../includes/product-card.php'; endforeach; ?></div>
      <?php elseif ($category_empty): ?><div class="au-empty-state"><span class="au-eyebrow">Between pieces</span><h2><?= e($requested_category['name']) ?>, made to order.</h2><p>The last piece on this shelf has left the counter, and the next is still at the bench. Commission one, or browse the rest of the vitrine.</p><div class="au-empty-state__actions"><a class="au-button" href="<?= e(page_url('shop')) ?>">Browse all jewellery</a><a class="au-button au-button--ghost" href="<?= e(page_url('categories')) ?>">See all disciplines</a></div></div>
      <?php else: ?><div class="au-empty-state"><span class="au-eyebrow">Nothing in the vitrine</span><h2>No pieces match this edit.</h2><p>Try a different search or clear the filters.</p><a class="au-button" href="<?= e(page_url('shop')) ?>">Browse all jewellery</a></div><?php endif; ?>
    </div>
  </div>
</section>
