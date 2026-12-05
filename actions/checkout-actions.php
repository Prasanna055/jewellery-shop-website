<?php
declare(strict_types=1);

function handle_checkout_action(string $action, PDO $pdo): bool
{
    if ($action !== 'place-order') {
        return false;
    }
    $user = require_login();
    $items = cart_items();
    if (!$items) {
        throw new DomainException('Your bag is empty.');
    }
    usort($items, static fn($left, $right) => strcmp($left['sku'], $right['sku']));
    $fields = [];
    foreach (['name', 'phone', 'line', 'city', 'pincode', 'state'] as $field) {
        $fields[$field] = trim((string) ($_POST[$field] ?? ''));
    }
    if (in_array('', $fields, true) || !preg_match('/^\d{6}$/', $fields['pincode'])) {
        throw new DomainException('Complete the delivery details and enter a six-digit pincode.');
    }
    $phone_digits = strlen((string) preg_replace('/\D+/', '', $fields['phone']));
    if (mb_strlen($fields['name']) < 2 || mb_strlen($fields['name']) > 100
        || mb_strlen($fields['line']) > 255 || mb_strlen($fields['city']) < 2 || mb_strlen($fields['city']) > 100
        || mb_strlen($fields['state']) < 2 || mb_strlen($fields['state']) > 100
        || mb_strlen($fields['phone']) > 30 || !preg_match('/^[0-9+\-() ]+$/', $fields['phone'])
        || $phone_digits < 7 || $phone_digits > 15) {
        throw new DomainException('Enter a valid name, phone number and delivery address.');
    }
    $pdo->beginTransaction();
    try {
        $subtotal = 0.0;
        foreach ($items as $index => $item) {
            $lock = $pdo->prepare('SELECT stock, price FROM products WHERE sku = ? FOR UPDATE');
            $lock->execute([$item['sku']]);
            $current = $lock->fetch();
            if (!$current || (int) $current['stock'] < (int) $item['qty']) {
                throw new DomainException('A piece in your bag no longer has sufficient stock. Please review your bag.');
            }
            $subtotal += (float) $current['price'] * (int) $item['qty'];
            $items[$index]['price'] = (float) $current['price'];
        }
        $coupon_code = strtoupper(trim((string) ($_POST['coupon'] ?? '')));
        $discount = 0.0;
        if ($coupon_code !== '') {
            $coupon = $pdo->prepare('SELECT * FROM coupons WHERE code = ? AND active = 1 AND (expires_at IS NULL OR expires_at >= CURRENT_DATE)');
            $coupon->execute([$coupon_code]);
            $offer = $coupon->fetch();
            if (!$offer || $subtotal < (float) $offer['min_spend']) {
                throw new DomainException('That offer code is invalid or does not meet its minimum order value.');
            }
            $discount = $offer['type'] === 'percent'
                ? $subtotal * (float) $offer['value'] / 100
                : (float) $offer['value'];
            $discount = min($subtotal, $discount);
        }
        $method = (string) ($_POST['payment_method'] ?? 'cod');
        if (!array_key_exists($method, payment_methods())) {
            throw new DomainException('Choose a payment method to continue.');
        }
        // Demo checkout: prepaid methods are marked settled, nothing is charged.
        $payment_status = $method === 'cod' ? 'pending' : 'paid';
        $total = $subtotal - $discount;
        $insert = $pdo->prepare(
            "INSERT INTO orders (order_number, user_id, email, customer_name, subtotal, discount, coupon_code, total, status, payment_method, payment_status, ship_name, ship_phone, ship_line, ship_city, ship_pincode, ship_state)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'placed', ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $number = '';
        $attempts = 0;
        while (true) {
            $number = order_number();
            try {
                $insert->execute([
                    $number, (int) $user['id'], $user['email'], $fields['name'], $subtotal,
                    $discount, $coupon_code, $total, $method, $payment_status, $fields['name'], $fields['phone'],
                    $fields['line'], $fields['city'], $fields['pincode'], $fields['state'],
                ]);
                break;
            } catch (PDOException $error) {
                if ($attempts < 4 && is_duplicate_entry($error)) {
                    $attempts++;
                    continue;
                }
                throw $error;
            }
        }
        $order_id = (int) $pdo->lastInsertId();
        $insert_item = $pdo->prepare('INSERT INTO order_items (order_id, product_sku, product_name, image, price, quantity) VALUES (?, ?, ?, ?, ?, ?)');
        $decrement = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE sku = ? AND stock >= ?');
        foreach ($items as $item) {
            $insert_item->execute([$order_id, $item['sku'], $item['name'], $item['image'], $item['price'], $item['qty']]);
            $decrement->execute([$item['qty'], $item['sku'], $item['qty']]);
            if ($decrement->rowCount() !== 1) {
                throw new DomainException('A piece in your bag changed while checking out. Please review your bag.');
            }
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
    unset($_SESSION['cart'], $_SESSION['coupon']);
    flash('success', 'Order ' . $number . ' placed. ' . ($method === 'cod' ? 'Payment is due on delivery.' : payment_method_label($method) . ' payment recorded (demo — no amount was captured).'));
    redirect(page_url('order', ['number' => $number]));
}
