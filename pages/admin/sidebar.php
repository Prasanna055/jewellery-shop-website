<?php
$admin_user = $admin ?? current_user();
$admin_tab = $tab ?? 'overview';
$admin_links = [
    ['overview', 'Overview'],
    ['products', 'Products'],
    ['categories', 'Categories'],
    ['orders', 'Orders'],
    ['users', 'Customers'],
    ['coupons', 'Coupons'],
    ['reviews', 'Reviews'],
];
?>
<aside class="au-admin-sidebar">
  <a class="au-brand au-brand--admin" href="<?= e(page_url('home')) ?>"><span class="au-brand__text">Aurea</span><small>fine jewellery</small></a>
  <nav class="au-admin-nav" aria-label="Admin sections">
    <?php foreach ($admin_links as [$slug, $label]): ?>
      <a href="<?= e(page_url('admin', ['tab' => $slug])) ?>"<?= $admin_tab === $slug ? ' class="is-active" aria-current="page"' : '' ?>><span class="au-admin-nav__dot"></span><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="au-admin-sidebar__foot">
    <span class="au-eyebrow">Signed in</span>
    <strong><?= e($admin_user['name'] ?? '') ?></strong>
    <small><?= e($admin_user['email'] ?? '') ?></small>
  </div>
</aside>
