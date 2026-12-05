<?php
declare(strict_types=1);

function handle_admin_action(string $action, PDO $pdo): bool
{
    switch ($action) {
        case 'admin-save-product': {
            require_admin();
            $sku = trim((string) ($_POST['sku'] ?? ''));
            $name = trim((string) ($_POST['name'] ?? ''));
            $category = trim((string) ($_POST['category'] ?? ''));
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);
            if ($sku === '' || mb_strlen($sku) > 80 || $name === '' || mb_strlen($name) > 180 || $category === '' || mb_strlen($category) > 80 || $price === false || $price < 0 || $stock === false || $stock < 0) {
                throw new DomainException('Enter a SKU, name, category, non-negative price, and stock quantity.');
            }
            $stmt = $pdo->prepare(
                "INSERT INTO products (sku, name, category, collection_name, meta, description, price, mrp, image, badge, stock, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active')
                 ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), collection_name=VALUES(collection_name),
                 meta=VALUES(meta), description=VALUES(description), price=VALUES(price), mrp=VALUES(mrp), image=VALUES(image), badge=VALUES(badge), stock=VALUES(stock)"
            );
            $stmt->execute([
                $sku, $name, $category, trim((string) ($_POST['collection_name'] ?? '')),
                trim((string) ($_POST['meta'] ?? '')), trim((string) ($_POST['description'] ?? '')),
                $price, max($price, (float) ($_POST['mrp'] ?? $price)),
                basename((string) ($_POST['image'] ?? '')), trim((string) ($_POST['badge'] ?? '')), $stock,
            ]);
            flash('success', 'The product has been saved.');
            redirect(page_url('admin', ['tab' => 'products']));
        }
        case 'admin-product-status': {
            require_admin();
            $status = (string) ($_POST['status'] ?? '');
            if (!in_array($status, ['active', 'draft'], true)) {
                throw new DomainException('Choose a valid product status.');
            }
            $pdo->prepare('UPDATE products SET status = ? WHERE sku = ?')->execute([$status, (string) ($_POST['sku'] ?? '')]);
            flash('success', 'Product visibility updated.');
            redirect(page_url('admin', ['tab' => 'products']));
        }
        case 'admin-save-category': {
            require_admin();
            $name = trim((string) ($_POST['name'] ?? ''));
            if ($name === '' || mb_strlen($name) > 80) {
                throw new DomainException('Enter a category name up to 80 characters.');
            }
            $pdo->prepare('INSERT INTO categories (name, image, sort_order) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE image=VALUES(image), sort_order=VALUES(sort_order)')
                ->execute([$name, basename((string) ($_POST['image'] ?? '')), max(0, (int) ($_POST['sort_order'] ?? 0))]);
            flash('success', 'Category has been saved.');
            redirect(page_url('admin', ['tab' => 'categories']));
        }
        case 'admin-save-coupon': {
            require_admin();
            $code = strtoupper(trim((string) ($_POST['code'] ?? '')));
            $type = (string) ($_POST['type'] ?? 'percent');
            $value = filter_var($_POST['value'] ?? null, FILTER_VALIDATE_FLOAT);
            $min_spend = filter_var($_POST['min_spend'] ?? 0, FILTER_VALIDATE_FLOAT);
            if (!preg_match('/^[A-Z0-9_-]{3,40}$/', $code) || !in_array($type, ['percent', 'fixed'], true) || $value === false || $value <= 0 || $min_spend === false || $min_spend < 0 || ($type === 'percent' && $value > 100)) {
                throw new DomainException('Enter a valid coupon code, type, value and minimum spend.');
            }
            $expires = trim((string) ($_POST['expires_at'] ?? ''));
            if ($expires !== '') {
                $date_parts = array_map('intval', explode('-', $expires));
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expires) || count($date_parts) !== 3 || !checkdate($date_parts[1], $date_parts[2], $date_parts[0])) {
                    throw new DomainException('Enter a real coupon expiry date in YYYY-MM-DD format.');
                }
            }
            $active = isset($_POST['active']) ? 1 : 0;
            $pdo->prepare('INSERT INTO coupons (code, type, value, min_spend, active, expires_at) VALUES (?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE type=VALUES(type), value=VALUES(value), min_spend=VALUES(min_spend), active=VALUES(active), expires_at=VALUES(expires_at)')
                ->execute([$code, $type, $value, $min_spend, $active, $expires === '' ? null : $expires]);
            flash('success', 'Coupon has been saved.');
            redirect(page_url('admin', ['tab' => 'coupons']));
        }
        case 'admin-toggle-user': {
            $admin = require_admin();
            $user_id = (int) ($_POST['user_id'] ?? 0);
            if ($user_id === (int) $admin['id']) {
                throw new DomainException('You cannot disable your own account.');
            }
            $pdo->prepare('UPDATE users SET is_active = IF(is_active = 1, 0, 1) WHERE id = ? AND role = "client"')->execute([$user_id]);
            flash('success', 'Client account status updated.');
            redirect(page_url('admin', ['tab' => 'users']));
        }
        case 'admin-order-status': {
            require_admin();
            $valid = ['placed', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
            $status = (string) ($_POST['status'] ?? '');
            if (!in_array($status, $valid, true)) {
                throw new DomainException('Choose a valid order status.');
            }
            $order_id = (int) ($_POST['order_id'] ?? 0);
            if ($order_id < 1) {
                throw new DomainException('Choose a valid order.');
            }
            $transitions = [
                'placed' => ['paid', 'processing', 'cancelled'],
                'paid' => ['processing', 'shipped', 'cancelled'],
                'processing' => ['shipped', 'cancelled'],
                'shipped' => ['delivered', 'cancelled'],
                'delivered' => [],
                'cancelled' => [],
            ];
            $pdo->beginTransaction();
            try {
                $find = $pdo->prepare('SELECT id, status, payment_status FROM orders WHERE id = ? FOR UPDATE');
                $find->execute([$order_id]);
                $order = $find->fetch();
                if (!$order) {
                    throw new DomainException('That order no longer exists.');
                }
                $current = (string) $order['status'];
                if ($status !== $current && !in_array($status, $transitions[$current] ?? [], true)) {
                    throw new DomainException('An order cannot move from ' . $current . ' to ' . $status . '.');
                }
                $payment_status = (string) $order['payment_status'];
                if (in_array($status, ['paid', 'delivered'], true) && $payment_status !== 'refunded') {
                    $payment_status = 'paid';
                }
                $pdo->prepare('UPDATE orders SET status = ?, payment_status = ? WHERE id = ?')
                    ->execute([$status, $payment_status, $order_id]);
                if ($current !== 'cancelled' && $status === 'cancelled') {
                    $items = $pdo->prepare('SELECT product_sku, quantity FROM order_items WHERE order_id = ?');
                    $items->execute([$order_id]);
                    $restock = $pdo->prepare('UPDATE products SET stock = stock + ? WHERE sku = ?');
                    foreach ($items->fetchAll() as $item) {
                        $restock->execute([(int) $item['quantity'], (string) $item['product_sku']]);
                    }
                }
                $pdo->commit();
            } catch (Throwable $error) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $error;
            }
            flash('success', 'Order status updated.');
            redirect(page_url('admin', ['tab' => 'orders']));
        }
        case 'admin-review-status': {
            require_admin();
            $status = (string) ($_POST['status'] ?? '');
            if (!in_array($status, ['approved', 'hidden'], true)) {
                throw new DomainException('Choose a valid review status.');
            }
            $pdo->prepare('UPDATE reviews SET status = ? WHERE id = ?')->execute([$status, (int) ($_POST['review_id'] ?? 0)]);
            flash('success', 'Review status updated.');
            redirect(page_url('admin', ['tab' => 'reviews']));
        }
        default:
            return false;
    }
    return true;
}
