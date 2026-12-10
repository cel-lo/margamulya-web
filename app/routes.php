<?php
declare(strict_types=1);

// Router sederhana: dispatch berdasarkan path & method
function dispatch(string $method, string $path): void
{
    $path = '/' . trim($path, '/');

    if (str_starts_with($path, '/admin')) {
        require ROOT . '/app/admin.php';
        admin_dispatch($method, $path);
        return;
    }

    switch (true) {
        case $path === '/':                 page_home(); return;
        case $path === '/profil':           page_profil(); return;
        case $path === '/informasi':        page_informasi(); return;
        case $path === '/berita':           page_berita(); return;
        case (bool)preg_match('#^/berita/([a-z0-9-]+)$#', $path, $m): page_artikel($m[1]); return;
        case $path === '/galeri':           page_galeri(); return;
        case $path === '/umkm':             page_umkm(); return;
        case $path === '/kontak':           $method === 'POST' ? kontak_kirim() : page_kontak(); return;
        case $path === '/lapor':            $method === 'POST' ? lapor_kirim() : page_lapor(); return;
        case (bool)preg_match('#^/media/(\d+)$#', $path, $m): serve_media((int)$m[1]); return;
        case $path === '/api/peta':         api_peta(); return;
        case $path === '/cari':             redirect('/berita?q=' . urlencode($_GET['q'] ?? ''));
    }
    not_found();
}

function not_found(): void
{
    http_response_code(404);
    render('pages/404', ['title' => 'Halaman tidak ditemukan']);
}

// ---------- Halaman publik ----------
function page_home(): void
{
    render('pages/home', [
        'title' => 'Beranda',
        'nav' => 'home',
        'slides' => rows("SELECT * FROM posts WHERE status='terbit' ORDER BY published_at DESC LIMIT 3"),
        'posts' => rows("SELECT * FROM posts WHERE status='terbit' AND category <> 'pengumuman' ORDER BY published_at DESC LIMIT 6"),
        'pengumuman' => row("SELECT * FROM posts WHERE status='terbit' AND category='pengumuman' ORDER BY published_at DESC LIMIT 1"),
        'agenda' => rows('SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal LIMIT 4'),
        'aparatur' => rows('SELECT * FROM aparatur ORDER BY baris, urutan, id LIMIT 4'),
        'potensi' => potensi_cards(),
        'galeri' => rows("SELECT * FROM gallery WHERE tipe='foto' ORDER BY id DESC LIMIT 5"),
        'penduduk' => data_section('C')['penduduk'] ?? [],
        'apbdes' => rows('SELECT * FROM apbdes WHERE tahun = (SELECT MAX(tahun) FROM apbdes) ORDER BY id'),
        'laporan_aktif' => (int)val("SELECT COUNT(*) FROM reports WHERE status IN ('diverifikasi','diproses')"),
    ]);
}

// Kartu "Potensi Desa": foto = foto galeri terbaru yang judulnya memuat kata kunci; teks dari settings (CMS)
const POTENSI_CARDS = [
    ['Pesisir & Pantai', '/informasi#wisata', 'potensi_pantai', 'Pantai'],
    ['Tambak & Empang', '/informasi#pertanian', 'potensi_tambak', 'Tambak'],
    ['Olahan Hasil Laut', '/umkm', 'potensi_olahan', 'Hasil Laut'],
    ['UMKM Warga', '/umkm', 'potensi_umkm', 'UMKM'],
];

function potensi_cards(): array
{
    $out = [];
    foreach (POTENSI_CARDS as [$judul, $href, $key, $kata]) {
        $foto = row("SELECT media_id, judul FROM gallery WHERE tipe = 'foto' AND media_id IS NOT NULL AND judul LIKE ? ORDER BY id DESC LIMIT 1", ['%' . $kata . '%']);
        $out[] = ['judul' => $judul, 'href' => $href, 'teks' => setting($key), 'kata' => $kata,
            'media_id' => $foto ? (int)$foto['media_id'] : null, 'foto_judul' => $foto['judul'] ?? ''];
    }
    return $out;
}

