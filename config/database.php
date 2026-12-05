<?php
declare(strict_types=1);

$localFile = __DIR__ . '/database.local.php';

$local = is_file($localFile)
    ? require $localFile
    : [];

return [
    'db_host' => getenv('AUREA_DB_HOST') ?: ($local['db_host'] ?? ''),
    'db_port' => getenv('AUREA_DB_PORT') ?: ($local['db_port'] ?? '3306'),
    'db_name' => getenv('AUREA_DB_NAME') ?: ($local['db_name'] ?? ''),
    'db_user' => getenv('AUREA_DB_USER') ?: ($local['db_user'] ?? ''),
    'db_password' => getenv('AUREA_DB_PASSWORD') ?: ($local['db_password'] ?? ''),
    'app_name' => 'Aurea',
    'staff_invite_code' => getenv('AUREA_STAFF_INVITE_CODE')
        ?: ($local['staff_invite_code'] ?? ''),
];