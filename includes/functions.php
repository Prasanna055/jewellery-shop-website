<?php
declare(strict_types=1);

const AUREA_SESSION_IDLE = 7200;
const AUREA_SESSION_REMEMBER = 2592000;

if (getenv('AUREA_DEBUG') !== '1') {
    ini_set('display_errors', '0');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', (string) AUREA_SESSION_REMEMBER);
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

$session_idle_limit = !empty($_SESSION['_remember_until']) ? AUREA_SESSION_REMEMBER : AUREA_SESSION_IDLE;
$remember_expired = !empty($_SESSION['_remember_until']) && time() > (int) $_SESSION['_remember_until'];
if (!empty($_SESSION['user_id']) && !empty($_SESSION['_last_activity']) && ($remember_expired || (time() - (int) $_SESSION['_last_activity']) > $session_idle_limit)) {
    unset($_SESSION['user_id'], $_SESSION['_remember_until']);
    $_SESSION['_flash'][] = ['type' => 'error', 'message' => 'Your session expired. Please sign in again.'];
    session_regenerate_id(true);
    unset($_SESSION['_csrf']);
}
$_SESSION['_last_activity'] = time();

require_once __DIR__ . '/auth.php';

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
}

set_exception_handler(static function (Throwable $error): void {
    $summary = sprintf(
        '%s: %s in %s:%d (%s)',
        get_class($error),
        $error->getMessage(),
        $error->getFile(),
        $error->getLine(),
        (string) ($_SERVER['REQUEST_URI'] ?? 'cli')
    );
    error_log('[Aurea] ' . $summary);
    if (function_exists('db_log')) {
        db_log('Uncaught ' . $summary);
    }
    if (headers_sent()) {
        return;
    }
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    $detail = getenv('AUREA_DEBUG') === '1'
        ? '<p style="font:13px/1.6 monospace;color:#8a6d3b;word-break:break-word">' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>'
        : '';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>The atelier is offline | Aurea</title></head>'
        . '<body style="margin:0;background:#f6f4ef;color:#161616;font-family:Georgia,serif;display:grid;place-items:center;min-height:100vh;padding:2em">'
        . '<main style="max-width:34rem"><p style="letter-spacing:.2em;text-transform:uppercase;font:600 11px/1.4 Arial,sans-serif;color:#8a6d3b">Aurea</p>'
        . '<h1 style="font-size:clamp(28px,5vw,44px);line-height:1.1;margin:.4em 0">The atelier is briefly offline.</h1>'
        . '<p style="font:15px/1.7 Arial,sans-serif;color:#4a4a4a">We could not reach the ledger just now. Please try again in a moment.</p>'
        . $detail
        . '<p style="margin-top:2em"><a href="index.php" style="color:#161616">Return to the storefront</a></p></main></body></html>';
});

function db_config(): array
{
    static $config = null;
    if (is_array($config)) {
        return $config;
    }

    $forced = strtolower(trim((string) getenv('AUREA_DB_ENV')));
    $is_local = in_array($forced, ['local', 'development', 'dev'], true);
    if (!$is_local && !in_array($forced, ['production', 'prod', 'live'], true)) {
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
        $host = trim((string) preg_replace('/:\d+$/', '', $host), '[]');
        $is_local = PHP_OS_FAMILY === 'Windows'
            || PHP_SAPI === 'cli-server'
            || in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.local')
            || preg_match('/^(?:10\.|192\.168\.|172\.(?:1[6-9]|2\d|3[01])\.)/', $host) === 1;
    }

    $config = require __DIR__ . '/../config/database.php';
    $local_file = __DIR__ . '/../config/database.local.php';
    if ($is_local && is_file($local_file)) {
        $config = array_merge($config, require $local_file);
    }
    $config['db_env'] = $is_local ? 'local' : 'production';

    // Environment variables win over both profiles (see README).
    $overrides = [
        'db_host' => getenv('AUREA_DB_HOST'),
        'db_port' => getenv('AUREA_DB_PORT'),
        'db_name' => getenv('AUREA_DB_NAME'),
        'db_user' => getenv('AUREA_DB_USER'),
        'db_password' => getenv('AUREA_DB_PASSWORD'),
    ];
    foreach ($overrides as $key => $value) {
        if ($value !== false) {
            $config[$key] = (string) $value;
        }
    }

    return $config;
}

