<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
date_default_timezone_set('Asia/Jakarta');

// .env lokal (di Vercel pakai Environment Variables)
if (is_file(ROOT . '/.env')) {
    foreach (file(ROOT . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line, " \t\r\n\xEF\xBB\xBF"); // juga buang BOM UTF-8
        if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) continue;
        [$k, $v] = array_map('trim', explode('=', $line, 2));
        if (getenv($k) === false) putenv($k . '=' . trim($v, "\"'"));
    }
}

function env(string $k, ?string $default = null): ?string
{
    $v = getenv($k);
    return ($v === false || $v === '') ? $default : $v;
}

// ---------- Database ----------
function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        env('DB_HOST', '127.0.0.1'), env('DB_PORT', '3306'), env('DB_NAME', 'margamulya'));
    $opt = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    if ($ca = env('DB_SSL_CA')) $opt[PDO::MYSQL_ATTR_SSL_CA] = $ca; // wajib untuk MySQL cloud (TiDB, Aiven, dll)
    $pdo = new PDO($dsn, env('DB_USER', 'root'), env('DB_PASS', ''), $opt);
    $pdo->exec("SET time_zone = '+07:00'");
    return $pdo;
}

function q(string $sql, array $p = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st;
}
function rows(string $sql, array $p = []): array { return q($sql, $p)->fetchAll(); }
function row(string $sql, array $p = []): ?array { return q($sql, $p)->fetch() ?: null; }
function val(string $sql, array $p = []): mixed { return q($sql, $p)->fetchColumn(); }

// ---------- Helper umum ----------
function e(mixed $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function setting(string $k, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (rows('SELECT k, v FROM settings') as $r) $cache[$r['k']] = $r['v'];
    }
    return $cache[$k] ?? $default;
}

function base_path(): string { return rtrim(env('BASE_PATH', ''), '/'); }
function url(string $path = '/'): string { return base_path() . $path; }
function asset(string $file): string
{
    $v = @filemtime(ROOT . '/public/assets/' . $file) ?: 1;
    return url('/assets/' . $file) . '?v=' . $v;
}
function media_url(?int $id): string { return $id ? url('/media/' . $id) : ''; }

function redirect(string $path): never
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function json_out(array $data, int $code = 200): never
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function render(string $view, array $data = [], string $layout = 'layout'): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . '/app/views/' . $view . '.php';
    $content = ob_get_clean();
    require ROOT . '/app/views/' . $layout . '.php';
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require ROOT . '/app/views/partials/' . $name . '.php';
}

const BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

function tgl(?string $dt, bool $withDay = false): string
{
    if (!$dt) return '-';
    $t = strtotime($dt);
    $s = (int)date('j', $t) . ' ' . BULAN[(int)date('n', $t)] . ' ' . date('Y', $t);
    return $withDay ? HARI[(int)date('w', $t)] . ', ' . $s : $s;
}
function bulan_singkat(string $dt): string { return strtoupper(substr(BULAN[(int)date('n', strtotime($dt))], 0, 3)); }

function num(mixed $n, int $dec = 0): string
{
    if ($n === null || $n === '') return '–';
    $n = (float)$n;
    if ($dec === 0 && floor($n) != $n) $dec = 2;
    return number_format($n, $dec, ',', '.');
}
function rupiah(mixed $n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }

// true bila salah satu nilai yang ditampilkan masih data contoh (ditandai "(contoh)")
function has_contoh(array $values): bool
{
    foreach ($values as $v) if (is_string($v) && str_contains($v, '(contoh)')) return true;
    return false;
}

// Nomor WhatsApp Indonesia → format 628xxxxxxxxx. Kosong tetap kosong; selain nomor Indonesia ditolak.
function normalize_wa(string $raw): string
{
    $s = preg_replace('/[\s\-.()]/', '', trim($raw));
    if ($s === '') return '';
    if (str_starts_with($s, '+')) $s = substr($s, 1);
    if (str_starts_with($s, '08')) $s = '62' . substr($s, 1);
    if (!preg_match('/^628\d{7,11}$/', $s)) {
        throw new RuntimeException('Nomor WhatsApp harus nomor HP Indonesia, misalnya 0812 3456 7890 atau +62 812 3456 7890.');
    }
    return $s;
}

// Tautan wa.me dengan pesan yang sudah terisi (pesan di-encode untuk URL)
function wa_link(string $wa, string $pesan): string
{
    return 'https://wa.me/' . rawurlencode($wa) . '?text=' . rawurlencode($pesan);
}

function slugify(string $s): string
{
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? substr($s, 0, 150) : 'post-' . time();
}

// Isi berita disimpan sebagai teks biasa; paragraf dipisah baris kosong (aman dari XSS)
function paragraphs(string $text): string
{
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim($text)) as $p) {
        if (trim($p) !== '') $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
    }
    return $out;
}

