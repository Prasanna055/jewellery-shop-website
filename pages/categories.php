<?php
$categories = category_list();
?>
<?php page_banner('categories', [
    'meta' => count($categories) . ' categories · ' . array_sum(array_column($categories, 'product_count')) . ' pieces in the vitrine',
]); ?>

<section class="au-section">
  <div class="au-container">
    <div class="au-s-head">
      <div><span class="au-eyebrow">The shelves</span><h2>Eight rooms, <em>one house.</em></h2></div>
      <p>Each shelf holds a different discipline. Begin with the one you reach for most, then let the atelier show you the rest.</p>
    </div>
    <div class="au-category-grid au-category-grid--large">
      <?php foreach ($categories as $category): $count = (int) $category['product_count']; ?><a class="au-category-card" href="<?= e(page_url('shop', ['cat' => strtolower($category['name'])])) ?>"><img src="<?= e(image_url($category['image'])) ?>" alt="" loading="lazy" width="560" height="650"><span><?= e($category['name']) ?><small><?= $count > 0 ? $count . ' ' . ($count === 1 ? 'piece' : 'pieces') . ' in the vitrine' : 'Made to order' ?></small></span><i>↗</i></a><?php endforeach; ?>
    </div>
  </div>
</section>
