<?php
partial('banner', ['judul' => 'Hubungi Kami', 'crumb' => 'Kontak', 'desk' => 'Sampaikan pertanyaan, saran, atau pengaduan kepada Pemerintah Desa ' . setting('nama_desa')]);
$info = [
    ['Alamat Kantor Desa', setting('alamat'), 'M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11zM12 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z'],
    ['Telepon / WhatsApp', setting('telepon') ?: 'Belum tersedia', 'M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2'],
    ['Email', setting('email') ?: 'Belum tersedia', 'M4 6h16v12H4zM4 7l8 6 8-6'],
    ['Jam Pelayanan', setting('jam_layanan'), 'M12 7v5l3 2M12 21a9 9 0 100-18 9 9 0 000 18z'],
];
?>
<section class="section">
  <div class="container contact-grid">
    <div class="stack">
      <?php foreach ($info as $k => [$lbl, $v, $ic]): ?>
        <div class="card info-card" data-reveal style="--i:<?= $k ?>">
          <span class="ic"><svg viewBox="0 0 24 24" width="22" height="22"><path d="<?= $ic ?>" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          <div><small><?= e($lbl) ?></small><b><?= e($v) ?></b></div>
        </div>
      <?php endforeach; ?>
      <iframe class="contact-map" data-reveal title="Peta Kantor Desa" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://maps.google.com/maps?q=<?= e(setting('lat')) ?>,<?= e(setting('lng')) ?>&z=16&output=embed"></iframe>
    </div>

    <form class="card form" id="form" method="post" action="<?= url('/kontak') ?>" data-reveal style="--i:1">
      <?= csrf_field() ?>
      <h2>Kirim Pesan atau Pengaduan</h2>
      <p class="muted">Pesan diteruskan ke perangkat desa dan dibalas melalui kontak yang Anda cantumkan.</p>
      <?php if ($ok): ?><div class="alert ok">Terima kasih! Pesan Anda sudah kami terima.</div><?php endif; ?>
      <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
      <div class="grid-2">
        <label class="field"><span>Nama lengkap *</span><input name="nama" required maxlength="120" value="<?= e($_POST['nama'] ?? '') ?>"></label>
        <label class="field"><span>No. HP / Email</span><input name="kontak" maxlength="120" value="<?= e($_POST['kontak'] ?? '') ?>"></label>
      </div>
      <label class="field"><span>Kategori</span>
        <select name="kategori"><option>Pertanyaan</option><option>Saran</option><option>Pengaduan</option></select>
      </label>
      <label class="field"><span>Isi pesan *</span><textarea name="isi" rows="6" required minlength="10" maxlength="3000"><?= e($_POST['isi'] ?? '') ?></textarea></label>
      <p class="note">Untuk lampu jalan mati, jalan rusak, atau genangan, gunakan <a href="<?= url('/lapor') ?>">Lapor Darurat</a> agar foto & lokasi tercatat otomatis.</p>
      <button class="btn btn-primary btn-lg">Kirim Pesan</button>
    </form>
  </div>
</section>
