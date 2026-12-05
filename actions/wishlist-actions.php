<?php
declare(strict_types=1);

function handle_wishlist_action(string $action, PDO $pdo): bool
{
    if ($action === 'wishlist-to-cart') {
        $skus = wishlist_skus();
        if (!$skus) {
            throw new DomainException('Your wishlist is empty.');
        }
        $marks = implode(',', array_fill(0, count($skus), '?'));
        $statement = $pdo->prepare("SELECT sku, stock FROM products WHERE sku IN ($marks) AND status = 'active' AND stock > 0");
        $statement->execute($skus);
        $moved_skus = [];
        foreach ($statement->fetchAll() as $product) {
            $current = (int) ($_SESSION['cart'][$product['sku']] ?? 0);
            $next = min((int) $product['stock'], $current + 1);
            if ($next > $current) {
                $_SESSION['cart'][$product['sku']] = $next;
                $moved_skus[] = (string) $product['sku'];
            }
        }
        $moved = count($moved_skus);
        if ($moved === 0) {
            throw new DomainException('The saved pieces are not available to add right now.');
        }
        $user = current_user();
        if ($user) {
            $place = implode(',', array_fill(0, $moved, '?'));
            $pdo->prepare("DELETE FROM wishlists WHERE user_id = ? AND product_sku IN ($place)")
                ->execute([(int) $user['id'], ...$moved_skus]);
        } else {
            foreach ($moved_skus as $moved_sku) {
                unset($_SESSION['wishlist'][$moved_sku]);
            }
        }
        flash('success', $moved . ' ' . ($moved === 1 ? 'piece' : 'pieces') . ' moved from your wishlist to the bag.');
        redirect(page_url('cart'));
    }

    if ($action !== 'toggle-wishlist') {
        return false;
    }
    $user = current_user();
    $sku = (string) ($_POST['sku'] ?? '');
    if (!product_by_sku($sku)) {
        throw new DomainException('That piece is unavailable.');
    }
    if ($user) {
        $find = $pdo->prepare('SELECT id FROM wishlists WHERE user_id = ? AND product_sku = ?');
        $find->execute([(int) $user['id'], $sku]);
        $existing = $find->fetchColumn();
        if ($existing) {
            $pdo->prepare('DELETE FROM wishlists WHERE id = ?')->execute([(int) $existing]);
            flash('success', 'Removed from your wishlist.');
        } else {
            $pdo->prepare('INSERT INTO wishlists (user_id, product_sku) VALUES (?, ?)')->execute([(int) $user['id'], $sku]);
            flash('success', 'Saved to your wishlist.');
        }
    } else {
        if (isset($_SESSION['wishlist'][$sku])) {
            unset($_SESSION['wishlist'][$sku]);
            flash('success', 'Removed from your wishlist.');
        } else {
            $_SESSION['wishlist'][$sku] = true;
            flash('success', 'Saved to your wishlist. Sign in to keep it across devices.');
        }
    }
    redirect(local_return_url((string) ($_POST['return_to'] ?? ''), page_url('wishlist')));
}
