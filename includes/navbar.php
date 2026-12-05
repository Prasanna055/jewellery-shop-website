<?php
function navbar_primary_links(string $current_page): void
{
    $cat = strtolower((string) ($_GET['cat'] ?? ''));
    $links = [
        ['Home', page_url('home'), $current_page === 'home'],
        ['All jewellery', page_url('shop'), $current_page === 'shop' && $cat === ''],
        ['Categories', page_url('categories'), $current_page === 'categories'],
        ['Earrings', page_url('shop', ['cat' => 'earrings']), $current_page === 'shop' && $cat === 'earrings'],
        ['Rings', page_url('shop', ['cat' => 'rings']), $current_page === 'shop' && $cat === 'rings'],
        ['Necklaces', page_url('shop', ['cat' => 'necklaces']), $current_page === 'shop' && $cat === 'necklaces'],
        ['Mangalsutra', page_url('shop', ['cat' => 'mangalsutra']), $current_page === 'shop' && $cat === 'mangalsutra'],
        ['Bridal', page_url('shop', ['cat' => 'bridal']), $current_page === 'shop' && $cat === 'bridal'],
    ];
    echo '<nav class="au-header-links" aria-label="Primary navigation">';
    foreach ($links as [$label, $url, $active]) {
        echo '<a href="' . e($url) . '"' . ($active ? ' class="is-active" aria-current="page"' : '') . '>' . e($label) . '</a>';
    }
    echo '</nav>';
}

function navbar_drawer(string $current_page): void
{
    $user = current_user();
    $cat = strtolower((string) ($_GET['cat'] ?? ''));
    $links = [
        ['Home', page_url('home'), $current_page === 'home'],
        ['Shop', page_url('shop'), $current_page === 'shop'],
        ['Categories', page_url('categories'), $current_page === 'categories'],
        ['Wishlist', page_url('wishlist'), $current_page === 'wishlist'],
        ['Cart', page_url('cart'), $current_page === 'cart'],
        ['Checkout', page_url('checkout'), $current_page === 'checkout'],
        ['Track order', page_url('tracking'), $current_page === 'tracking'],
        ['Returns', page_url('returns'), $current_page === 'returns'],
        ['Contact', page_url('contact'), $current_page === 'contact'],
        ['My account', page_url($user ? 'account' : 'login'), in_array($current_page, ['account', 'login', 'register'], true)],
    ];
    if ($user) {
        $links[] = ['Dashboard', page_url($user['role'] === 'admin' ? 'admin' : 'account'), $current_page === 'admin'];
    }
    ?>
<aside class="au-nav-drawer" id="nav-drawer" aria-label="Menu" aria-hidden="true">
  <div class="au-nav-drawer__head">
    <a class="au-brand" href="<?= e(page_url('home')) ?>" aria-label="Aurea home"><span>Aurea</span><small>fine jewellery</small></a>
    <div class="au-nav-drawer__tools">
      <button class="au-theme-toggle" type="button" aria-label="Switch colour theme">◐</button>
      <button class="au-drawer-close" type="button" data-nav-close aria-label="Close navigation">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
    </div>
  </div>
  <div class="au-nav-drawer__body">
    <span class="au-eyebrow">Navigate</span>
    <nav class="au-drawer-links" aria-label="Mobile navigation">
      <?php foreach ($links as [$label, $url, $active]): ?>
        <a href="<?= e($url) ?>"<?= $active ? ' class="is-active" aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <span class="au-eyebrow">Shop by category</span>
    <nav class="au-drawer-links au-drawer-links--compact" aria-label="Mobile category navigation">
      <?php foreach (category_list() as $category): $is_cat = $current_page === 'shop' && $cat === strtolower($category['name']); ?>
        <a href="<?= e(page_url('shop', ['cat' => strtolower($category['name'])])) ?>"<?= $is_cat ? ' class="is-active" aria-current="page"' : '' ?>><?= e($category['name']) ?></a>
      <?php endforeach; ?>
    </nav>
    <?php if ($user): ?>
      <div class="au-drawer-meta">
        <span class="au-muted">Signed in as <?= e($user['email']) ?></span>
        <form method="post" action="<?= e(page_url('account')) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button type="submit">Sign out</button></form>
      </div>
    <?php endif; ?>
  </div>
</aside>
    <?php
}
