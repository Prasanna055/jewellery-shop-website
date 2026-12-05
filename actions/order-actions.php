<?php
declare(strict_types=1);

/**
 * Guest order tracking: the order number and the email used on the order must
 * both match before any order data is returned.
 */
function find_order_for_tracking(string $number, string $email): ?array
{
    $number = strtoupper(trim($number));
    $email = strtolower(trim($email));
    if ($number === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }
    $statement = db()->prepare('SELECT * FROM orders WHERE order_number = ? AND email = ? LIMIT 1');
    $statement->execute([$number, $email]);
    return $statement->fetch() ?: null;
}

function order_items_for(int $order_id): array
{
    $statement = db()->prepare('SELECT * FROM order_items WHERE order_id = ?');
    $statement->execute([$order_id]);
    return $statement->fetchAll();
}

function order_progress_index(string $status): int
{
    return match ($status) {
        'placed' => 0,
        'paid' => 1,
        'processing' => 1,
        'shipped' => 2,
        'delivered' => 3,
        'cancelled' => -1,
        default => -1,
    };
}

/* Deterministic demo courier record: the same order number always resolves to
   the same partner, waybill and promised date. */
function order_courier_details(array $order): array
{
    $partners = [
        ['Blue Dart Express', 'Insured priority'],
        ['Delhivery Shield', 'Insured ground'],
        ['DTDC Secure', 'Insured express'],
        ['Aurea atelier courier', 'Hand delivery'],
    ];
    $seed = (int) sprintf('%u', crc32((string) $order['order_number']));
    $partner = $partners[$seed % count($partners)];
    $waybill = strtoupper(base_convert((string) ($seed + (int) $order['id']), 10, 36));
    $waybill = 'AUR' . str_pad($waybill, 10, '0', STR_PAD_LEFT);

    $placed = strtotime((string) $order['created_at']);
    return [
        'partner' => $partner[0],
        'service' => $partner[1],
        'waybill' => $waybill,
        'eta' => date('d F Y', strtotime('+5 days', $placed)),
        'return_by' => date('d F Y', strtotime('+15 days', $placed)),
        'seed' => $seed,
    ];
}

/* Each stage is dated from the order's creation so the demo reads like a real
   parcel record. Future stages are returned as pending. */
function order_tracking_events(array $order): array
{
    $courier = order_courier_details($order);
    $progress = order_progress_index((string) $order['status']);
    $cancelled = $order['status'] === 'cancelled';
    $placed = strtotime((string) $order['created_at']);
    $stages = [
        ['Order recorded', 'Order number ' . $order['order_number'] . ' issued; delivery address confirmed by email.', 0, strtotime('+2 hours', $placed)],
        ['At the atelier', 'Stone, setting and stock checked by hand before wrapping.', 1, strtotime('+2 days', $placed)],
        ['With the courier', 'Sealed, insured and handed to ' . $courier['partner'] . ' under ' . $courier['waybill'] . '.', 2, strtotime('+4 days', $placed)],
        ['Delivered', 'Signed for at the door, with the numbered atelier record inside.', 3, strtotime('+5 days', $placed)],
    ];

    $events = [];
    foreach ($stages as [$title, $copy, $stage, $timestamp]) {
        $done = !$cancelled && $progress >= $stage;
        $events[] = [
            'title' => $title,
            'copy' => $copy,
            'date' => $done ? date('d M Y · h:i A', $timestamp) : 'Expected ' . date('d M Y', $timestamp),
            'state' => $done ? ($progress === $stage ? 'current' : 'done') : 'pending',
        ];
    }
    if ($cancelled) {
        $events = [[
            'title' => 'Order cancelled',
            'copy' => 'The order was cancelled and no parcel will travel. Any captured amount is refunded in full.',
            'date' => date('d M Y · h:i A', $placed),
            'state' => 'done',
        ]];
    }
    return $events;
}
