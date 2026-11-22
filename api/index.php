<?php
// Front controller: semua request (selain /assets) masuk ke sini — lokal maupun di Vercel
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
require __DIR__ . '/../app/routes.php';

header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(self), geolocation=(self)');

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if (base_path() !== '' && str_starts_with($path, base_path())) $path = substr($path, strlen(base_path())) ?: '/';

try {
    dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
} catch (PDOException $ex) {
    http_response_code(500);
    error_log('[DB] ' . $ex->getMessage());
    echo '<h1>Database belum siap</h1><p>Periksa pengaturan DB_* lalu jalankan <code>php database/install.php</code>.</p>';
} catch (Throwable $ex) {
    http_response_code(500);
    error_log('[APP] ' . $ex->getMessage());
    echo '<h1>Terjadi kesalahan</h1><p>Silakan coba lagi beberapa saat.</p>';
}
