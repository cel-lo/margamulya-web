<?php
declare(strict_types=1);

// Konfigurasi CRUD generik: [label, tipe, wajib, opsi]
function admin_resources(): array
{
    return [
        'berita' => [
            'table' => 'posts', 'title' => 'Berita & Pengumuman', 'order' => 'published_at DESC',
            'list' => ['title' => 'Judul', 'category' => 'Kategori', 'status' => 'Status', 'published_at' => 'Tanggal'],
            'fields' => [
                'title' => ['Judul', 'text', true],
                'category' => ['Kategori', 'select', true, ['berita' => 'Berita Desa', 'pengumuman' => 'Pengumuman', 'laporan' => 'Laporan']],
                'excerpt' => ['Ringkasan (tampil di kartu)', 'textarea', false],
                'body' => ['Isi (pisahkan paragraf dengan baris kosong)', 'textarea-lg', true],
                'cover_id' => ['Gambar sampul', 'image', false],
                'status' => ['Status', 'select', true, ['terbit' => 'Terbit', 'draf' => 'Draf']],
                'published_at' => ['Tanggal terbit', 'datetime', true],
            ],
            'slug_from' => 'title',
        ],
        'agenda' => [
            'table' => 'agenda', 'title' => 'Agenda', 'order' => 'tanggal DESC',
            'list' => ['judul' => 'Kegiatan', 'tanggal' => 'Tanggal', 'waktu' => 'Waktu', 'lokasi' => 'Lokasi'],
            'fields' => ['judul' => ['Nama kegiatan', 'text', true], 'tanggal' => ['Tanggal', 'date', true], 'waktu' => ['Waktu', 'text', false], 'lokasi' => ['Lokasi', 'text', false]],
        ],
        'galeri' => [
            'table' => 'gallery', 'title' => 'Galeri', 'order' => 'id DESC',
            'list' => ['judul' => 'Judul', 'album' => 'Album', 'tipe' => 'Tipe'],
            'fields' => [
                'judul' => ['Judul', 'text', true], 'album' => ['Album', 'text', true],
                'tipe' => ['Tipe', 'select', true, ['foto' => 'Foto', 'video' => 'Video (YouTube)']],
                'media_id' => ['Foto', 'image', false], 'video_url' => ['Tautan YouTube (khusus video)', 'url', false],
            ],
        ],
        'aparatur' => [
            'table' => 'aparatur', 'title' => 'Aparatur Desa', 'order' => 'baris, urutan, id',
            'list' => ['nama' => 'Nama', 'jabatan' => 'Jabatan', 'baris' => 'Baris bagan', 'urutan' => 'Urutan'],
            'fields' => [
                'nama' => ['Nama', 'text', true], 'jabatan' => ['Jabatan', 'text', true],
                'baris' => ['Baris di bagan struktur (1 = paling atas)', 'number', true], 'urutan' => ['Urutan dalam baris', 'number', true],
                'foto_id' => ['Foto (opsional — kosongkan untuk ikon siluet)', 'image', false],
            ],
        ],
        'umkm' => [
            'table' => 'businesses', 'title' => 'UMKM', 'order' => 'urutan, id',
            'list' => ['nama_usaha' => 'Nama usaha', 'pemilik' => 'Pemilik', 'kategori' => 'Kategori', 'harga' => 'Harga', 'status' => 'Status', 'is_sample' => 'Contoh?'],
            'fields' => [
                'nama_usaha' => ['Nama usaha', 'text', true, 'max' => 120],
                'pemilik' => ['Nama pemilik / kelompok', 'text', true, 'max' => 100],
                'kategori' => ['Kategori', 'select', true, array_combine(UMKM_KATEGORI, UMKM_KATEGORI)],
                'produk' => ['Produk utama', 'text', true, 'max' => 120],
                'deskripsi' => ['Deskripsi singkat', 'textarea', false, 'max' => 500],
                'harga' => ['Harga (Rp, angka saja tanpa titik)', 'rupiah', true],
                'satuan' => ['Satuan harga (mis. per kg, per bungkus 250 g)', 'text', false, 'max' => 40],
                'whatsapp' => ['Nomor WhatsApp penjual (08xx atau +628xx; kosongkan bila belum ada)', 'wa', false],
                'alamat' => ['Alamat / lokasi usaha', 'text', false, 'max' => 160],
                'foto_id' => ['Foto produk', 'image', false],
                'status' => ['Status', 'select', true, ['terbit' => 'Terbit', 'draf' => 'Draf']],
                'is_sample' => ['Data contoh (tombol WhatsApp diganti "Nomor contoh")', 'checkbox', false],
                'urutan' => ['Urutan tampil (angka kecil tampil lebih dulu)', 'number', false],
            ],
        ],
        'apbdes' => [
            'table' => 'apbdes', 'title' => 'APBDes', 'order' => 'tahun DESC, id',
            'list' => ['tahun' => 'Tahun', 'jenis' => 'Jenis', 'anggaran' => 'Anggaran', 'realisasi' => 'Realisasi', 'is_sample' => 'Contoh?'],
            'fields' => [
                'tahun' => ['Tahun', 'number', true], 'jenis' => ['Jenis', 'select', true, ['Pendapatan' => 'Pendapatan', 'Belanja' => 'Belanja', 'Pembiayaan' => 'Pembiayaan']],
                'anggaran' => ['Anggaran (Rp)', 'number', true], 'realisasi' => ['Realisasi (Rp)', 'number', true], 'is_sample' => ['Masih angka contoh', 'checkbox', false],
            ],
        ],
        'tempat' => [
            'table' => 'places', 'title' => 'Titik Peta', 'order' => 'id',
            'list' => ['nama' => 'Nama', 'jenis' => 'Jenis', 'lat' => 'Lat', 'lng' => 'Lng'],
            'fields' => [
                'nama' => ['Nama tempat', 'text', true],
                'jenis' => ['Jenis', 'select', true, ['kantor' => 'Kantor', 'fasilitas' => 'Fasilitas', 'sekolah' => 'Sekolah', 'wisata' => 'Wisata']],
                'lat' => ['Latitude', 'number', true], 'lng' => ['Longitude', 'number', true],
            ],
        ],
    ];
}

