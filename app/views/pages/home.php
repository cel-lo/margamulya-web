<?php
$leaflet = true;
$desa = setting('nama_desa');
$pctL = $pctP = null;
$L = item_value($penduduk, 'Laki-laki'); $P = item_value($penduduk, 'Perempuan');
if ($L && $P) { $pctL = round($L / ($L + $P) * 100); $pctP = 100 - $pctL; }
$shortcuts = [
    ['/profil', 'Profil Desa', 'M4 20V9l8-5 8 5v11h-5v-6H9v6z'],
    ['/informasi', 'Informasi & Data', 'M5 20V10M12 20V4M19 20v-7'],
    ['/berita', 'Berita', 'M5 5h11v14H6a1 1 0 01-1-1zM16 9h3v9a1 1 0 01-1 1h-2M8 9h5M8 13h5'],
    ['/umkm', 'UMKM Desa', 'M4 9l1.5-5h13L20 9M4 9h16M4 9v11h16V9M9 20v-6h6v6'],
    ['/informasi#peta', 'Peta Desa', 'M9 4L3 6v14l6-2 6 2 6-2V4l-6 2zM9 4v14M15 6v14'],
    ['/lapor', 'Lapor Darurat', 'M12 4l9 16H3zM12 10v4M12 17v.01'],
];
?>
<section class="hero">
  <div class="blob b1" aria-hidden="true"></div><div class="blob b2" aria-hidden="true"></div><div class="blob b3" aria-hidden="true"></div>
  <div class="container hero-grid">
    <div class="hero-id" data-reveal>
      <div class="logo-ring"><img src="<?= asset('img/logo.png') ?>" alt="Logo Desa <?= e($desa) ?>" width="104" height="104"></div>
      <h1>DESA <?= e(strtoupper($desa)) ?></h1>
      <p><?= e(setting('tagline')) ?><br>Provinsi <?= e(setting('provinsi')) ?></p>
      <div class="hero-btns">
        <a class="btn btn-light" href="<?= url('/profil') ?>">Profil Desa</a>
        <a class="btn btn-glass" href="<?= url('/informasi') ?>">Data Desa</a>
        <a class="btn btn-glass" href="<?= url('/kontak') ?>">Layanan</a>
      </div>
    </div>
    <div class="slider" data-reveal style="--i:1" aria-roledescription="carousel">
      <?php foreach ($slides as $k => $s): ?>
        <a class="slide <?= $k === 0 ? 'is-active' : '' ?> <?= $s['cover_id'] ? '' : 'ph ph-' . ($k % 4) ?>" href="<?= url('/berita/' . $s['slug']) ?>">
          <?php if ($s['cover_id']): ?><img src="<?= media_url((int)$s['cover_id']) ?>" alt=""><?php endif; ?>
          <span class="slide-cap"><small><?= e(tgl($s['published_at'])) ?></small><?= e($s['title']) ?></span>
        </a>
      <?php endforeach; ?>
      <?php if (count($slides) > 1): ?>
        <button type="button" class="slide-nav prev" aria-label="Slide sebelumnya"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <button type="button" class="slide-nav next" aria-label="Slide berikutnya"><svg viewBox="0 0 24 24" width="20" height="20"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
      <?php endif; ?>
      <div class="dots"><?php foreach ($slides as $k => $s): ?><button type="button" class="<?= $k === 0 ? 'is-active' : '' ?>" aria-label="Slide <?= $k + 1 ?>"></button><?php endforeach; ?></div>
    </div>
  </div>

  <div class="container">
    <div class="glass-panel" data-reveal style="--i:2">
      <form class="glass-search" action="<?= url('/berita') ?>" role="search">
        <label class="glass-input">
          <svg viewBox="0 0 24 24" width="18" height="18"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
          <input type="search" name="q" placeholder="Cari layanan, berita, pengumuman, atau data desa…" aria-label="Cari">
        </label>
        <button class="btn btn-primary">Cari</button>
        <a class="btn btn-danger pulse" href="<?= url('/lapor') ?>"><span class="dot"></span>Lapor Darurat</a>
      </form>
      <div class="tags"><span>Populer:</span>
        <a href="<?= url('/berita?kategori=pengumuman') ?>">Pengumuman</a>
        <a href="<?= url('/informasi#apbdes') ?>">APBDes</a>
        <a href="<?= url('/informasi#kependudukan') ?>">Data Penduduk</a>
        <a href="<?= url('/informasi#peta') ?>">Peta Desa</a>
      </div>
      <div class="tiles">
        <?php foreach ($shortcuts as $k => [$href, $label, $icon]): ?>
          <a class="tile <?= $href === '/lapor' ? 'tile-danger' : '' ?>" href="<?= url($href) ?>" style="--i:<?= $k ?>">
            <span class="tile-ic"><svg viewBox="0 0 24 24" width="22" height="22"><path d="<?= $icon ?>" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <?= e($label) ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<div class="sheet-ticker">
