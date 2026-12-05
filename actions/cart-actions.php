<?php
declare(strict_types=1);

function handle_cart_action(string $action, PDO $pdo): bool
{
    switch ($action) {
        case 'add-to-cart': {
            $sku = trim((string) ($_POST['sku'] ?? ''));
            $qty = max(1, min(9, (int) ($_POST['qty'] ?? 1)));
            $product = product_by_sku($sku);
            if (!$product || (int) $product['stock'] < 1) {
                throw new DomainException('That piece is currently unavailable.');
            }
            $_SESSION['cart'][$sku] = min((int) $product['stock'], (int) ($_SESSION['cart'][$sku] ?? 0) + $qty);
            flash('success', 'Added to your bag.');
            redirect(local_return_url((string) ($_POST['return_to'] ?? ''), page_url('cart')));
        }
        case 'update-cart': {
            foreach (($_POST['qty'] ?? []) as $sku => $raw_qty) {
                $sku = (string) $sku;
                $qty = (int) $raw_qty;
                if ($qty <= 0) {
                    unset($_SESSION['cart'][$sku]);
                    continue;
                }
                $product = product_by_sku($sku);
                if ($product && (int) $product['stock'] > 0) {
                    $_SESSION['cart'][$sku] = min((int) $product['stock'], max(1, min(99, $qty)));
                } else {
                    unset($_SESSION['cart'][$sku]);
                }
            }
            flash('success', 'Your bag has been updated.');
            redirect(page_url('cart'));
        }
        case 'remove-cart':
            unset($_SESSION['cart'][(string) ($_POST['sku'] ?? '')]);
            flash('success', 'The piece has been removed from your bag.');
            redirect(page_url('cart'));
        default:
            return false;
    }
    return true;
}