const SETTING_FIELDS = [
    'nama_desa' => ['Nama desa', 'text'], 'kecamatan' => ['Kecamatan', 'text'], 'kabupaten' => ['Kabupaten', 'text'], 'provinsi' => ['Provinsi', 'text'],
    'kode_wilayah' => ['Kode wilayah Kemendagri', 'text'], 'kode_pos' => ['Kode pos', 'text'], 'tagline' => ['Tagline', 'text'],
    'alamat' => ['Alamat kantor desa', 'text'], 'telepon' => ['Telepon / WhatsApp', 'text'], 'email' => ['Email', 'text'], 'jam_layanan' => ['Jam layanan', 'text'],
    'lat' => ['Latitude kantor desa', 'text'], 'lng' => ['Longitude kantor desa', 'text'], 'luas_km2' => ['Luas wilayah (km²)', 'text'],
    'penduduk_total' => ['Jumlah penduduk', 'text'], 'penduduk_sumber' => ['Sumber data penduduk', 'text'], 'rw' => ['Jumlah RW', 'text'], 'rt' => ['Jumlah RT', 'text'],
    'ticker' => ['Teks berjalan (sekilas info)', 'text'], 'sejarah' => ['Sejarah desa', 'textarea-lg'], 'visi' => ['Visi', 'textarea'],
    'misi' => ['Misi (satu baris = satu misi)', 'textarea'], 'data_catatan' => ['Catatan data', 'text'],
    'potensi_pantai' => ['Potensi Desa: teks kartu "Pesisir & Pantai"', 'text'], 'potensi_tambak' => ['Potensi Desa: teks kartu "Tambak & Empang"', 'text'],
    'potensi_olahan' => ['Potensi Desa: teks kartu "Olahan Hasil Laut" (tulis "(contoh)" bila belum resmi)', 'text'], 'potensi_umkm' => ['Potensi Desa: teks kartu "UMKM Warga"', 'text'],
];

