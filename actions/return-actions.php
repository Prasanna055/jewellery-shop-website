<?php
declare(strict_types=1);

/* Demo returns ledger. The table is created on first use so existing
   installations pick the feature up without a re-import. */
function ensure_return_requests_table(PDO $pdo): void
{
    static $ready = false;
    if ($ready) {
        return;
    }
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS return_requests (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            return_number VARCHAR(40) NOT NULL UNIQUE,
            order_id BIGINT UNSIGNED NOT NULL,
            order_number VARCHAR(40) NOT NULL,
            user_id BIGINT UNSIGNED NULL,
            email VARCHAR(160) NOT NULL,
            product_sku VARCHAR(80) NOT NULL,
            product_name VARCHAR(180) NOT NULL,
            quantity INT UNSIGNED NOT NULL DEFAULT 1,
            reason VARCHAR(60) NOT NULL DEFAULT 'size',
            resolution VARCHAR(30) NOT NULL DEFAULT 'refund',
            note TEXT NULL,
            status ENUM('requested', 'approved', 'pickup', 'received', 'refunded', 'rejected') NOT NULL DEFAULT 'requested',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_returns_user (user_id, created_at),
            INDEX idx_returns_email (email),
            INDEX idx_returns_order (order_id)
        ) ENGINE=InnoDB"
    );
    $ready = true;
}

function has_open_return(PDO $pdo, int $order_id, string $sku): bool
{
    $statement = $pdo->prepare(
        "SELECT id FROM return_requests WHERE order_id = ? AND product_sku = ? AND status NOT IN ('refunded', 'rejected') LIMIT 1"
    );
    $statement->execute([$order_id, $sku]);
    return (bool) $statement->fetchColumn();
}

function returned_quantity(PDO $pdo, int $order_id, string $sku): int
{
    $statement = $pdo->prepare(
        "SELECT COALESCE(SUM(quantity), 0) FROM return_requests WHERE order_id = ? AND product_sku = ? AND status <> 'rejected'"
    );
    $statement->execute([$order_id, $sku]);
    return (int) $statement->fetchColumn();
}

function find_return_request(PDO $pdo, string $number): ?array
{
    $statement = $pdo->prepare('SELECT * FROM return_requests WHERE return_number = ? LIMIT 1');
    $statement->execute([strtoupper(trim($number))]);
    return $statement->fetch() ?: null;
}

function returns_for_user(PDO $pdo, int $user_id, int $limit = 8): array
{
    $statement = $pdo->prepare('SELECT * FROM return_requests WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . max(1, min(20, $limit)));
    $statement->execute([$user_id]);
    return $statement->fetchAll();
}

function handle_return_action(string $action, PDO $pdo): bool
{
    if ($action !== 'request-return') {
        return false;
    }

    ensure_return_requests_table($pdo);

    $number = strtoupper(trim((string) ($_POST['order_number'] ?? '')));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $sku = trim((string) ($_POST['sku'] ?? ''));
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));
    $reason = (string) ($_POST['reason'] ?? '');
    $resolution = (string) ($_POST['resolution'] ?? '');
    $note = trim((string) ($_POST['note'] ?? ''));

    $order = find_order_for_tracking($number, $email);
    if (!$order) {
        throw new DomainException('No order matches that number and email address.');
    }
    if ($order['status'] === 'cancelled') {
        throw new DomainException('Cancelled orders cannot be returned.');
    }
    $placed_at = strtotime((string) ($order['created_at'] ?? ''));
    if ($placed_at === false || time() > strtotime('+15 days', $placed_at)) {
        throw new DomainException('The 15-day return window for this order has closed.');
    }

    $statement = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? AND product_sku = ? LIMIT 1');
    $statement->execute([(int) $order['id'], $sku]);
    $item = $statement->fetch();
    if (!$item) {
        throw new DomainException('That piece is not part of this order.');
    }
    $remaining = max(0, (int) $item['quantity'] - returned_quantity($pdo, (int) $order['id'], $sku));
    if ($remaining < 1) {
        throw new DomainException('This piece has already been returned.');
    }
    if ($quantity > $remaining) {
        throw new DomainException('You can return at most ' . $remaining . ' of this piece.');
    }
    if (!array_key_exists($reason, return_reasons())) {
        throw new DomainException('Choose a reason for the return.');
    }
    if (!array_key_exists($resolution, return_resolutions())) {
        throw new DomainException('Choose a preferred resolution.');
    }
    if (($_POST['condition'] ?? '') !== 'yes') {
        throw new DomainException('Confirm that the piece is unworn and in its original packaging.');
    }
    if (trim((string) ($_POST['note'] ?? '')) !== '' && mb_strlen($note) > 500) {
        throw new DomainException('Keep the note under 500 characters.');
    }
    if (has_open_return($pdo, (int) $order['id'], $sku)) {
        throw new DomainException('A return for this piece is already open. Track it below.');
    }

    $insert = $pdo->prepare(
        'INSERT INTO return_requests (return_number, order_id, order_number, user_id, email, product_sku, product_name, quantity, reason, resolution, note, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, \'requested\')'
    );
    $reference = '';
    $attempts = 0;
    while (true) {
        $reference = return_number();
        try {
            $insert->execute([
                $reference,
                (int) $order['id'],
                (string) $order['order_number'],
                $order['user_id'] !== null ? (int) $order['user_id'] : null,
                (string) $order['email'],
                $sku,
                (string) $item['product_name'],
                $quantity,
                $reason,
                $resolution,
                $note !== '' ? $note : null,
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

    $_SESSION['_returns'][$reference] = (string) $order['email'];
    flash('success', 'Return ' . $reference . ' requested. The atelier replies within one working day.');
    redirect(page_url('returns', ['ref' => $reference]));
}
