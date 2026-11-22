<a class="link-back" href="<?= url('/admin/laporan') ?>">← Kembali ke daftar laporan</a>
<div class="dash-grid wide">
  <div class="card">
    <div class="card-head"><h2><?= e($r['kode']) ?> • <?= e($r['kategori']) ?></h2><span class="status <?= $r['urgensi'] === 'mendesak' ? 's-ditolak' : 's-baru' ?>">Urgensi <?= e($r['urgensi']) ?></span></div>
    <?php if ($r['foto_id']): ?>
      <a href="<?= media_url((int)$r['foto_id']) ?>" target="_blank"><img class="report-photo" src="<?= media_url((int)$r['foto_id']) ?>" alt="Foto laporan"></a>
    <?php else: ?><div class="report-photo ph ph-3"></div><?php endif; ?>
    <dl class="meta">
      <dt>Keterangan</dt><dd><?= nl2br(e($r['keterangan'])) ?></dd>
      <dt>Lokasi</dt><dd>RW <?= e($r['rw'] ?: '-') ?> / RT <?= e($r['rt'] ?: '-') ?><?= $r['patokan'] ? ' • ' . e($r['patokan']) : '' ?></dd>
      <dt>Koordinat GPS</dt><dd><?php if ($r['lat'] !== null): ?><?= e($r['lat']) ?>, <?= e($r['lng']) ?> (±<?= (int)$r['accuracy'] ?> m) • <a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= e($r['lat']) ?>,<?= e($r['lng']) ?>">Buka di Google Maps</a><?php else: ?>Tidak tersedia<?php endif; ?></dd>
      <dt>Waktu foto (perangkat)</dt><dd><?= $r['client_time'] ? e(tgl($r['client_time'], true) . ', ' . date('H:i:s', strtotime($r['client_time']))) . ' WIB' : '-' ?></dd>
      <dt>Waktu diterima server</dt><dd><?= e(tgl($r['server_time'], true) . ', ' . date('H:i:s', strtotime($r['server_time']))) ?> WIB</dd>
      <dt>Sumber foto</dt><dd><?= $r['sumber_foto'] === 'kamera' ? 'Kamera langsung ✓' : '⚠ Dari galeri — periksa keaslian' ?></dd>
      <dt>Kontak pelapor</dt><dd><?= e($r['kontak'] ?: 'Anonim') ?> <small class="muted">(tidak tampil di publik)</small></dd>
    </dl>
  </div>
  <div class="stack">
    <form class="card form" method="post" action="<?= url('/admin/laporan/' . $r['id']) ?>">
      <?= csrf_field() ?>
      <h2>Tindak lanjut</h2>
      <label class="field"><span>Status</span><select name="status"><?php foreach (REPORT_STATUS as $k => $l): ?><option value="<?= $k ?>" <?= $r['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Ditugaskan ke</span><input name="petugas" value="<?= e($r['petugas']) ?>" placeholder="mis. Kasi Pemerintahan" list="petugas"></label>
      <datalist id="petugas"><?php foreach (rows('SELECT jabatan FROM aparatur ORDER BY baris, urutan') as $a): ?><option value="<?= e($a['jabatan']) ?>"><?php endforeach; ?></datalist>
      <label class="field"><span>Catatan (tampil di pelacakan publik)</span><textarea name="catatan" rows="3" maxlength="255"></textarea></label>
      <button class="btn btn-primary btn-block">Simpan & Catat Riwayat</button>
    </form>
    <div class="card">
      <h2>Riwayat</h2>
      <ol class="timeline">
        <?php foreach ($logs as $l): ?><li class="done"><b><?= e(REPORT_STATUS[$l['status']] ?? $l['status']) ?></b><small><?= e(tgl($l['created_at'])) ?>, <?= date('H:i', strtotime($l['created_at'])) ?><?= $l['catatan'] ? ' — ' . e($l['catatan']) : '' ?></small></li><?php endforeach; ?>
      </ol>
    </div>
  </div>
</div>
