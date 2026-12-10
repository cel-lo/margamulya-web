<?php
$scripts = ['lapor.js'];
partial('banner', ['judul' => 'Lapor Darurat Lingkungan', 'crumb' => 'Lapor Darurat', 'desk' => 'Lampu jalan mati, jalan rusak, genangan, atau pohon tumbang? Foto langsung — waktu & lokasi tercatat otomatis, lalu diteruskan ke perangkat desa.']);
$statusLabel = ['baru' => 'Diterima', 'diverifikasi' => 'Diverifikasi', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
$steps = [['Pilih kategori', 'Jenis masalah yang ditemukan'], ['Ambil foto', 'Waktu & lokasi tertera di foto'], ['Lokasi otomatis', 'GPS mencatat titik kejadian'], ['Kirim & pantau', 'Dapat kode tiket untuk cek status']];
?>
<section class="section">
  <div class="container stack">
    <ol class="steps">
      <?php foreach ($steps as $k => [$t, $d]): ?>
        <li class="card" data-reveal style="--i:<?= $k ?>"><span class="step-no"><?= $k + 1 ?></span><div><b><?= e($t) ?></b><small><?= e($d) ?></small></div></li>
      <?php endforeach; ?>
    </ol>

    <div class="with-side wide-side">
      <form class="card form lapor-form" id="laporForm" action="<?= url('/lapor') ?>" method="post" enctype="multipart/form-data" novalidate data-reveal
            data-desa="<?= e('Desa ' . setting('nama_desa') . ', Kec. ' . setting('kecamatan')) ?>" data-logo="<?= asset('img/logo.png') ?>">
        <?= csrf_field() ?>
        <h2>1. Kategori laporan</h2>
        <div class="cat-grid" role="radiogroup" aria-label="Kategori laporan">
          <?php foreach (KATEGORI_LAPOR as $k => $c): ?>
            <label class="cat"><input type="radio" name="kategori" value="<?= e($c) ?>" <?= $k === 0 ? 'checked' : '' ?>><span><i></i><?= e($c) ?></span></label>
          <?php endforeach; ?>
        </div>

        <h2>2. Foto bukti</h2>
        <div class="camera" id="camera">
          <video id="camVideo" playsinline muted></video>
          <canvas id="camCanvas" hidden></canvas>
          <img id="camPreview" alt="Pratinjau foto laporan" hidden>
          <div class="cam-idle" id="camIdle">
            <svg viewBox="0 0 24 24" width="42" height="42"><path d="M4 8h3l2-3h6l2 3h3v11H4zM12 17a4 4 0 100-8 4 4 0 000 8z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
            <p>Aktifkan kamera untuk memotret langsung.<br><small>Foto dari galeri tetap bisa, namun ditandai.</small></p>
            <button type="button" class="btn btn-light" id="camStart">Aktifkan Kamera</button>
          </div>
          <span class="cam-live" id="camLive" hidden><i></i> KAMERA • foto diambil langsung</span>
          <div class="cam-wm" id="camWm" hidden></div>
        </div>
        <div class="cam-controls">
          <label class="btn btn-outline btn-sm">Dari galeri<input type="file" id="fileInput" accept="image/*" capture="environment" hidden></label>
          <button type="button" class="shutter" id="shutter" aria-label="Ambil foto" disabled><span></span></button>
          <button type="button" class="btn btn-soft btn-sm" id="retake" disabled>↻ Ulangi</button>
        </div>

        <h2>3. Lokasi kejadian</h2>
        <div class="loc">
          <div class="loc-status" id="locStatus"><b>Mencari lokasi GPS…</b><small>Izinkan akses lokasi di browser Anda.</small></div>
          <div class="grid-3">
            <label class="field"><span>RW</span><select name="rw" required><option value="">Pilih</option><?php for ($i = 1; $i <= (int)setting('rw', '5'); $i++): ?><option><?= str_pad((string)$i, 2, '0', STR_PAD_LEFT) ?></option><?php endfor; ?></select></label>
            <label class="field"><span>RT</span><input name="rt" inputmode="numeric" maxlength="3" placeholder="mis. 03"></label>
            <label class="field"><span>Patokan (opsional)</span><input name="patokan" maxlength="160" placeholder="dekat pos kamling…"></label>
          </div>
        </div>

        <h2>4. Keterangan & tingkat urgensi</h2>
        <label class="field"><span>Keterangan *</span><textarea name="keterangan" rows="4" maxlength="2000" required placeholder="Contoh: lampu PJU di depan pos kamling mati sejak 3 hari, jalan sangat gelap."></textarea></label>
        <div class="segmented" role="radiogroup" aria-label="Tingkat urgensi">
          <label><input type="radio" name="urgensi" value="rendah"><span>Rendah</span></label>
          <label><input type="radio" name="urgensi" value="sedang" checked><span>Sedang</span></label>
          <label class="urgent"><input type="radio" name="urgensi" value="mendesak"><span>Mendesak</span></label>
        </div>
        <label class="field"><span>Nama / No. HP (opsional, tidak ditampilkan ke publik)</span><input name="kontak" maxlength="120"></label>
        <label class="check"><input type="checkbox" name="setuju" value="1" required> Saya setuju foto, waktu, dan lokasi ini dipakai pemerintah desa untuk menindaklanjuti laporan.</label>

        <input type="hidden" name="lat"><input type="hidden" name="lng"><input type="hidden" name="accuracy">
        <input type="hidden" name="client_time"><input type="hidden" name="sumber" value="kamera">
        <div class="alert err" id="laporErr" hidden></div>
        <button class="btn btn-danger btn-lg btn-block" id="laporSubmit">Kirim Laporan</button>
      </form>

      <aside class="side">
        <div class="card emergency" data-reveal><b>112</b><p>Kebakaran, kecelakaan, atau darurat jiwa? Jangan menunggu — langsung telepon <strong>112</strong> (gratis).</p></div>

        <form class="card side-card" id="lacak" action="<?= url('/lapor') ?>#lacak" data-reveal style="--i:1">
          <h3>Lacak Laporan</h3>
          <label class="sr-only" for="kodeLacak">Kode tiket</label>
          <div class="inline-form"><input id="kodeLacak" name="kode" value="<?= e($kode) ?>" placeholder="MM-2612-AB12CD" maxlength="20" autocapitalize="characters" autocomplete="off" spellcheck="false" aria-describedby="kodeHint"><button class="btn btn-primary btn-sm">Cek</button></div>
          <small class="track-hint" id="kodeHint">Format kode: MM-TTBB-XXXXXX, tertera setelah laporan terkirim.</small>
          <?php if ($kode !== '' && !$lacak): ?><p class="alert err" role="alert">Kode tiket <b><?= e($kode) ?></b> tidak ditemukan. Periksa kembali huruf dan angkanya.</p><?php endif; ?>
          <?php if ($lacak):
            $stNow = $lacak['status'];
            $alur = ['baru', 'diverifikasi', 'diproses', 'selesai'];
            $posisi = $stNow === 'ditolak' ? 0 : (int)array_search($stNow, $alur, true);
            $fallback = [
              'baru' => 'Laporan sudah diterima dan menunggu pemeriksaan petugas desa.',
              'diverifikasi' => 'Laporan sudah diperiksa dan dinyatakan valid. Petugas desa akan menindaklanjuti.',
              'diproses' => 'Laporan sedang ditangani petugas desa.',
              'selesai' => 'Laporan dinyatakan selesai oleh pemerintah desa.',
              'ditolak' => 'Laporan tidak dapat ditindaklanjuti. Silakan hubungi kantor desa untuk informasi lebih lanjut.',
            ][$stNow] ?? '';
          ?>
            <div class="track" aria-live="polite">
              <div class="track-head">
                <div><b><?= e($lacak['kode']) ?></b><small><?= e($lacak['kategori']) ?> • RW <?= e($lacak['rw'] ?: '-') ?> / RT <?= e($lacak['rt'] ?: '-') ?></small></div>
                <span class="status s-<?= e($stNow) ?>"><?= e($statusLabel[$stNow] ?? $stNow) ?></span>
              </div>

              <ol class="progress-steps <?= $stNow === 'ditolak' ? 'is-rejected' : '' ?>" aria-label="Tahapan laporan">
                <?php if ($stNow === 'ditolak'): ?>
                  <li class="done"><span class="ps-dot" aria-hidden="true"></span><span class="ps-label">Diterima</span></li>
                  <li class="rejected" aria-current="step"><span class="ps-dot" aria-hidden="true">✕</span><span class="ps-label">Ditolak</span></li>
                <?php else: foreach ($alur as $i => $s): $cls = $i < $posisi ? 'done' : ($i === $posisi ? 'current' : ''); ?>
                  <li class="<?= $cls ?>"<?= $i === $posisi ? ' aria-current="step"' : '' ?>><span class="ps-dot" aria-hidden="true"><?= $i < $posisi || $s === 'selesai' && $i === $posisi ? '✓' : '' ?></span><span class="ps-label"><?= e($statusLabel[$s]) ?></span></li>
                <?php endforeach; endif; ?>
              </ol>

              <div class="reply-box <?= $stNow === 'ditolak' ? 'is-rejected' : '' ?>">
                <span class="reply-title">Balasan desa</span>
                <?php if ($balasan !== ''): ?>
                  <p><?= e($balasan) ?></p>
                <?php else: ?>
                  <p class="reply-fallback"><?= e($fallback) ?></p>
                <?php endif; ?>
                <?php $terakhir = $logs ? end($logs)['created_at'] : $lacak['server_time']; ?>
                <small>Petugas: <b><?= e($lacak['petugas'] !== '' ? $lacak['petugas'] : 'belum ditugaskan') ?></b> • Diperbarui <?= e(tgl($terakhir) . ', ' . date('H:i', strtotime($terakhir))) ?> WIB</small>
              </div>

              <h4 class="track-sub">Riwayat</h4>
              <ol class="timeline">
                <?php foreach ($logs as $l): ?><li class="done<?= $l['status'] === 'ditolak' ? ' is-rejected' : '' ?>"><b><?= e($statusLabel[$l['status']] ?? $l['status']) ?></b><small><?= e(tgl($l['created_at']) . ', ' . date('H:i', strtotime($l['created_at']))) ?> WIB<?= $l['catatan'] ? ' — ' . e($l['catatan']) : '' ?></small></li><?php endforeach; ?>
              </ol>
            </div>
          <?php endif; ?>
        </form>

        <div class="card side-card" data-reveal style="--i:2">
          <h3>Laporan Terbaru Warga</h3>
          <?php foreach ($terbaru as $r): ?>
            <div class="report-mini"><span class="thumb ph ph-2"></span><div><strong><?= e($r['kategori']) ?></strong><small>RW <?= e($r['rw'] ?: '-') ?> / RT <?= e($r['rt'] ?: '-') ?> • <?= e(tgl($r['server_time'])) ?></small></div><span class="status s-<?= e($r['status']) ?>"><?= e($statusLabel[$r['status']] ?? '') ?></span></div>
          <?php endforeach; ?>
        </div>
        <p class="note">Wajah orang & plat nomor akan disamarkan petugas sebelum laporan ditampilkan di peta publik.</p>
      </aside>
    </div>
  </div>
</section>

<div class="modal" id="laporOk" aria-hidden="true" role="dialog" aria-label="Laporan terkirim">
  <div class="modal-card">
    <div class="check-anim"><svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="24"/><path d="M14 27l8 8 16-17"/></svg></div>
    <h2>Laporan terkirim!</h2>
    <p>Simpan kode tiket berikut untuk memantau status laporan Anda.</p>
    <div class="ticket" id="okKode">MM-TTBB-XXXXXX</div>
    <div class="modal-actions"><a class="btn btn-primary" id="okTrack" href="#">Lacak laporan</a><a class="btn btn-soft" href="<?= url('/lapor') ?>">Lapor lagi</a></div>
  </div>
</div>
