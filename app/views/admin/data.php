<?php
$secs = ['A' => 'Geografis', 'B' => 'Pemerintahan', 'C' => 'Kependudukan', 'D' => 'Agama', 'E' => 'Pendidikan', 'F' => 'Kesehatan', 'G' => 'Pertanian', 'H' => 'Ekonomi', 'I' => 'Infrastruktur', 'J' => 'Budaya', 'K' => 'Wisata', 'L' => 'Organisasi', 'M' => 'UMKM'];
$grpLabel = ['luas' => 'Luas wilayah', 'batas' => 'Batas wilayah (isi kolom teks)', 'lahan' => 'Luas menurut penggunaan', 'aparat_desa' => 'Aparat desa', 'aparat_kecamatan' => 'Aparat kecamatan',
    'keamanan' => 'Keamanan', 'fasilitas' => 'Fasilitas desa', 'wilayah' => 'RW & RT', 'penduduk' => 'Jumlah penduduk & KK', 'kerja' => 'Angkatan kerja', 'pekerjaan' => 'Mata pencaharian',
    'pendidikan' => 'Tingkat pendidikan penduduk', 'peristiwa' => 'Pernikahan & perceraian', 'pemeluk' => 'Pemeluk agama', 'ibadah' => 'Fasilitas ibadah', 'nonformal' => 'Lembaga non-formal', 'kesetaraan' => 'Paket A/B/C'];
?>
<nav class="tabs">
  <?php foreach ($secs as $k => $l): ?><a class="<?= $sec === $k ? 'active' : '' ?>" href="<?= url('/admin/data?s=' . $k) ?>"><?= e($l) ?></a><?php endforeach; ?>
</nav>
<form method="post" action="<?= url('/admin/data') ?>">
  <?= csrf_field() ?><input type="hidden" name="s" value="<?= e($sec) ?>">
  <?php foreach ($groups as $g => $items): ?>
    <div class="card data-card">
      <h2><?= e($grpLabel[$g] ?? (str_starts_with($g, 'sekolah:') ? 'Sekolah ' . substr($g, 8) : $g)) ?> <code><?= e($g) ?></code></h2>
      <div class="data-head"><span>Label</span><span>Angka</span><span>Teks (opsional)</span><span>Satuan</span><span>Contoh?</span><span>Hapus</span></div>
      <?php foreach ($items as $it): $n = 'items[' . $it['id'] . ']'; ?>
        <div class="data-row">
          <input name="<?= $n ?>[label]" value="<?= e($it['label']) ?>" aria-label="Label">
          <input name="<?= $n ?>[value]" value="<?= $it['value'] === null ? '' : e(rtrim(rtrim((string)$it['value'], '0'), '.')) ?>" inputmode="decimal" aria-label="Angka">
          <input name="<?= $n ?>[text_value]" value="<?= e($it['text_value']) ?>" aria-label="Teks">
          <input name="<?= $n ?>[unit]" value="<?= e($it['unit']) ?>" aria-label="Satuan">
          <label class="mini-check"><input type="checkbox" name="<?= $n ?>[is_sample]" value="1" <?= $it['is_sample'] ? 'checked' : '' ?>></label>
          <label class="mini-check del"><input type="checkbox" name="<?= $n ?>[hapus]" value="1"></label>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endforeach; ?>
  <div class="card data-card">
    <h2>+ Tambah baris data</h2>
    <div class="data-row add">
      <input name="new[grp]" placeholder="Kelompok (mis. pekerjaan)" list="grps">
      <input name="new[label]" placeholder="Label">
      <input name="new[value]" placeholder="Angka" inputmode="decimal">
      <input name="new[text_value]" placeholder="Teks">
      <input name="new[unit]" placeholder="Satuan">
      <label class="mini-check"><input type="checkbox" name="new[is_sample]" value="1" aria-label="Tandai sebagai data contoh"></label>
    </div>
    <datalist id="grps"><?php foreach (array_keys($groups) as $g): ?><option value="<?= e($g) ?>"><?php endforeach; ?></datalist>
  </div>
  <div class="sticky-save"><span></span><button class="btn btn-primary btn-lg">Simpan Perubahan</button></div>
</form>
