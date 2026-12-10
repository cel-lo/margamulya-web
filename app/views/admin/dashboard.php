<?php $st = ['baru' => 'Baru', 'diverifikasi' => 'Diverifikasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak']; ?>
<p class="muted">Selamat datang kembali, <?= e($user['name']) ?>.</p>
<div class="kpis">
  <a class="card kpi-a" href="<?= url('/admin/laporan?status=baru') ?>"><b class="red"><?= $stat['laporan_baru'] ?></b><span>Laporan baru</span></a>
  <a class="card kpi-a" href="<?= url('/admin/laporan') ?>"><b class="amber"><?= $stat['laporan_proses'] ?></b><span>Laporan sedang ditangani</span></a>
  <a class="card kpi-a" href="<?= url('/admin/berita') ?>"><b><?= $stat['berita'] ?></b><span>Berita & pengumuman</span></a>
  <a class="card kpi-a" href="<?= url('/admin/pesan') ?>"><b><?= $stat['pesan'] ?></b><span>Pesan belum dibaca</span></a>
</div>
<?php if ($stat['sampel'] > 0): ?>
<?php endif; ?>
<div class="dash-grid">
  <div class="card">
    <div class="card-head"><h2>Laporan Warga Terbaru</h2><a class="link-arrow" href="<?= url('/admin/laporan') ?>">Semua</a></div>
    <?php foreach ($laporan as $r): ?>
      <a class="row-link" href="<?= url('/admin/laporan/' . $r['id']) ?>">
        <span class="thumb <?= $r['foto_id'] ? '' : 'ph ph-2' ?>"><?php if ($r['foto_id']): ?><img src="<?= media_url((int)$r['foto_id']) ?>" alt=""><?php endif; ?></span>
        <span class="grow"><b><?= e($r['kategori']) ?> • RW <?= e($r['rw'] ?: '-') ?>/RT <?= e($r['rt'] ?: '-') ?></b><small><?= e($r['kode']) ?> • <?= e(tgl($r['server_time'])) ?>, <?= date('H:i', strtotime($r['server_time'])) ?> • urgensi <?= e($r['urgensi']) ?></small></span>
        <span class="status s-<?= e($r['status']) ?>"><?= e($st[$r['status']] ?? '') ?></span>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="card">
    <div class="card-head"><h2>Pesan Masuk</h2><a class="link-arrow" href="<?= url('/admin/pesan') ?>">Semua</a></div>
    <?php foreach ($pesan as $m): ?>
      <div class="msg <?= $m['is_read'] ? '' : 'unread' ?>"><b><?= e($m['nama']) ?> • <?= e($m['kategori']) ?></b><p><?= e(mb_strimwidth($m['isi'], 0, 110, '…')) ?></p></div>
    <?php endforeach; ?>
  </div>
</div>
<div class="card">
  <div class="card-head"><h2>Berita Terbaru</h2><a class="btn btn-primary btn-sm" href="<?= url('/admin/berita/baru') ?>">+ Tambah Berita</a></div>
  <div class="table-wrap"><table class="table left"><thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>
    <?php foreach ($posts as $p): ?><tr><td><a href="<?= url('/admin/berita/' . $p['id']) ?>"><?= e($p['title']) ?></a></td><td><?= e(ucfirst($p['category'])) ?></td><td><span class="status <?= $p['status'] === 'terbit' ? 's-selesai' : 's-baru' ?>"><?= e(ucfirst($p['status'])) ?></span></td><td><?= e(tgl($p['published_at'])) ?></td></tr><?php endforeach; ?>
  </tbody></table></div>
</div>
