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
    <?php $selSt = $old['status'] ?? $r['status']; ?>
    <form class="card form" id="tlForm" method="post" action="<?= url('/admin/laporan/' . $r['id']) ?>" data-status-awal="<?= e($r['status']) ?>">
      <?= csrf_field() ?>
      <h2>Tindak lanjut</h2>
      <?php if (!empty($err)): ?><div class="alert err" role="alert"><?= e($err) ?></div><?php endif; ?>
      <label class="field"><span>Status</span><select name="status" id="tlStatus"><?php foreach (REPORT_STATUS as $k => $l): ?><option value="<?= $k ?>" <?= $selSt === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></label>
      <label class="field"><span>Petugas yang menangani <em id="tlPetugasReq" class="req-hint" hidden>wajib bila status diubah</em></span><input name="petugas" id="tlPetugas" maxlength="80" value="<?= e($old['petugas'] ?? $r['petugas']) ?>" placeholder="mis. Kasi Pemerintahan" list="petugas"></label>
      <datalist id="petugas"><?php foreach (rows('SELECT jabatan FROM aparatur ORDER BY baris, urutan') as $a): ?><option value="<?= e($a['jabatan']) ?>"><?php endforeach; ?></datalist>
      <label class="field"><span>Balasan untuk warga (tampil di halaman Lacak Laporan) <em id="tlCatReq" class="req-hint" hidden>wajib, min. 10 karakter</em></span>
        <textarea name="catatan" id="tlCatatan" rows="4" maxlength="255" placeholder="mis. Lampu PJU sudah diganti petugas pada 10 Des 2026. Terima kasih atas laporannya."><?= e($old['catatan'] ?? '') ?></textarea>
        <small class="counter"><span id="tlCount">0</span>/255 karakter • Jangan tulis data pribadi pelapor.</small>
      </label>
      <?php if (!empty($r['catatan'])): ?><p class="muted small-note">Balasan yang tampil sekarang: “<?= e($r['catatan']) ?>”. Kosongkan kolom di atas untuk tetap memakai balasan ini.</p><?php endif; ?>
      <button class="btn btn-primary btn-block">Simpan & Catat Riwayat</button>
    </form>
    <script>
      (() => {
        const f = document.getElementById('tlForm'), st = document.getElementById('tlStatus'), pt = document.getElementById('tlPetugas'),
              ct = document.getElementById('tlCatatan'), cnt = document.getElementById('tlCount');
        const sync = () => {
          const berubah = st.value !== f.dataset.statusAwal, akhir = berubah && (st.value === 'selesai' || st.value === 'ditolak');
          pt.required = berubah; document.getElementById('tlPetugasReq').hidden = !berubah;
          ct.required = akhir; ct.minLength = akhir ? 10 : 0; document.getElementById('tlCatReq').hidden = !akhir;
          cnt.textContent = ct.value.length;
        };
        st.addEventListener('change', sync); ct.addEventListener('input', sync); sync();
      })();
    </script>
    <div class="card">
      <h2>Riwayat</h2>
      <ol class="timeline">
        <?php foreach ($logs as $l): ?><li class="done"><b><?= e(REPORT_STATUS[$l['status']] ?? $l['status']) ?></b><small><?= e(tgl($l['created_at'])) ?>, <?= date('H:i', strtotime($l['created_at'])) ?><?= $l['catatan'] ? ' — ' . e($l['catatan']) : '' ?></small></li><?php endforeach; ?>
      </ol>
    </div>
  </div>
</div>