const REPORT_STATUS = ['baru' => 'Baru', 'diverifikasi' => 'Diverifikasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak / spam'];

function admin_render(string $view, array $data = []): void { render('admin/' . $view, $data, 'admin/layout'); }

function admin_dispatch(string $method, string $path): void
{
    $sub = trim(substr($path, strlen('/admin')), '/');
    if ($sub === 'login') { $method === 'POST' ? admin_login_post() : admin_render_login(); return; }
    if ($sub === 'logout') { logout_user(); redirect('/admin/login'); }

    $user = require_admin();
    if ($method === 'POST') check_csrf();
    $parts = $sub === '' ? [] : explode('/', $sub);
    $res = admin_resources();

    switch ($parts[0] ?? '') {
        case '': admin_dashboard($user); return;
        case 'data': $method === 'POST' ? admin_data_save() : admin_data(); return;
        case 'profil': $method === 'POST' ? admin_settings_save() : admin_render('settings', ['title' => 'Profil & Pengaturan', 'nav' => 'profil']); return;
        case 'akun': admin_akun($method, $user); return;
        case 'pesan': admin_pesan($method, $parts); return;
        case 'laporan': admin_laporan($method, $parts); return;
    }
    if (isset($res[$parts[0]])) { admin_crud($parts[0], $res[$parts[0]], $method, array_slice($parts, 1)); return; }
    not_found();
}

function admin_render_login(string $err = ''): void
{
    if (current_user()) redirect('/admin');
    render('admin/login', ['title' => 'Masuk Admin', 'err' => $err], 'admin/blank');
}

function admin_login_post(): void
{
    check_csrf();
    $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
    $kIp = 'login-ip:' . client_ip(); $kEmail = 'login-email:' . $email;
    // tahan tebak-tebakan kata sandi: maks 10 gagal per IP dan 5 gagal per email dalam 15 menit
    if (throttled($kIp, 10, 15) || throttled($kEmail, 5, 15)) {
        admin_render_login('Terlalu banyak percobaan masuk. Coba lagi 15 menit lagi.');
        return;
    }
    $u = row('SELECT * FROM users WHERE email = ?', [$email]);
    if (!$u || !password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
        throttle_hit($kIp); throttle_hit($kEmail);
        usleep(400000);
        admin_render_login('Email atau kata sandi salah.');
        return;
    }
    throttle_clear($kEmail);
    login_user($u);
    redirect('/admin');
}

function admin_dashboard(array $user): void
{
    admin_render('dashboard', [
        'title' => 'Dashboard', 'nav' => 'dashboard', 'user' => $user,
        'stat' => [
            'berita' => (int)val("SELECT COUNT(*) FROM posts"),
            'galeri' => (int)val('SELECT COUNT(*) FROM gallery'),
            'pesan' => (int)val('SELECT COUNT(*) FROM messages WHERE is_read = 0'),
            'laporan_baru' => (int)val("SELECT COUNT(*) FROM reports WHERE status = 'baru'"),
            'laporan_proses' => (int)val("SELECT COUNT(*) FROM reports WHERE status IN ('diverifikasi','diproses')"),
            'sampel' => (int)val('SELECT COUNT(*) FROM data_items WHERE is_sample = 1'),
        ],
        'laporan' => rows('SELECT * FROM reports ORDER BY server_time DESC LIMIT 5'),
        'pesan' => rows('SELECT * FROM messages ORDER BY created_at DESC LIMIT 4'),
        'posts' => rows('SELECT id, title, category, status, published_at FROM posts ORDER BY published_at DESC LIMIT 5'),
    ]);
}