function page_profil(): void
{
    render('pages/profil', [
        'title' => 'Profil Desa',
        'nav' => 'profil',
        'aparatur' => rows('SELECT * FROM aparatur ORDER BY baris, urutan, id'),
        'geo' => data_section('A'),
    ]);
}

function page_informasi(): void
{
    $d = [];
    foreach (str_split('ABCDEFGHIJKLM') as $s) $d[$s] = data_section($s);
    render('pages/informasi', [
        'title' => 'Informasi Desa',
        'nav' => 'informasi',
        'd' => $d,
        'apbdes' => rows('SELECT * FROM apbdes WHERE tahun = (SELECT MAX(tahun) FROM apbdes) ORDER BY id'),
    ]);
}

function page_berita(): void
{
    $kat = in_array($_GET['kategori'] ?? '', ['berita', 'pengumuman', 'laporan'], true) ? $_GET['kategori'] : '';
    $qq = trim((string)($_GET['q'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));
    $per = 6;
    $where = "status='terbit'";
    $p = [];
    if ($kat) { $where .= ' AND category = ?'; $p[] = $kat; }
    if ($qq !== '') { $where .= ' AND (title LIKE ? OR body LIKE ?)'; $p[] = "%$qq%"; $p[] = "%$qq%"; }
    $total = (int)val("SELECT COUNT(*) FROM posts WHERE $where", $p);
    $offset = ($page - 1) * $per;
    render('pages/berita', [
        'title' => 'Berita & Pengumuman',
        'nav' => 'berita',
        'posts' => rows("SELECT * FROM posts WHERE $where ORDER BY published_at DESC LIMIT $per OFFSET $offset", $p),
        'kat' => $kat, 'q' => $qq, 'page' => $page, 'pages' => max(1, (int)ceil($total / $per)), 'total' => $total,
        'agenda' => rows('SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal LIMIT 4'),
        'pengumuman' => row("SELECT * FROM posts WHERE status='terbit' AND category='pengumuman' ORDER BY published_at DESC LIMIT 1"),
    ]);
}

function page_artikel(string $slug): void
{
    $post = row("SELECT * FROM posts WHERE slug = ? AND status='terbit'", [$slug]);
    if (!$post) { not_found(); return; }
    q('UPDATE posts SET views = views + 1 WHERE id = ?', [$post['id']]);
    render('pages/artikel', [
        'title' => $post['title'],
        'nav' => 'berita',
        'post' => $post,
        'terkait' => rows("SELECT * FROM posts WHERE status='terbit' AND id <> ? ORDER BY published_at DESC LIMIT 3", [$post['id']]),
        'agenda' => rows('SELECT * FROM agenda WHERE tanggal >= CURDATE() ORDER BY tanggal LIMIT 4'),
    ]);
}

function page_galeri(): void
{
    $album = trim((string)($_GET['album'] ?? ''));
    $items = $album !== ''
        ? rows('SELECT * FROM gallery WHERE album = ? ORDER BY id DESC', [$album])
        : rows('SELECT * FROM gallery ORDER BY id DESC');
    render('pages/galeri', [
        'title' => 'Galeri',
        'nav' => 'galeri',
        'items' => $items,
        'album' => $album,
        'albums' => array_column(rows('SELECT DISTINCT album FROM gallery ORDER BY album'), 'album'),
    ]);
}

const UMKM_KATEGORI = ['Olahan hasil laut', 'Hasil tambak', 'Makanan & minuman', 'Kerajinan', 'Dagang & jasa'];

function page_umkm(): void
{
    $kat = in_array($_GET['kategori'] ?? '', UMKM_KATEGORI, true) ? $_GET['kategori'] : '';
    render('pages/umkm', [
        'title' => 'UMKM Desa',
        'nav' => 'umkm',
        'kat' => $kat,
        'items' => $kat !== ''
            ? rows("SELECT * FROM businesses WHERE status='terbit' AND kategori = ? ORDER BY urutan, id", [$kat])
            : rows("SELECT * FROM businesses WHERE status='terbit' ORDER BY urutan, id"),
        'jumlah' => array_column(rows("SELECT kategori, COUNT(*) n FROM businesses WHERE status='terbit' GROUP BY kategori"), 'n', 'kategori'),
    ]);
}

function page_kontak(string $ok = '', string $err = ''): void
{
    render('pages/kontak', ['title' => 'Kontak', 'nav' => 'kontak', 'ok' => $ok ?: ($_GET['ok'] ?? ''), 'err' => $err]);
}

function kontak_kirim(): void
{
    check_csrf();
    $nama = trim((string)($_POST['nama'] ?? ''));
    $isi = trim((string)($_POST['isi'] ?? ''));
    if ($nama === '' || mb_strlen($isi) < 10) { page_kontak('', 'Nama wajib diisi dan pesan minimal 10 karakter.'); return; }
    if (throttled('kontak:' . client_ip(), 5, 30)) { page_kontak('', 'Terlalu banyak pesan dari perangkat ini. Coba lagi 30 menit lagi.'); return; }
    throttle_hit('kontak:' . client_ip());
    $kat = in_array($_POST['kategori'] ?? '', ['Pertanyaan', 'Saran', 'Pengaduan'], true) ? $_POST['kategori'] : 'Pertanyaan';
    q('INSERT INTO messages (nama, kontak, kategori, isi) VALUES (?, ?, ?, ?)', [
        mb_substr($nama, 0, 120), mb_substr(trim((string)($_POST['kontak'] ?? '')), 0, 120), $kat, mb_substr($isi, 0, 3000),
    ]);
    redirect('/kontak?ok=1#form');
}

function page_lapor(): void
{
    $kode = mb_substr(strtoupper(trim((string)($_GET['kode'] ?? ''))), 0, 20);
    $lacak = null; $logs = []; $balasan = '';
    if ($kode !== '') {
        // hanya kolom publik: kontak, ip_hash, keterangan, koordinat, dan foto tidak pernah diambil di sini
        $lacak = row('SELECT id, kode, kategori, rw, rt, status, petugas, catatan, server_time FROM reports WHERE kode = ?', [$kode]);
        if ($lacak) {
            $logs = rows('SELECT id, status, catatan, created_at FROM report_logs WHERE report_id = ? ORDER BY id', [$lacak['id']]);
            // balasan desa: catatan terakhir di laporan, atau catatan riwayat terakhir selain log otomatis pertama
            $balasan = trim((string)$lacak['catatan']);
            if ($balasan === '') {
                foreach (array_reverse(array_slice($logs, 1)) as $l) if (trim($l['catatan']) !== '') { $balasan = trim($l['catatan']); break; }
            }
            unset($lacak['id'], $lacak['catatan']);
        }
    }
    render('pages/lapor', [
        'title' => 'Lapor Darurat',
        'nav' => 'lapor',
        'kode' => $kode, 'lacak' => $lacak, 'logs' => $logs, 'balasan' => $balasan,
        'terbaru' => rows("SELECT kategori, rw, rt, status, server_time FROM reports WHERE status <> 'ditolak' ORDER BY server_time DESC LIMIT 4"),
    ]);
}

const KATEGORI_LAPOR = ['Lampu jalan mati', 'Jalan rusak / berlubang', 'Banjir / genangan', 'Pohon tumbang', 'Sampah menumpuk', 'Lainnya'];

function lapor_kirim(): void
{
    check_csrf();
    if (report_rate_limited(5, 30)) json_out(['ok' => false, 'error' => 'Terlalu banyak laporan dari perangkat ini. Coba lagi 30 menit lagi.'], 429);

    $kat = in_array($_POST['kategori'] ?? '', KATEGORI_LAPOR, true) ? $_POST['kategori'] : null;
    $ket = trim((string)($_POST['keterangan'] ?? ''));
    if (!$kat) json_out(['ok' => false, 'error' => 'Pilih kategori laporan.'], 422);
    if (mb_strlen($ket) < 5) json_out(['ok' => false, 'error' => 'Keterangan minimal 5 karakter.'], 422);
    if (empty($_POST['setuju'])) json_out(['ok' => false, 'error' => 'Centang persetujuan penggunaan foto & lokasi.'], 422);

    $lat = is_numeric($_POST['lat'] ?? null) ? (float)$_POST['lat'] : null;
    $lng = is_numeric($_POST['lng'] ?? null) ? (float)$_POST['lng'] : null;
    if ($lat !== null && ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180)) { $lat = $lng = null; }

    try {
        $fotoId = isset($_FILES['foto']) ? save_upload($_FILES['foto'], 4_000_000) : null;
    } catch (RuntimeException $ex) {
        json_out(['ok' => false, 'error' => $ex->getMessage()], 422);
    }
    if (!$fotoId) json_out(['ok' => false, 'error' => 'Foto bukti wajib dilampirkan.'], 422);

    $clientTime = null;
    if (!empty($_POST['client_time']) && ($t = strtotime((string)$_POST['client_time'])) !== false) {
        $clientTime = date('Y-m-d H:i:s', $t);
    }
    $urg = in_array($_POST['urgensi'] ?? '', ['rendah', 'sedang', 'mendesak'], true) ? $_POST['urgensi'] : 'sedang';

    // kode lacak acak (bukan nomor urut) supaya status laporan orang lain tidak bisa ditebak satu per satu
    $abc = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    do {
        $kode = 'MM-' . date('ym') . '-';
        for ($i = 0; $i < 6; $i++) $kode .= $abc[random_int(0, strlen($abc) - 1)];
    } while (val('SELECT 1 FROM reports WHERE kode = ?', [$kode]));

    q('INSERT INTO reports (kode, kategori, keterangan, urgensi, lat, lng, accuracy, rw, rt, patokan, kontak, foto_id, sumber_foto, client_time, ip_hash)
       VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
        $kode, $kat, mb_substr($ket, 0, 2000), $urg, $lat, $lng,
        is_numeric($_POST['accuracy'] ?? null) ? (int)$_POST['accuracy'] : null,
        substr(preg_replace('/\D/', '', (string)($_POST['rw'] ?? '')), 0, 3),
        substr(preg_replace('/\D/', '', (string)($_POST['rt'] ?? '')), 0, 3),
        mb_substr(trim((string)($_POST['patokan'] ?? '')), 0, 160),
        mb_substr(trim((string)($_POST['kontak'] ?? '')), 0, 120),
        $fotoId,
        ($_POST['sumber'] ?? '') === 'kamera' ? 'kamera' : 'galeri',
        $clientTime,
        hash('sha256', client_ip()),
    ]);
    q("INSERT INTO report_logs (report_id, status, catatan) VALUES (?, 'baru', 'Laporan diterima sistem')", [(int)db()->lastInsertId()]);
    json_out(['ok' => true, 'kode' => $kode]);
}

function serve_media(int $id): void
{
    // Foto laporan hanya untuk admin, kecuali sudah diverifikasi
    $report = row('SELECT status FROM reports WHERE foto_id = ?', [$id]);
    if ($report && !current_user() && in_array($report['status'], ['baru', 'ditolak'], true)) { http_response_code(403); exit; }
    $m = row('SELECT mime, data FROM media WHERE id = ?', [$id]);
    if (!$m) { http_response_code(404); exit; }
    header('Content-Type: ' . $m['mime']);
    header('Cache-Control: public, max-age=86400');
    header('X-Content-Type-Options: nosniff');
    echo $m['data'];
}

function api_peta(): void
{
    json_out([
        'center' => ['lat' => (float)setting('lat'), 'lng' => (float)setting('lng')],
        'places' => rows('SELECT nama, jenis, lat, lng FROM places'),
        'laporan' => rows("SELECT kategori, status, lat, lng, rw, rt FROM reports WHERE status IN ('diverifikasi','diproses','selesai') AND lat IS NOT NULL ORDER BY server_time DESC LIMIT 50"),
    ]);
}
