<div class="card side-card" data-reveal>
  <h3>Agenda Kegiatan</h3>
  <?php if (!$agenda): ?><p class="muted">Belum ada agenda terdekat.</p><?php endif; ?>
  <?php foreach ($agenda as $a): ?>
    <div class="agenda-item">
      <div class="date-chip"><b><?= date('d', strtotime($a['tanggal'])) ?></b><span><?= bulan_singkat($a['tanggal']) ?></span></div>
      <div><strong><?= e($a['judul']) ?></strong><small><?= e(trim($a['waktu'] . ' • ' . $a['lokasi'], ' •')) ?></small></div>
    </div>
  <?php endforeach; ?>
</div>