// ---------- CRUD generik ----------
function admin_crud(string $key, array $cfg, string $method, array $rest): void
{
    $t = $cfg['table'];
    $id = isset($rest[0]) && ctype_digit($rest[0]) ? (int)$rest[0] : null;

    if ($method === 'POST' && $id && ($rest[1] ?? '') === 'hapus') {
        foreach ($cfg['fields'] as $f => $def) {
            if ($def[1] === 'image' && ($mid = val("SELECT `$f` FROM `$t` WHERE id = ?", [$id]))) q('DELETE FROM media WHERE id = ?', [$mid]);
        }
        q("DELETE FROM `$t` WHERE id = ?", [$id]);
        redirect("/admin/$key?ok=hapus");
    }

    if (($rest[0] ?? '') === 'baru' || $id) {
        $item = $id ? row("SELECT * FROM `$t` WHERE id = ?", [$id]) : [];
        if ($id && !$item) { not_found(); return; }
        $err = '';
        if ($method === 'POST') {
            try {
                admin_crud_save($cfg, $id, $item);
                redirect("/admin/$key?ok=simpan");
            } catch (RuntimeException $ex) {
                $err = $ex->getMessage();
                $item = array_merge($item, $_POST);
            }
        }
        admin_render('form', ['title' => ($id ? 'Ubah ' : 'Tambah ') . $cfg['title'], 'nav' => $key, 'cfg' => $cfg, 'key' => $key, 'item' => $item, 'id' => $id, 'err' => $err]);
        return;
    }

    $qq = trim((string)($_GET['q'] ?? ''));
    $firstCol = array_key_first($cfg['list']);
    $list = $qq !== ''
        ? rows("SELECT * FROM `$t` WHERE `$firstCol` LIKE ? ORDER BY {$cfg['order']} LIMIT 200", ["%$qq%"])
        : rows("SELECT * FROM `$t` ORDER BY {$cfg['order']} LIMIT 200");
    admin_render('list', ['title' => $cfg['title'], 'nav' => $key, 'cfg' => $cfg, 'key' => $key, 'list' => $list, 'q' => $qq]);
}

