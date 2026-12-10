<?php
$desa = setting('nama_desa');
partial('banner', ['judul' => 'UMKM Desa ' . $desa, 'crumb' => 'UMKM', 'desk' => 'Produk usaha warga: olahan hasil laut, hasil tambak, dan kerajinan. Pesan langsung ke penjual lewat WhatsApp.']);
$adaContoh = (bool)array_filter($items, fn($b) => (int)$b['is_sample'] === 1);
?>
<section class="section">
  <div class="container">
    <nav class="chips umkm-chips" aria-label="Filter kategori" data-reveal>
      <a class="chip <?= $kat === '' ? 'active' : '' ?>" href="<?= url('/umkm') ?>"<?= $kat === '' ? ' aria-current="page"' : '' ?>>Semua (<?= array_sum($jumlah) ?>)</a>
      <?php foreach (UMKM_KATEGORI as $k): if (empty($jumlah[$k])) continue; ?>
        <a class="chip <?= $kat === $k ? 'active' : '' ?>" href="<?= url('/umkm?kategori=' . rawurlencode($k)) ?>"<?= $kat === $k ? ' aria-current="page"' : '' ?>><?= e($k) ?> (<?= (int)$jumlah[$k] ?>)</a>
      <?php endforeach; ?>
    </nav>

    <?php if ($adaContoh): ?>
      <p class="note umkm-note">Usaha bertanda “(contoh)” adalah data contoh yang menunggu data resmi dari pelaku UMKM desa, jadi belum bisa dipesan.</p>
    <?php endif; ?>

    <?php if (!$items): ?>
      <div class="card empty-state umkm-empty" data-reveal>
        <svg viewBox="0 0 24 24" width="44" height="44" aria-hidden="true"><path d="M4 9l1.5-5h13L20 9M4 9h16M4 9v11h16V9M9 20v-6h6v6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
        <h2><?= $kat !== '' ? 'Belum ada usaha di kategori ini' : 'Direktori UMKM sedang disiapkan' ?></h2>
        <p class="muted">Punya usaha di Desa <?= e($desa) ?> dan ingin produknya tampil di sini? Hubungi kantor desa.</p>
        <div class="hero-btns">
          <?php if ($kat !== ''): ?><a class="btn btn-soft" href="<?= url('/umkm') ?>">Lihat semua UMKM</a><?php endif; ?>
          <a class="btn btn-primary" href="<?= url('/kontak') ?>">Daftarkan usaha</a>
        </div>
      </div>
    <?php else: ?>
      <div class="umkm-grid">
        <?php foreach ($items as $i => $b):
          $contoh = (int)$b['is_sample'] === 1;
          $pesan = 'Halo ' . $b['pemilik'] . ', saya ingin membeli ' . $b['produk'] . ' dari ' . $b['nama_usaha'] . ' (dilihat di website Desa ' . $desa . '). Apakah masih tersedia?';
        ?>
          <article class="card umkm-card" data-reveal style="--i:<?= $i % 6 ?>">
            <div class="umkm-media <?= $b['foto_id'] ? '' : 'ph ph-' . ($b['id'] % 4) ?>">
              <?php if ($b['foto_id']): ?><img src="<?= media_url((int)$b['foto_id']) ?>" alt="Foto produk <?= e($b['produk']) ?>" loading="lazy"><?php endif; ?>
              <span class="badge"><?= e($b['kategori']) ?></span>
            </div>
            <div class="umkm-body">
              <h3><?= e($b['nama_usaha']) ?></h3>
              <p class="umkm-owner">oleh <?= e($b['pemilik']) ?></p>
              <p class="umkm-product"><?= e($b['produk']) ?></p>
              <?php if ($b['deskripsi'] !== ''): ?><p class="umkm-desc"><?= e($b['deskripsi']) ?></p><?php endif; ?>
              <p class="umkm-price"><b><?= rupiah($b['harga']) ?></b><?php if ($b['satuan'] !== ''): ?> <span><?= e($b['satuan']) ?></span><?php endif; ?></p>
              <?php if ($b['alamat'] !== ''): ?><p class="umkm-addr"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0119 9.5C19 14.8 12 21 12 21zM12 12a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" fill="none" stroke="currentColor" stroke-width="1.8"/></svg><?= e($b['alamat']) ?></p><?php endif; ?>
              <?php if ($b['whatsapp'] !== ''): ?>
                <a class="btn btn-wa btn-block" href="<?= e(wa_link($b['whatsapp'], $pesan)) ?>" target="_blank" rel="noopener">Beli via WhatsApp</a>
              <?php else: ?>
                <button type="button" class="btn btn-wa btn-block" disabled aria-disabled="true"><?= $contoh ? 'Nomor contoh' : 'Kontak belum tersedia' ?></button>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
