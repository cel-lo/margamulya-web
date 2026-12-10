<?php
$desa = 'Desa ' . setting('nama_desa', 'Marga Mulya');
$nav = $nav ?? '';
$menu = [
    'home' => ['/', 'Beranda'],
    'profil' => ['/profil', 'Profil Desa'],
    'informasi' => ['/informasi', 'Informasi Desa'],
    'umkm' => ['/umkm', 'UMKM'],
    'berita' => ['/berita', 'Berita'],
    'galeri' => ['/galeri', 'Galeri'],
    'kontak' => ['/kontak', 'Kontak'],
];
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Beranda') ?> — <?= e($desa) ?>, Kec. <?= e(setting('kecamatan')) ?></title>
  <meta name="description" content="Website resmi <?= e($desa) ?>, Kecamatan <?= e(setting('kecamatan')) ?>, Kabupaten <?= e(setting('kabupaten')) ?>, <?= e(setting('provinsi')) ?>.">
  <meta name="theme-color" content="#1F6B4F">
  <link rel="icon" href="<?= asset('img/logo.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <?php if (!empty($leaflet)): ?>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body data-page="<?= e($nav) ?>">
  <a class="skip" href="#konten">Lewati ke konten</a>

  <header class="site-header" id="header">
    <div class="topbar container">
      <a class="brand" href="<?= url('/') ?>" aria-label="Beranda <?= e($desa) ?>">
        <img src="<?= asset('img/logo.png') ?>" alt="Logo <?= e($desa) ?>" width="44" height="44">
        <span><b><?= e(strtoupper($desa)) ?></b><small>Kec. <?= e(setting('kecamatan')) ?> • Kab. <?= e(setting('kabupaten')) ?></small></span>
      </a>
      <form class="search" action="<?= url('/berita') ?>" role="search">
        <input type="search" name="q" placeholder="Cari berita, pengumuman…" aria-label="Cari">
        <button aria-label="Cari"><svg viewBox="0 0 24 24" width="18" height="18"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></button>
      </form>
      <a class="btn btn-danger btn-pill pulse" href="<?= url('/lapor') ?>"><span class="dot"></span>Lapor Darurat</a>
      <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="drawer"><span></span><span></span><span></span></button>
    </div>
    <nav class="mainnav" aria-label="Menu utama">
      <div class="container">
        <?php foreach ($menu as $k => [$href, $label]): ?>
          <a href="<?= url($href) ?>" class="<?= $nav === $k ? 'active' : '' ?>"<?= $nav === $k ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
        <span class="nav-ink" aria-hidden="true"></span>
      </div>
    </nav>
  </header>

  <div class="drawer" id="drawer" aria-hidden="true">
    <div class="drawer-panel">
      <div class="drawer-head">
        <span class="brand-mini"><img src="<?= asset('img/logo.png') ?>" alt="" width="34" height="34"><?= e(strtoupper($desa)) ?></span>
        <button class="drawer-close" id="drawerClose" aria-label="Tutup menu">✕</button>
      </div>
      <form class="search search-block" action="<?= url('/berita') ?>"><input type="search" name="q" placeholder="Cari berita, data, layanan…" aria-label="Cari"></form>
      <?php foreach ($menu as $k => [$href, $label]): ?>
        <a class="drawer-link <?= $nav === $k ? 'active' : '' ?>" href="<?= url($href) ?>"><?= e($label) ?><span>›</span></a>
      <?php endforeach; ?>
      <a class="drawer-link danger" href="<?= url('/lapor') ?>">Lapor Darurat<span>›</span></a>
      <div class="drawer-help">
        <b>Butuh bantuan layanan?</b>
        <span>Kantor Desa <?= e(setting('telepon')) ?><br><?= e(setting('jam_layanan')) ?></span>
      </div>
    </div>
  </div>

  <main id="konten">
    <?= $content ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <div class="brand brand-light">
          <img src="<?= asset('img/logo.png') ?>" alt="" width="52" height="52">
          <span><small>Pemerintah</small><b><?= e(strtoupper($desa)) ?></b></span>
        </div>
        <p><?= e(setting('alamat')) ?></p>
      </div>
      <div>
        <h4>Jelajahi</h4>
        <?php foreach ($menu as [$href, $label]): ?><a href="<?= url($href) ?>"><?= e($label) ?></a><?php endforeach; ?>
        <a href="<?= url('/lapor') ?>">Lapor Darurat</a>
      </div>
      <div>
        <h4>Hubungi Kami</h4>
        <p>Telp: <?= e(setting('telepon', '-')) ?><br>
           Email: <?= e(setting('email') ?: 'belum tersedia') ?><br>
           <?= e(setting('jam_layanan')) ?></p>
        <p class="muted-light">Darurat jiwa / kebakaran: <b>112</b></p>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container">© <?= date('Y') ?> Pemerintah <?= e($desa) ?>, Kecamatan <?= e(setting('kecamatan')) ?>, Kabupaten <?= e(setting('kabupaten')) ?> • <a href="<?= url('/admin') ?>">Masuk Admin</a></div>
    </div>
  </footer>

  <button class="to-top" id="toTop" aria-label="Kembali ke atas">↑</button>
  <?php if (!empty($leaflet)): ?>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
  <?php endif; ?>
  <script>window.MM = { base: <?= json_encode(url('')) ?>, mapsKey: <?= json_encode(env('GOOGLE_MAPS_KEY', '')) ?> };</script>
  <script src="<?= asset('js/app.js') ?>" defer></script>
  <?php foreach ($scripts ?? [] as $s): ?><script src="<?= asset('js/' . $s) ?>" defer></script><?php endforeach; ?>
</body>
</html>
