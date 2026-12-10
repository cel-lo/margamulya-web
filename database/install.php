<?php
// Instalasi database: php database/install.php [--fresh] [--contoh]
// Membuat tabel, mengisi data awal, dan membuat akun admin dari ADMIN_EMAIL / ADMIN_PASSWORD (.env)
declare(strict_types=1);
if (PHP_SAPI !== 'cli') exit('Jalankan lewat terminal.');

require __DIR__ . '/../app/bootstrap.php';

$fresh = in_array('--fresh', $argv, true);

// Buat database bila belum ada (lokal)
$name = env('DB_NAME', 'margamulya');
try {
    db();
} catch (PDOException $e) {
    $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
    if ($ca = env('DB_SSL_CA')) $opt[PDO::MYSQL_ATTR_SSL_CA] = $ca;
    $pdo = new PDO(sprintf('mysql:host=%s;port=%s;charset=utf8mb4', env('DB_HOST', '127.0.0.1'), env('DB_PORT', '3306')),
        env('DB_USER', 'root'), env('DB_PASS', ''), $opt);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database $name dibuat.\n";
}

if ($fresh) {
    foreach (['businesses', 'throttle', 'report_logs', 'reports', 'messages', 'apbdes', 'places', 'gallery', 'agenda', 'posts', 'data_items', 'aparatur', 'media', 'users', 'settings'] as $t) {
        db()->exec("DROP TABLE IF EXISTS `$t`");
    }
    echo "Tabel lama dihapus.\n";
}

function run_sql_file(string $file): void
{
    $sql = file_get_contents($file);
    // pecah per pernyataan (file seed tidak memuat ';' di dalam string kecuali di akhir pernyataan)
    foreach (preg_split('/;\s*\n/', $sql) as $stmt) {
        $stmt = trim(preg_replace('/^--.*$/m', '', $stmt));
        if ($stmt !== '') db()->exec($stmt);
    }
}

run_sql_file(__DIR__ . '/schema.sql');
echo "Skema siap.\n";

if ((int)val('SELECT COUNT(*) FROM settings') === 0) {
    run_sql_file(__DIR__ . '/seed.sql');
    echo "Data awal Desa Marga Mulya dimasukkan.\n";
} else {
    echo "Data sudah ada, seed dilewati (pakai --fresh untuk mengulang).\n";
}

// Migrasi (database/migrate_*.sql) selalu dijalankan; tiap file aman diulang (idempoten)
$migrations = glob(__DIR__ . '/migrate_*.sql') ?: [];
sort($migrations);
foreach ($migrations as $m) {
    run_sql_file($m);
    echo 'Migrasi ' . basename($m) . " dijalankan.\n";
}

// Data contoh aparatur & batas wilayah: HANYA dengan --contoh, dan hanya mengganti baris yang masih placeholder
if (in_array('--contoh', $argv, true)) {
    run_sql_file(__DIR__ . '/update_contoh.sql');
    echo "Data contoh (aparatur & batas wilayah) diisi pada baris yang masih placeholder.\n";
}

$email = env('ADMIN_EMAIL', 'admin@margamulya.desa.id');
$pass = env('ADMIN_PASSWORD');
if (!$pass) exit("ADMIN_PASSWORD belum diatur di .env — akun admin tidak dibuat.\n");
if (!val('SELECT 1 FROM users WHERE email = ?', [$email])) {
    q('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)', ['Admin Desa', $email, password_hash($pass, PASSWORD_DEFAULT)]);
    echo "Akun admin $email dibuat.\n";
} else {
    echo "Akun admin $email sudah ada.\n";
}
echo "Selesai.\n";
