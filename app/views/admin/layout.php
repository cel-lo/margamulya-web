<?php
$menu = [
    'dashboard' => ['/admin', 'Dashboard'], 'profil' => ['/admin/profil', 'Profil & Pengaturan'], 'data' => ['/admin/data', 'Data Desa'],
    'aparatur' => ['/admin/aparatur', 'Aparatur Desa'], 'berita' => ['/admin/berita', 'Berita & Pengumuman'], 'agenda' => ['/admin/agenda', 'Agenda'],
    'galeri' => ['/admin/galeri', 'Galeri'], 'umkm' => ['/admin/umkm', 'UMKM'], 'apbdes' => ['/admin/apbdes', 'APBDes'], 'tempat' => ['/admin/tempat', 'Titik Peta'],
    'laporan' => ['/admin/laporan', 'Laporan Warga'], 'pesan' => ['/admin/pesan', 'Pesan Masuk'], 'akun' => ['/admin/akun', 'Akun Saya'],
];
$badge = ['laporan' => (int)val("SELECT COUNT(*) FROM reports WHERE status='baru'"), 'pesan' => (int)val('SELECT COUNT(*) FROM messages WHERE is_read=0')];
$u = current_user();
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> — CMS Desa <?= e(setting('nama_desa')) ?></title>
  <meta name="robots" content="noindex">
  <link rel="icon" href="<?= asset('img/logo.png') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin">
  <aside class="sidebar" id="sidebar">
    <a class="side-brand" href="<?= url('/admin') ?>"><img src="<?= asset('img/logo.png') ?>" alt="" width="40" height="40"><span>CMS Desa<br><?= e(setting('nama_desa')) ?></span></a>
    <small class="side-label">Menu utama</small>
    <nav>
      <?php foreach ($menu as $k => [$href, $label]): ?>
        <a href="<?= url($href) ?>" class="<?= ($nav ?? '') === $k ? 'active' : '' ?>"><?= e($label) ?><?php if (!empty($badge[$k])): ?><b class="nbadge"><?= $badge[$k] ?></b><?php endif; ?></a>
      <?php endforeach; ?>
    </nav>
    <a class="side-out" href="<?= url('/') ?>" target="_blank">↗ Lihat website</a>
    <a class="side-out" href="<?= url('/admin/logout') ?>">↩ Keluar</a>
  </aside>
  <div class="admin-main">
    <header class="admin-top">
      <button class="burger admin-burger" type="button" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Menu"><span></span><span></span><span></span></button>
      <h1><?= e($title) ?></h1>
      <span class="who"><span class="who-av"><?= e(mb_substr($u['name'] ?? 'A', 0, 1)) ?></span><?= e($u['name'] ?? '') ?></span>
    </header>
    <?php if (!empty($_GET['ok'])): ?><div class="alert ok toast"><?= $_GET['ok'] === 'hapus' ? 'Data dihapus.' : 'Perubahan tersimpan.' ?></div><?php endif; ?>
    <div class="admin-content"><?= $content ?></div>
  </div>
  <script>
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
    setTimeout(() => document.querySelector('.toast')?.classList.add('hide'), 2600);
  </script>
</body>
</html>