function db_dsn(array $config, bool $with_database = true): string
{
    $dsn = 'mysql:host=' . trim((string) ($config['db_host'] ?? ''));
    $port = trim((string) ($config['db_port'] ?? ''));
    // InfinityFree: leave the default port implicit; some accounts reject it.
    if ($port !== '' && $port !== '3306') {
        $dsn .= ';port=' . $port;
    }
    $name = trim((string) ($config['db_name'] ?? ''));
    if ($with_database && $name !== '') {
        $dsn .= ';dbname=' . $name;
    }
    return $dsn . ';charset=utf8mb4';
}

function db_options(): array
{
    return [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES => false,
        PDO::ATTR_TIMEOUT => 5,
    ];
}

function db_log(string $message): void
{
    $line = sprintf('[%s] %s', date('Y-m-d H:i:s'), $message);
    $dir = __DIR__ . '/../logs';
    if ((is_dir($dir) || @mkdir($dir, 0755, true)) && @error_log($line . PHP_EOL, 3, $dir . '/database.log')) {
        return;
    }
    @error_log('[Aurea] ' . $line);
}

function is_duplicate_entry(PDOException $error): bool
{
    return (int) ($error->errorInfo[1] ?? 0) === 1062;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = db_config();
    $password = (string) ($config['db_password'] ?? '');

    try {
        $pdo = new PDO(
            db_dsn($config),
            (string) ($config['db_user'] ?? ''),
            $password,
            db_options()
        );
    } catch (PDOException $error) {
        $message = $error->getMessage();
        if ($password !== '') {
            $message = str_replace($password, '***', $message);
        }
        db_log(sprintf(
            'Connection failed [%s] host=%s db=%s user=%s sqlstate=%s driver=%s: %s',
            (string) ($config['db_env'] ?? 'unknown'),
            (string) ($config['db_host'] ?? ''),
            (string) ($config['db_name'] ?? ''),
            (string) ($config['db_user'] ?? ''),
            (string) $error->getCode(),
            (string) ($error->errorInfo[1] ?? 'n/a'),
            $message
        ));
        throw new RuntimeException('Database connection failed.', 0, $error);
    }

    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(int|float|string $amount): string
{
    return '₹' . number_format((float) $amount, 0, '.', ',');
}

/**
 * Resolve an image from the library across all asset folders.
 * Checks direct path first, then searches across standard categories.
 */
function image_url(?string $path): string
{
    $relative = str_replace('\\', '/', trim((string) $path));
    $relative = preg_replace('#^/?assets/images/#', '', $relative) ?? '';
    $relative = ltrim($relative, '/');
    $image_root = __DIR__ . '/../assets/images';
    $root_real = realpath($image_root);

    if ($relative !== '' && $root_real !== false) {
        $candidate = realpath($image_root . '/' . $relative);
        if ($candidate !== false && is_file($candidate) && str_starts_with($candidate, $root_real . DIRECTORY_SEPARATOR)) {
            $clean = str_replace('\\', '/', substr($candidate, strlen($root_real) + 1));
            return 'assets/images/' . implode('/', array_map('rawurlencode', explode('/', $clean)));
        }
    }

    $name = basename($relative);
    if ($name !== '' && !preg_match('#^[A-Za-z0-9._-]+$#', $name)) {
        $name = '';
    }

    $folders = ['products', 'banners', 'categories', 'collections', 'catalog', 'gallery', 'editorial', 'hero', 'logo'];
    foreach ($folders as $folder) {
        if ($name !== '' && is_file($image_root . '/' . $folder . '/' . $name)) {
            return 'assets/images/' . $folder . '/' . rawurlencode($name);
        }
    }

    if ($name !== '') {
        $base = pathinfo($name, PATHINFO_FILENAME);
        foreach (['.jpg', '.png', '.webp', '.jpeg'] as $ext) {
            foreach ($folders as $folder) {
                if (is_file($image_root . '/' . $folder . '/' . $base . $ext)) {
                    return 'assets/images/' . $folder . '/' . rawurlencode($base . $ext);
                }
            }
        }
    }

    return 'assets/images/products/diamond-halo-engagement-ring.jpg';
}

function page_url(string $page, array $params = []): string
{
    return 'index.php?' . http_build_query(array_merge(['page' => $page], $params));
}

function local_return_url(string $candidate, string $fallback): string
{
    $candidate = trim($candidate);
    if ($candidate === '' || preg_match('/[\r\n]/', $candidate) || !preg_match('/^\/?index\.php(?:\?[A-Za-z0-9_%&=.+\-]*)?(?:#[A-Za-z0-9_-]*)?$/D', $candidate)) {
        return $fallback;
    }
    return $candidate;
}

function redirect(string $url): never
{
    header('Location: ' . $url, true, 303);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = (string) ($_POST['_csrf'] ?? '');
    if ($token === '' || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('This form expired. Return to the previous page and try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

function products(array $filters = [], int $limit = 12): array
{
    $where = ["status = 'active'"];
    $values = [];
    if (!empty($filters['q'])) {
        $where[] = '(name LIKE ? OR sku LIKE ? OR category LIKE ? OR meta LIKE ?)';
        $term = '%' . $filters['q'] . '%';
        array_push($values, $term, $term, $term, $term);
    }
    if (!empty($filters['cat'])) {
        $where[] = 'LOWER(category) = LOWER(?)';
        $values[] = $filters['cat'];
    }
    if (!empty($filters['collection'])) {
        $where[] = 'LOWER(collection_name) = LOWER(?)';
        $values[] = $filters['collection'];
    }
    if (!empty($filters['price'])) {
        $ranges = [
            'under-100000' => [null, 100000],
            '100000-250000' => [100000, 250000],
            'over-250000' => [250000, null],
        ];
        if (array_key_exists($filters['price'], $ranges)) {
            [$minimum, $maximum] = $ranges[$filters['price']];
            if ($minimum !== null) {
                $where[] = 'price >= ?';
                $values[] = $minimum;
            }
            if ($maximum !== null) {
                $where[] = 'price < ?';
                $values[] = $maximum;
            }
        }
    }

    $sorts = [
        'featured' => 'featured DESC, id DESC',
        'price-asc' => 'price ASC',
        'price-desc' => 'price DESC',
        'name' => 'name ASC',
        'newest' => 'created_at DESC',
    ];
    $sort = $sorts[$filters['sort'] ?? 'featured'] ?? $sorts['featured'];
    $limit = max(1, min(48, $limit));
    $sql = 'SELECT * FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY ' . $sort . ' LIMIT ' . $limit;
    if (isset($filters['offset'])) {
        $sql .= ' OFFSET ' . max(0, (int) $filters['offset']);
    }
    $statement = db()->prepare($sql);
    $statement->execute($values);
    return $statement->fetchAll();
}

function product_by_sku(string $sku): ?array
{
    $statement = db()->prepare("SELECT * FROM products WHERE sku = ? AND status = 'active' LIMIT 1");
    $statement->execute([$sku]);
    return $statement->fetch() ?: null;
}

function cart_items(): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) {
        return [];
    }
    $skus = array_slice(array_keys($cart), 0, 100);
    $marks = implode(',', array_fill(0, count($skus), '?'));
    $statement = db()->prepare("SELECT * FROM products WHERE sku IN ($marks) AND status = 'active'");
    $statement->execute($skus);
    $items = [];
    foreach ($statement->fetchAll() as $product) {
        if ((int) $product['stock'] < 1) {
            unset($_SESSION['cart'][$product['sku']]);
            continue;
        }
        $qty = max(1, min(99, (int) ($cart[$product['sku']] ?? 1)));
        $product['qty'] = min($qty, (int) $product['stock']);
        $product['line_total'] = (float) $product['price'] * $product['qty'];
        $items[] = $product;
    }
    return $items;
}

function cart_count(): int
{
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}

function wishlist_skus(): array
{
    $user = current_user();
    if (!$user) {
        return array_keys($_SESSION['wishlist'] ?? []);
    }
    $statement = db()->prepare('SELECT product_sku FROM wishlists WHERE user_id = ?');
    $statement->execute([(int) $user['id']]);
    return array_column($statement->fetchAll(), 'product_sku');
}

function merge_guest_wishlist(PDO $pdo, int $user_id): int
{
    $skus = array_slice(array_keys($_SESSION['wishlist'] ?? []), 0, 100);
    if (!$skus) {
        return 0;
    }
    $marks = implode(',', array_fill(0, count($skus), '?'));
    $statement = $pdo->prepare("SELECT sku FROM products WHERE sku IN ($marks)");
    $statement->execute($skus);
    $valid = array_column($statement->fetchAll(), 'sku');
    $insert = $pdo->prepare('INSERT IGNORE INTO wishlists (user_id, product_sku) VALUES (?, ?)');
    $merged = 0;
    foreach ($valid as $sku) {
        $insert->execute([$user_id, (string) $sku]);
        $merged += $insert->rowCount() > 0 ? 1 : 0;
        unset($_SESSION['wishlist'][$sku]);
    }
    if (empty($_SESSION['wishlist'])) {
        unset($_SESSION['wishlist']);
    }
    return $merged;
}

function category_list(): array
{
    return db()->query(
        "SELECT c.name, c.image, COUNT(p.sku) AS product_count
         FROM categories c LEFT JOIN products p ON p.category = c.name AND p.status = 'active'
         GROUP BY c.id ORDER BY c.sort_order, c.name"
    )->fetchAll();
}

function order_number(): string
{
    return 'AU-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(5)));
}

function return_number(): string
{
    return 'RTN-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}

/* Dummy payment rail: the flow records the chosen method and marks prepaid
   orders as settled; no gateway is contacted. */
function payment_methods(): array
{
    return [
        'upi' => ['label' => 'UPI', 'note' => 'Pay by any UPI app — GPay, PhonePe, Paytm.', 'mark' => '◈'],
        'card' => ['label' => 'Credit / debit card', 'note' => 'Visa, Mastercard, RuPay and Amex.', 'mark' => '▭'],
        'netbanking' => ['label' => 'Net banking', 'note' => 'Thirty Indian banks, settled instantly.', 'mark' => '⌂'],
        'emi' => ['label' => 'No-cost EMI', 'note' => 'Three, six or nine months on orders above ₹50,000.', 'mark' => '≡'],
        'cod' => ['label' => 'Cash on delivery', 'note' => 'Settle with the courier at the door.', 'mark' => '◐'],
    ];
}

function payment_method_label(string $method): string
{
    return payment_methods()[$method]['label'] ?? 'Cash on delivery';
}

function payment_status_label(string $status): string
{
    return match ($status) {
        'paid' => 'Paid',
        'refunded' => 'Refunded',
        'failed' => 'Payment failed',
        default => 'Payment pending',
    };
}

function return_status_label(string $status): string
{
    return match ($status) {
        'approved' => 'Approved',
        'pickup' => 'Pickup scheduled',
        'received' => 'Received at the atelier',
        'refunded' => 'Refunded',
        'rejected' => 'Not eligible',
        default => 'Requested',
    };
}

function return_reasons(): array
{
    return [
        'size' => 'Size or fit is not right',
        'different' => 'The piece differs from the description',
        'damaged' => 'Arrived damaged or flawed',
        'changed' => 'Changed my mind',
        'gift' => 'A gift that is not needed',
    ];
}

function return_resolutions(): array
{
    return ['refund' => 'Refund to the original method', 'exchange' => 'Exchange for another piece', 'credit' => 'Credit with the house'];
}