<div class="ticker" aria-label="Sekilas info">
  <span class="ticker-badge">Sekilas Info</span>
  <div class="ticker-track"><div class="ticker-move">
    <?php $tick = [setting('ticker')]; if ($pengumuman) $tick[] = 'Pengumuman: ' . $pengumuman['title']; foreach ($agenda as $a) $tick[] = 'Agenda ' . tgl($a['tanggal']) . ': ' . $a['judul']; ?>
    <?php for ($r = 0; $r < 2; $r++): foreach ($tick as $t): ?><span><?= e($t) ?></span><?php endforeach; endfor; ?>
  </div></div>
</div>
</div>

<section class="section potensi-section" id="potensi" aria-labelledby="potensiJudul">
  <div class="container">
    <div class="section-head" data-reveal>
      <div><span class="eyebrow">Kekuatan desa pesisir</span><h2 id="potensiJudul">Potensi Desa</h2></div>
      <a class="link-arrow" href="<?= url('/informasi') ?>">Data lengkap</a>
    </div>
    <div class="potensi-grid">
      <?php foreach ($potensi as $k => $pc): ?>
        <a class="card potensi-card" href="<?= url($pc['href']) ?>" data-reveal style="--i:<?= $k ?>">
          <span class="potensi-media <?= $pc['media_id'] ? '' : 'ph ph-' . ($k % 4) ?>">
            <?php if ($pc['media_id']): ?><img src="<?= media_url($pc['media_id']) ?>" alt="<?= e($pc['foto_judul']) ?>" loading="lazy"><?php endif; ?>
          </span>
          <span class="potensi-body">
            <h3><?= e($pc['judul']) ?></h3>
            <?php if ($pc['teks'] !== ''): ?><p><?= e($pc['teks']) ?></p><?php endif; ?>
            <span class="link-arrow">Selengkapnya</span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
    <?php partial('contoh_note', ['values' => array_column($potensi, 'teks')]); ?>
  </div>
</section>

<section class="section pt-0">
  <div class="container">
    <?php if ($agenda): $a0 = $agenda[0]; ?>
    <div class="card agenda-strip" data-reveal>
      <div class="date-chip big"><b><?= date('d', strtotime($a0['tanggal'])) ?></b><span><?= bulan_singkat($a0['tanggal']) ?></span></div>
      <div><span class="eyebrow">Agenda terdekat</span><strong><?= e($a0['judul']) ?></strong><small><?= e(tgl($a0['tanggal'], true) . ' • ' . $a0['waktu'] . ' • ' . $a0['lokasi']) ?></small></div>
      <a href="<?= url('/berita') ?>" class="link-arrow">Semua agenda</a>
    </div>
    <?php endif; ?>

    <div class="section-head" data-reveal>
      <h2>Berita & Artikel</h2>
      <a class="link-arrow" href="<?= url('/berita') ?>">Lihat semua</a>
    </div>
    <div class="grid-3">
      <?php foreach ($posts as $i => $p) partial('post_card', ['p' => $p, 'i' => $i]); ?>
    </div>
  </div>
</section>