function admin_crud_save(array $cfg, ?int $id, array $old): void
{
    $data = [];
    foreach ($cfg['fields'] as $f => [$label, $type, $req]) {
        if ($type === 'image') {
            $mid = save_upload($_FILES[$f] ?? []);
            if ($mid) {
                if (!empty($old[$f])) q('DELETE FROM media WHERE id = ?', [$old[$f]]);
                $data[$f] = $mid;
            } elseif (!empty($_POST[$f . '_hapus']) && !empty($old[$f])) {
                q('DELETE FROM media WHERE id = ?', [$old[$f]]);
                $data[$f] = null;
            }
            continue;
        }
        $v = $type === 'checkbox' ? (empty($_POST[$f]) ? 0 : 1) : trim((string)($_POST[$f] ?? ''));
        if ($req && $v === '') throw new RuntimeException("Kolom \"$label\" wajib diisi.");
        if ($type === 'number' && !$req && $v === '') continue; // kolom angka opsional: pakai nilai bawaan database
        if (isset($cfg['fields'][$f]['max']) && mb_strlen((string)$v) > $cfg['fields'][$f]['max']) {
            throw new RuntimeException("Kolom \"$label\" maksimal {$cfg['fields'][$f]['max']} karakter.");
        }
        if ($type === 'wa') $v = normalize_wa((string)$v);
        if ($type === 'rupiah') {
            $v = str_replace(' ', '', (string)$v);
            if (preg_match('/^\d{1,3}(\.\d{3})+$/', $v)) $v = str_replace('.', '', $v); // titik pemisah ribuan: 15.000
            if (!ctype_digit($v) || strlen($v) > 12) throw new RuntimeException("Kolom \"$label\" harus angka rupiah utuh, misalnya 25000.");
        }
        if ($type === 'number' && $v !== '' && !is_numeric($v)) throw new RuntimeException("Kolom \"$label\" harus berupa angka.");
        if ($type === 'select' && !isset($cfg['fields'][$f][3][$v])) throw new RuntimeException("Pilihan \"$label\" tidak valid.");
        if ($type === 'datetime') $v = str_replace('T', ' ', $v);
        if ($type === 'url' && $v !== '' && !filter_var($v, FILTER_VALIDATE_URL)) throw new RuntimeException("Tautan \"$label\" tidak valid.");
        $data[$f] = $v;
    }
    if (!empty($cfg['slug_from']) && !$id) {
        $base = slugify($data[$cfg['slug_from']]);
        $slug = $base; $n = 2;
        while (val("SELECT 1 FROM `{$cfg['table']}` WHERE slug = ?", [$slug])) $slug = $base . '-' . $n++;
        $data['slug'] = $slug;
    }
    $cols = array_keys($data);
    if ($id) {
        q("UPDATE `{$cfg['table']}` SET " . implode(', ', array_map(fn($c) => "`$c` = ?", $cols)) . ' WHERE id = ?', [...array_values($data), $id]);
    } else {
        q("INSERT INTO `{$cfg['table']}` (`" . implode('`, `', $cols) . '`) VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($data));
    }
}

// ---------- Data desa (A–E) ----------
function admin_data(): void
{
    $sec = in_array($_GET['s'] ?? 'A', str_split('ABCDEFGHIJKLM'), true) ? ($_GET['s'] ?? 'A') : 'A';
    admin_render('data', ['title' => 'Data Desa', 'nav' => 'data', 'sec' => $sec, 'groups' => data_section($sec)]);
}

function admin_data_save(): void
{
    $sec = in_array($_POST['s'] ?? '', str_split('ABCDEFGHIJKLM'), true) ? $_POST['s'] : 'A';
    foreach ((array)($_POST['items'] ?? []) as $id => $it) {
        if (!ctype_digit((string)$id)) continue;
        if (!empty($it['hapus'])) { q('DELETE FROM data_items WHERE id = ? AND section = ?', [$id, $sec]); continue; }
        $v = trim((string)($it['value'] ?? ''));
        q('UPDATE data_items SET label = ?, value = ?, text_value = ?, unit = ?, is_sample = ? WHERE id = ? AND section = ?', [
            mb_substr(trim((string)$it['label']), 0, 120), is_numeric($v) ? $v : null,
            ($t = trim((string)($it['text_value'] ?? ''))) !== '' ? mb_substr($t, 0, 200) : null,
            mb_substr(trim((string)($it['unit'] ?? '')), 0, 30), empty($it['is_sample']) ? 0 : 1, $id, $sec,
        ]);
    }
    $n = $_POST['new'] ?? [];
    if (!empty($n['grp']) && !empty($n['label'])) {
        $v = trim((string)($n['value'] ?? ''));
        q('INSERT INTO data_items (section, grp, label, value, text_value, unit, is_sample, urutan) VALUES (?,?,?,?,?,?,?,?)', [
            $sec, mb_substr(trim($n['grp']), 0, 60), mb_substr(trim($n['label']), 0, 120), is_numeric($v) ? $v : null,
            trim((string)($n['text_value'] ?? '')) ?: null, mb_substr(trim((string)($n['unit'] ?? '')), 0, 30), empty($n['is_sample']) ? 0 : 1,
            (int)val('SELECT COALESCE(MAX(urutan),0)+1 FROM data_items WHERE section = ? AND grp = ?', [$sec, trim($n['grp'])]),
        ]);
    }
    redirect('/admin/data?s=' . $sec . '&ok=simpan');
}

function admin_settings_save(): void
{
    foreach (SETTING_FIELDS as $k => $def) {
        if (!array_key_exists($k, $_POST)) continue;
        q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, trim((string)$_POST[$k])]);
    }
    redirect('/admin/profil?ok=simpan');
}

function admin_akun(string $method, array $user): void
{
    $msg = ''; $err = '';
    if ($method === 'POST') {
        $u = row('SELECT * FROM users WHERE id = ?', [$user['id']]);
        $new = (string)($_POST['baru'] ?? '');
        if (!password_verify((string)($_POST['lama'] ?? ''), $u['password_hash'])) $err = 'Kata sandi lama salah.';
        elseif (strlen($new) < 10) $err = 'Kata sandi baru minimal 10 karakter.';
        elseif ($new !== ($_POST['ulang'] ?? '')) $err = 'Konfirmasi kata sandi tidak sama.';
        else {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            q('UPDATE users SET password_hash = ? WHERE id = ?', [$hash, $user['id']]);
            login_user(['id' => $user['id'], 'password_hash' => $hash]); // cookie lain (perangkat lain) otomatis keluar
            redirect('/admin/akun?ok=1');
        }
    } elseif (!empty($_GET['ok'])) {
        $msg = 'Kata sandi berhasil diganti. Perangkat lain yang masih masuk otomatis dikeluarkan.';
    }
    admin_render('akun', ['title' => 'Akun Saya', 'nav' => 'akun', 'user' => $user, 'msg' => $msg, 'err' => $err]);
}

