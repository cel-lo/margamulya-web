<div class="kpis">
  <?php foreach (['baru' => ['Laporan baru', 'red'], 'diproses' => ['Sedang diproses', 'amber'], 'selesai' => ['Selesai', ''], 'ditolak' => ['Ditolak / spam', 'muted']] as $s => [$l, $c]): ?>
    <a class="card kpi-a" href="<?= url('/admin/laporan?status=' . $s) ?>"><b class="<?= $c ?>"><?= (int)($count[$s] ?? 0) ?></b><span><?= $l ?></span></a>
  <?php endforeach; ?>
</div>
<div class="chips mb">
  <a class="chip <?= $f === '' ? 'active' : '' ?>" href="<?= url('/admin/laporan') ?>">Semua</a>
  <?php foreach (REPORT_STATUS as $k => $l): ?><a class="chip <?= $f === $k ? 'active' : '' ?>" href="<?= url('/admin/laporan?status=' . $k) ?>"><?= e($l) ?> (<?= (int)($count[$k] ?? 0) ?>)</a><?php endforeach; ?>
</div>
<div class="card">
  <?php if (!$list): ?><p class="muted">Belum ada laporan.</p><?php endif; ?>
  <?php foreach ($list as $r): ?>
    <a class="row-link" href="<?= url('/admin/laporan/' . $r['id']) ?>">
      <span class="thumb <?= $r['foto_id'] ? '' : 'ph ph-2' ?>"><?php if ($r['foto_id']): ?><img src="<?= media_url((int)$r['foto_id']) ?>" alt=""><?php endif; ?></span>
      <span class="grow"><b><?= e($r['kategori']) ?> • RW <?= e($r['rw'] ?: '-') ?>/RT <?= e($r['rt'] ?: '-') ?></b><small><?= e($r['kode']) ?> • <?= e(tgl($r['server_time'])) ?>, <?= date('H:i', strtotime($r['server_time'])) ?> • urgensi <?= e($r['urgensi']) ?><?= $r['sumber_foto'] === 'galeri' ? ' • ⚠ foto dari galeri' : '' ?></small></span>
      <?php if ($r['urgensi'] === 'mendesak'): ?><span class="status s-ditolak">Mendesak</span><?php endif; ?>
      <span class="status s-<?= e($r['status']) ?>"><?= e(REPORT_STATUS[$r['status']] ?? '') ?></span>
    </a>
  <?php endforeach; ?>
</div>
