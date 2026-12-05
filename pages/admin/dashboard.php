<?php
$admin = require_admin();
$tab = (string) ($_GET['tab'] ?? 'overview');
$valid_tabs = ['overview', 'products', 'categories', 'orders', 'users', 'coupons', 'reviews'];
if (!in_array($tab, $valid_tabs, true)) {
    $tab = 'overview';
}
$admin_heading = ucfirst($tab === 'users' ? 'customers' : $tab) . ' · the atelier desk';
$title = ucfirst($tab) . ' | Aurea administration';

$stats = [
    'products' => (int) db()->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn(),
    'catalogue' => (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'orders' => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'customers' => (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn(),
    'revenue' => (float) db()->query("SELECT COALESCE(SUM(total), 0) FROM orders WHERE status != 'cancelled'")->fetchColumn(),
    'reviews' => (int) db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
];
$all_products = db()->query('SELECT * FROM products ORDER BY created_at DESC LIMIT 100')->fetchAll();
$all_categories = db()->query('SELECT c.*, COUNT(p.sku) AS product_count FROM categories c LEFT JOIN products p ON p.category = c.name GROUP BY c.id ORDER BY c.sort_order, c.name')->fetchAll();
$all_users = db()->query('SELECT id, name, email, phone, is_active, created_at FROM users WHERE role = "client" ORDER BY created_at DESC LIMIT 100')->fetchAll();
$all_coupons = db()->query('SELECT * FROM coupons ORDER BY code')->fetchAll();
$all_orders = db()->query('SELECT id, order_number, customer_name, total, status, created_at FROM orders ORDER BY created_at DESC LIMIT 30')->fetchAll();
$all_reviews = db()->query('SELECT r.*, p.name AS product_name FROM reviews r JOIN products p ON p.sku = r.product_sku ORDER BY r.created_at DESC LIMIT 40')->fetchAll();
$recent_orders = array_slice($all_orders, 0, 5);

$status_order = ['placed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
$status_counts = array_fill_keys($status_order, 0);
foreach (db()->query('SELECT status, COUNT(*) AS total FROM orders GROUP BY status') as $row) {
    if (isset($status_counts[$row['status']])) {
        $status_counts[$row['status']] = (int) $row['total'];
    }
}
$status_max = max(1, ...array_values($status_counts));

$category_mix = array_values(array_filter($all_categories, static fn (array $category): bool => (int) $category['product_count'] > 0));
$category_max = 1;
foreach ($category_mix as $category) {
    $category_max = max($category_max, (int) $category['product_count']);
}

$low_stock = array_values(array_filter($all_products, static fn (array $product): bool => (int) $product['stock'] < 2));
$stock_units = (int) array_sum(array_column($all_products, 'stock'));
$average_order = $stats['orders'] > 0 ? $stats['revenue'] / $stats['orders'] : 0.0;
$latest_review = $all_reviews[0] ?? null;
$greeting = (int) date('G') < 12 ? 'Good morning' : ((int) date('G') < 17 ? 'Good afternoon' : 'Good evening');

require __DIR__ . '/header.php';
?>
<section class="au-admin-view">
  <div class="au-admin-view__head">
    <div>
      <span class="au-eyebrow"><?= e(date('l, j F Y')) ?></span>
      <h2><?= $tab === 'overview' ? $greeting . ', <em>atelier.</em>' : 'Manage <em>' . e($tab) . '.</em>' ?></h2>
    </div>
    <p><?= $tab === 'overview' ? 'A live read of the house: catalogue, orders and client notes in one desk.' : 'Every change is written straight to the storefront ledger.' ?></p>
  </div>

  <?php require __DIR__ . '/tabs/' . $tab . '.php'; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