function admin_pesan(string $method, array $parts): void
{
    $id = isset($parts[1]) && ctype_digit($parts[1]) ? (int)$parts[1] : 0;
    if ($method === 'POST' && $id) {
        ($parts[2] ?? '') === 'hapus' ? q('DELETE FROM messages WHERE id = ?', [$id]) : q('UPDATE messages SET is_read = 1 WHERE id = ?', [$id]);
        redirect('/admin/pesan');
    }
    admin_render('pesan', ['title' => 'Pesan Masuk', 'nav' => 'pesan', 'list' => rows('SELECT * FROM messages ORDER BY is_read, created_at DESC LIMIT 200')]);
}

function admin_laporan(string $method, array $parts): void
{
    $id = isset($parts[1]) && ctype_digit($parts[1]) ? (int)$parts[1] : 0;
    if ($id) {
        $r = row('SELECT * FROM reports WHERE id = ?', [$id]);
        if (!$r) { not_found(); return; }
        $err = ''; $old = [];
        if ($method === 'POST') {
            $st = isset(REPORT_STATUS[$_POST['status'] ?? '']) ? $_POST['status'] : $r['status'];
            $petugas = trim((string)($_POST['petugas'] ?? ''));
            $cat = trim((string)($_POST['catatan'] ?? ''));
            $berubah = $st !== $r['status'];
            $old = ['status' => $st, 'petugas' => $petugas, 'catatan' => $cat];
            // catatan disimpan di report_logs.catatan VARCHAR(255): tolak, jangan dipotong diam-diam
            if (mb_strlen($cat) > 255) $err = 'Balasan untuk warga maksimal 255 karakter (sekarang ' . mb_strlen($cat) . ').';
            elseif (mb_strlen($petugas) > 80) $err = 'Nama petugas maksimal 80 karakter.';
            elseif ($berubah && $petugas === '') $err = 'Isi nama petugas yang menangani sebelum mengubah status.';
            elseif ($berubah && in_array($st, ['selesai', 'ditolak'], true) && mb_strlen($cat) < 10) {
                $err = 'Status "' . REPORT_STATUS[$st] . '" wajib disertai balasan untuk warga, minimal 10 karakter.';
            }
            if ($err === '') {
                // balasan lama tidak ditimpa bila kolom balasan dikosongkan
                q('UPDATE reports SET status = ?, petugas = ?, catatan = IF(? = \'\', catatan, ?) WHERE id = ?', [$st, $petugas, $cat, $cat, $id]);
                if ($berubah || $cat !== '') q('INSERT INTO report_logs (report_id, status, catatan) VALUES (?,?,?)', [$id, $st, $cat]);
                redirect("/admin/laporan/$id?ok=simpan");
            }
        }
        admin_render('laporan_detail', ['title' => 'Laporan ' . $r['kode'], 'nav' => 'laporan', 'r' => $r, 'err' => $err, 'old' => $old,
            'logs' => rows('SELECT * FROM report_logs WHERE report_id = ? ORDER BY id', [$id])]);
        return;
    }
    $f = isset(REPORT_STATUS[$_GET['status'] ?? '']) ? $_GET['status'] : '';
    admin_render('laporan', [
        'title' => 'Laporan Warga', 'nav' => 'laporan', 'f' => $f,
        'list' => $f ? rows('SELECT * FROM reports WHERE status = ? ORDER BY server_time DESC LIMIT 200', [$f]) : rows('SELECT * FROM reports ORDER BY server_time DESC LIMIT 200'),
        'count' => array_column(rows('SELECT status, COUNT(*) n FROM reports GROUP BY status'), 'n', 'status'),
    ]);
}