<section class="section pt-0" id="aparatur" aria-labelledby="aparaturJudul">
  <div class="container">
    <div class="section-head" data-reveal>
      <div><span class="eyebrow">Pemerintahan desa</span><h2 id="aparaturJudul">Aparatur Desa</h2></div>
      <a class="link-arrow" href="<?= url('/profil#struktur') ?>">Struktur lengkap</a>
    </div>
    <div class="aparatur-grid">
      <?php foreach ($aparatur as $k => $a): ?>
        <div class="card person" data-reveal style="--i:<?= $k ?>">
          <?php partial('avatar', ['foto' => $a['foto_id']]); ?>
          <strong><?= e($a['nama']) ?></strong>
          <span class="role"><?= e($a['jabatan']) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
    <?php partial('contoh_note', ['values' => array_column($aparatur, 'nama')]); ?>
  </div>
</section>

<section class="section stats-band">
  <div class="container">
    <div class="center-head" data-reveal>
      <span class="eyebrow">Data kependudukan</span>
      <h2>Desa <?= e($desa) ?> dalam Angka</h2>
    </div>
    <div class="rings">
      <div class="ring" data-reveal style="--i:0"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52"/><circle class="ring-fg" cx="60" cy="60" r="52" style="--p:100"/></svg><b data-count="<?= (int)setting('penduduk_total') ?>">0</b><span>Jiwa</span></div>
      <div class="ring" data-reveal style="--i:1"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52"/><circle class="ring-fg" cx="60" cy="60" r="52" style="--p:<?= (int)$pctL ?>"/></svg><b><span data-count="<?= (int)$pctL ?>">0</span>%</b><span>Laki-laki</span></div>
      <div class="ring" data-reveal style="--i:2"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52"/><circle class="ring-fg alt" cx="60" cy="60" r="52" style="--p:<?= (int)$pctP ?>"/></svg><b><span data-count="<?= (int)$pctP ?>">0</span>%</b><span>Perempuan</span></div>
      <div class="ring" data-reveal style="--i:3"><svg viewBox="0 0 120 120"><circle cx="60" cy="60" r="52"/><circle class="ring-fg dark" cx="60" cy="60" r="52" style="--p:100"/></svg><b><span data-count="<?= (int)setting('rw') ?>">0</span> / <span data-count="<?= (int)setting('rt') ?>">0</span></b><span>RW / RT</span></div>
    </div>
    <p class="center-link"><a class="btn btn-outline" href="<?= url('/informasi') ?>">Lihat data lengkap →</a></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head" data-reveal><h2>Galeri Desa</h2><a class="link-arrow" href="<?= url('/galeri') ?>">Semua album</a></div>
    <div class="mosaic">
      <?php foreach ($galeri as $k => $g): ?>
        <a class="mosaic-item <?= $g['media_id'] ? '' : 'ph ph-' . ($k % 4) ?>" href="<?= url('/galeri') ?>" data-reveal style="--i:<?= $k ?>">
          <?php if ($g['media_id']): ?><img src="<?= media_url((int)$g['media_id']) ?>" alt="" loading="lazy"><?php endif; ?>
          <span><?= e($g['judul']) ?><small><?= e($g['album']) ?></small></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section pt-0" id="peta">
  <div class="container">
    <div class="section-head" data-reveal><h2>Peta Desa</h2><span class="muted"><?= $laporan_aktif ?> laporan warga sedang ditangani</span></div>
    <?php partial('map'); ?>
  </div>
</section>

<section class="section pt-0">
  <div class="container apbdes-band card" data-reveal>
    <div class="apbdes-label"><span>Transparansi</span><b>APBDes <?= e($apbdes[0]['tahun'] ?? date('Y')) ?></b><a class="btn btn-light btn-sm" href="<?= url('/informasi#apbdes') ?>">Lihat detail</a></div>
    <?php foreach ($apbdes as $a): $pct = $a['anggaran'] > 0 ? round($a['realisasi'] / $a['anggaran'] * 100) : 0; ?>
      <div class="apbdes-item">
        <h4><?= e($a['jenis']) ?></h4>
        <div class="apbdes-row">
          <div><small>Anggaran</small><?= rupiah($a['anggaran']) ?><small>Realisasi</small><?= rupiah($a['realisasi']) ?></div>
          <div class="donut" style="--p:<?= $pct ?>"><span data-count="<?= $pct ?>">0</span>%</div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