function client_ip(): string
{
    // header ini diisi Vercel sendiri dan tidak bisa dipalsukan pengunjung; X-Forwarded-For bisa
    $ip = $_SERVER['HTTP_X_VERCEL_FORWARDED_FOR'] ?? $_SERVER['HTTP_X_REAL_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    return trim(explode(',', $ip)[0]);
}

// Pembatas percobaan: true bila $key sudah dicatat >= $max kali dalam $minutes menit terakhir
function throttled(string $key, int $max, int $minutes): bool
{
    return (int)val('SELECT COUNT(*) FROM throttle WHERE k = ? AND created_at > (NOW() - INTERVAL ' . $minutes . ' MINUTE)',
        [hash('sha256', $key)]) >= $max;
}
function throttle_hit(string $key): void
{
    q('INSERT INTO throttle (k) VALUES (?)', [hash('sha256', $key)]);
    if (random_int(1, 50) === 1) q('DELETE FROM throttle WHERE created_at < (NOW() - INTERVAL 1 DAY)');
}
function throttle_clear(string $key): void { q('DELETE FROM throttle WHERE k = ?', [hash('sha256', $key)]); }

// Simpan upload gambar ke tabel media. Kembalikan id atau null.
function save_upload(array $file, int $maxBytes = 5_000_000): ?int
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > $maxBytes) throw new RuntimeException('Ukuran file terlalu besar (maks. ' . round($maxBytes / 1e6) . ' MB).');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        throw new RuntimeException('Format file harus JPG, PNG, atau WEBP.');
    }
    $data = file_get_contents($file['tmp_name']);
    $st = db()->prepare('INSERT INTO media (mime, size, data) VALUES (?, ?, ?)');
    $st->bindValue(1, $mime);
    $st->bindValue(2, strlen($data), PDO::PARAM_INT);
    $st->bindValue(3, $data, PDO::PARAM_LOB);
    $st->execute();
    return (int)db()->lastInsertId();
}

// Ambil data_items per section → [grp => [items]]
function data_section(string $section): array
{
    $out = [];
    foreach (rows('SELECT d.* FROM data_items d JOIN (SELECT grp, MIN(id) AS first_id FROM data_items WHERE section = ? GROUP BY grp) g ON g.grp = d.grp WHERE d.section = ? ORDER BY g.first_id, d.urutan, d.id', [$section, $section]) as $r) {
        $out[$r['grp']][] = $r;
    }
    return $out;
}

function item_value(array $items, string $label): ?float
{
    foreach ($items as $i) if ($i['label'] === $label) return $i['value'] === null ? null : (float)$i['value'];
    return null;
}

// ---------- Auth (cookie bertanda tangan, tanpa session file → cocok untuk serverless) ----------
function app_secret(): string
{
    $s = env('APP_SECRET');
    if (!$s) {
        // kunci cadangan hanya untuk laptop (APP_ENV=local); di server lain wajib APP_SECRET agar cookie admin tidak bisa dipalsukan
        if (env('APP_ENV') !== 'local') throw new RuntimeException('APP_SECRET belum diatur.');
        $s = 'dev-secret-ganti-di-produksi';
    }
    return $s;
}

function sign(string $payload): string { return hash_hmac('sha256', $payload, app_secret()); }

// Tanda tangan cookie ikut memakai hash kata sandi: ganti kata sandi = semua cookie lama langsung tidak berlaku
function auth_sig(string $payload, string $passwordHash): string { return sign($payload . '|' . $passwordHash); }

function login_user(array $user): void
{
    $payload = base64_encode(json_encode(['uid' => (int)$user['id'], 'exp' => time() + 8 * 3600]));
    setcookie('mm_auth', $payload . '.' . auth_sig($payload, $user['password_hash']), [
        'expires' => time() + 8 * 3600, 'path' => '/', 'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
        'samesite' => 'Lax',
    ]);
}

function logout_user(): void { setcookie('mm_auth', '', ['expires' => time() - 3600, 'path' => '/']); }

function current_user(): ?array
{
    static $user = false;
    if ($user !== false) return $user;
    $user = null;
    $c = $_COOKIE['mm_auth'] ?? '';
    if (!str_contains($c, '.')) return null;
    [$payload, $sig] = explode('.', $c, 2);
    $d = json_decode((string)base64_decode($payload, true), true);
    if (!is_array($d) || !is_int($d['uid'] ?? null) || ($d['exp'] ?? 0) < time()) return null;
    $u = row('SELECT id, name, email, password_hash FROM users WHERE id = ?', [$d['uid']]);
    if (!$u || !hash_equals(auth_sig($payload, $u['password_hash']), $sig)) return null;
    unset($u['password_hash']);
    $user = $u;
    return $user;
}

function require_admin(): array
{
    $u = current_user();
    if (!$u) redirect('/admin/login');
    return $u;
}

function csrf_token(): string
{
    $u = current_user();
    $seed = $u ? 'u' . $u['id'] . ($_COOKIE['mm_auth'] ?? '') : 'guest' . date('Y-m-d');
    return substr(sign('csrf|' . $seed), 0, 40);
}
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function check_csrf(): void
{
    if (!hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? ''))) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.');
    }
}

// Batasi spam laporan: maks $max laporan per IP dalam $minutes menit
function report_rate_limited(int $max, int $minutes): bool
{
    $n = (int)val('SELECT COUNT(*) FROM reports WHERE ip_hash = ? AND server_time > (NOW() - INTERVAL ' . $minutes . ' MINUTE)',
        [hash('sha256', client_ip())]);
    return $n >= $max;
}
