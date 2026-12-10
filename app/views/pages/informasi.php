<?php
$leaflet = true;
$A = $d['A']; $B = $d['B']; $C = $d['C']; $D = $d['D']; $E = $d['E'];
[$F, $G, $H, $I, $J, $K, $L, $M] = [$d['F'], $d['G'], $d['H'], $d['I'], $d['J'], $d['K'], $d['L'], $d['M']];
partial('banner', ['judul' => 'Informasi Desa', 'desk' => 'Data geografis, pemerintahan, kependudukan, pendidikan, kesehatan, ekonomi, infrastruktur, budaya, dan anggaran desa.']);
$tot = item_value($C['penduduk'] ?? [], 'Jumlah penduduk');
$luas = item_value($A['luas'] ?? [], 'Luas wilayah');
$sampleTag = fn(array $items, string $label) => array_values(array_filter($items, fn($i) => $i['label'] === $label))[0]['is_sample'] ?? 1;
function kpi(string $label, string $val, string $sub, bool $sample = false, int $i = 0): void { ?>
  <div class="card kpi" data-reveal style="--i:<?= $i ?>"><small><?= e($label) ?></small><b><?= $val ?></b><?php if ($sub !== ''): ?><span><?= e($sub) ?></span><?php endif; ?></div>
<?php }
function tile(array $it, int $i = 0): void { ?>
  <div class="mini tile-stat" data-reveal style="--i:<?= $i ?>"><b><?= num($it['value']) ?> <?= e($it['unit']) ?></b><small><?= e($it['label']) ?></small></div>
<?php }
// grup berawalan "<prefix>:" ditampilkan sebagai tabel (baris = nama setelah prefix, kolom = label item)
function prefixed(array $sec, string $prefix): array {
  $out = [];
  foreach ($sec as $g => $items) if (str_starts_with($g, $prefix . ':')) $out[substr($g, strlen($prefix) + 1)] = $items;
  return $out;
}
function data_table(array $rows, string $first): void {
  if (!$rows) return; ?>
  <div class="table-wrap">
    <table class="table">
      <thead><tr><th><?= e($first) ?></th><?php foreach (reset($rows) as $it): ?><th><?= e($it['label']) ?><?= $it['unit'] ? ' (' . e($it['unit']) . ')' : '' ?></th><?php endforeach; ?></tr></thead>
      <tbody><?php foreach ($rows as $nm => $items): ?><tr><th scope="row"><?= e($nm) ?></th><?php foreach ($items as $it): ?><td><?= num($it['value'], fmod((float)$it['value'], 1) ? 1 : 0) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
    </table>
  </div>
<?php }
function tiles(array $items, int $start = 0): void { foreach ($items as $k => $it) tile($it, $start + $k); }
function notes(array $items): void { foreach ($items as $k => $it): ?>
  <div class="mini note-item" data-reveal style="--i:<?= $k ?>"><b><?= e($it['label']) ?></b><p><?= e($it['text_value'] ?? '') ?></p></div>
<?php endforeach; }
$sekolah = prefixed($E, 'sekolah');
?>
<section class="section">
  <div class="container stack">
    <nav class="chips sticky-chips" aria-label="Lompat ke bagian">
      <a href="#geografis" class="chip">Geografis</a><a href="#pemerintahan" class="chip">Pemerintahan</a>
      <a href="#kependudukan" class="chip">Kependudukan</a>
      <a href="#pendidikan" class="chip">Pendidikan</a><a href="#kesehatan" class="chip">Kesehatan</a>
      <a href="#pertanian" class="chip">Pertanian</a><a href="#ekonomi" class="chip">Ekonomi</a>
      <a href="#infrastruktur" class="chip">Infrastruktur</a><a href="#budaya" class="chip">Budaya</a>
      <a href="#wisata" class="chip">Wisata</a><a href="#organisasi" class="chip">Organisasi</a>
      <a href="#umkm" class="chip">UMKM</a><a href="#apbdes" class="chip">APBDes</a><a href="#peta" class="chip">Peta</a>
    </nav>

    <div class="grid-4">
      <?php kpi('Jumlah penduduk', '<span data-count="' . (int)$tot . '">0</span> jiwa', '', false, 0); ?>
      <?php kpi('Rumah tangga (KK)', '<span data-count="' . (int)item_value($C['penduduk'] ?? [], 'Rumah tangga (KK)') . '">0</span> KK', '', (bool)$sampleTag($C['penduduk'] ?? [], 'Rumah tangga (KK)'), 1); ?>
      <?php kpi('Luas wilayah', '<span>' . e(num($luas)) . '</span> km²', 'Kepadatan ±' . num($luas ? $tot / $luas : 0, 0) . ' jiwa/km²', false, 2); ?>
      <?php kpi('Tenaga kerja 18–56 th', '<span data-count="' . (int)item_value($C['kerja'] ?? [], 'Tenaga kerja usia 18–56 tahun') . '">0</span>', num(item_value($C['kerja'] ?? [], 'Pencari kerja terdaftar')) . ' pencari kerja terdaftar', true, 3); ?>
    </div>

    <div class="card" id="geografis" data-reveal>
      <span class="eyebrow">Kondisi geografis</span>
      <h2>Luas <?= e(num($luas)) ?> km² & batas wilayah</h2>
      <div class="grid-4 batas">
        <?php foreach ($A['batas'] ?? [] as $k => $b): ?><div class="mini" data-reveal style="--i:<?= $k ?>"><small>Batas <?= e($b['label']) ?></small><b><?= e($b['text_value'] ?: '-') ?></b></div><?php endforeach; ?>
      </div>
      <?php partial('contoh_note', ['values' => array_column($A['batas'] ?? [], 'text_value')]); ?>
      <h3>Luas wilayah menurut penggunaan (total <?= num(array_sum(array_column($A['lahan'] ?? [], 'value'))) ?> ha)</h3>
      <?php partial('bars', ['items' => $A['lahan'] ?? []]); ?>
    </div>

    <div class="card" id="pemerintahan" data-reveal>
      <span class="eyebrow">Pemerintahan desa</span>
      <h2>Aparatur, keamanan & fasilitas</h2>
      <div class="grid-4">
        <?php $k = 0; foreach (['wilayah', 'keamanan', 'fasilitas'] as $g) foreach ($B[$g] ?? [] as $it) tile($it, $k++); ?>
      </div>
      <h3>Rincian aparat desa & aparat kecamatan</h3>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Unsur</th><?php foreach ($B['aparat_desa'] ?? [] as $it): ?><th><?= e($it['label']) ?></th><?php endforeach; ?></tr></thead>
          <tbody>
            <?php foreach (['aparat_desa' => 'Aparat Desa', 'aparat_kecamatan' => 'Aparat Kecamatan ' . setting('kecamatan')] as $g => $lbl): ?>
              <tr><th scope="row"><?= e($lbl) ?></th><?php foreach ($B[$g] ?? [] as $it): ?><td><?= num($it['value']) ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div id="kependudukan">
      <span class="eyebrow">Kependudukan & angkatan kerja</span>
      <div class="grid-2">
        <div class="card" data-reveal><h3>Mata pencaharian pokok</h3><?php partial('bars', ['items' => $C['pekerjaan'] ?? []]); ?></div>
        <div class="card" data-reveal style="--i:1"><h3>Tingkat pendidikan penduduk</h3><?php partial('bars', ['items' => $C['pendidikan'] ?? [], 'tone' => 'tone-alt']); ?></div>
      </div>
      <div class="grid-4 mt">
        <?php $k = 0; foreach (array_merge($C['penduduk'] ?? [], $C['peristiwa'] ?? []) as $it) if ($it['label'] !== 'Jumlah penduduk') tile($it, $k++); ?>
      </div>
    </div>


    <div class="card" id="pendidikan" data-reveal>
      <span class="eyebrow">Pendidikan</span>
      <h2>Sarana pendidikan formal</h2>
      <div class="table-wrap">
        <table class="table">
          <thead><tr><th>Jenjang</th><?php foreach (reset($sekolah) ?: [] as $it): ?><th><?= e($it['label']) ?></th><?php endforeach; ?></tr></thead>
          <tbody><?php foreach ($sekolah as $j => $items): ?><tr><th scope="row"><?= e($j) ?></th><?php foreach ($items as $it): ?><td><?= num($it['value']) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
        </table>
      </div>
      <div class="grid-2 mt">
        <div class="mini"><b>Lembaga pendidikan non-formal</b><p><?= e(implode(' • ', array_map(fn($i) => $i['label'] . ' (' . num($i['value']) . ')', $E['nonformal'] ?? []))) ?></p></div>
        <div class="mini"><b>Pendidikan luar sekolah</b><p><?= e(implode(' • ', array_map(fn($i) => $i['label'] . ': ' . num($i['value']) . ' ' . $i['unit'], $E['kesetaraan'] ?? []))) ?></p></div>
      </div>
    </div>

    <div class="card" id="kesehatan" data-reveal>
      <span class="eyebrow">Kesehatan</span>
      <h2>Fasilitas & layanan kesehatan</h2>
      <div class="grid-3"><?php tiles($F['fasilitas'] ?? []); ?></div>
      <div class="grid-2 mt">
        <div><h3>Tenaga kesehatan</h3><?php partial('bars', ['items' => $F['tenaga'] ?? []]); ?></div>
        <div><h3>Imunisasi bayi & gizi balita</h3><?php partial('bars', ['items' => $F['gizi'] ?? [], 'tone' => 'tone-alt']); ?></div>
      </div>
      <h3>Lingkungan rumah tangga</h3>
      <div class="grid-2">
        <div class="mini"><b>Sumber air bersih</b><?php partial('bars', ['items' => $F['air'] ?? []]); ?></div>
        <div class="mini"><b>Jenis rumah</b><?php partial('bars', ['items' => $F['rumah'] ?? [], 'tone' => 'tone-alt']); ?></div>
        <div class="mini"><b>Jenis jamban</b><?php partial('bars', ['items' => $F['jamban'] ?? []]); ?></div>
        <div class="mini"><b>Bahan bakar memasak</b><?php partial('bars', ['items' => $F['bahan_bakar'] ?? [], 'tone' => 'tone-alt']); ?></div>
      </div>
      <h3>Program KB</h3>
      <div class="grid-2"><?php tiles($F['kb'] ?? []); ?></div>
    </div>

    <div class="card" id="pertanian" data-reveal>
      <span class="eyebrow">Pertanian & peternakan</span>
      <h2>Sawah <?= num(array_sum(array_column($G['pengairan'] ?? [], 'value'))) ?> ha & hasil panen</h2>
      <div class="grid-2">
        <div><h3>Luas sawah menurut jenis pengairan</h3><?php partial('bars', ['items' => $G['pengairan'] ?? []]); ?></div>
        <div><h3>Kelompok tani</h3><div class="grid-2"><?php tiles($G['kelompok'] ?? []); ?></div></div>
      </div>
      <h3>Luas panen & produksi</h3>
      <?php data_table(prefixed($G, 'panen'), 'Komoditas'); ?>
      <div class="grid-2 mt">
        <div><h3>Ternak besar</h3><?php partial('bars', ['items' => $G['ternak'] ?? []]); ?></div>
        <div><h3>Unggas</h3><?php partial('bars', ['items' => $G['unggas'] ?? [], 'tone' => 'tone-alt']); ?></div>
      </div>
    </div>

    <div class="card" id="ekonomi" data-reveal>
      <span class="eyebrow">Ekonomi</span>
      <h2>Industri, lembaga keuangan & perdagangan</h2>
      <div class="grid-2">
        <div><h3>Industri menengah/besar</h3><?php partial('bars', ['items' => $H['industri_menengah'] ?? []]); ?></div>
        <div><h3>Industri kecil & kerajinan rumah tangga</h3><?php partial('bars', ['items' => $H['industri_kecil'] ?? [], 'tone' => 'tone-alt']); ?></div>
      </div>
      <h3>Lembaga keuangan</h3>
      <div class="grid-4"><?php tiles($H['keuangan'] ?? []); ?></div>
      <h3>Sarana perdagangan</h3>
      <div class="grid-3"><?php tiles($H['dagang'] ?? []); ?></div>
      <h3>PBB & listrik</h3>
      <div class="grid-3"><?php tiles($H['pbb_listrik'] ?? []); ?></div>
    </div>

    <div class="card" id="infrastruktur" data-reveal>
      <span class="eyebrow">Infrastruktur</span>
      <h2>Jalan <?= num(array_sum(array_column($I['permukaan'] ?? [], 'value')), 1) ?> km</h2>
      <h3>Panjang & kondisi jalan</h3>
      <?php data_table(prefixed($I, 'jalan'), 'Status jalan'); ?>
      <h3 class="mt">Jenis permukaan jalan</h3>
      <?php partial('bars', ['items' => $I['permukaan'] ?? []]); ?>
    </div>

    <div class="grid-2">
      <div class="card" id="budaya" data-reveal>
        <span class="eyebrow">Budaya & kesenian</span>
        <h2>Sanggar & tradisi</h2>
        <div class="grid-2"><?php tiles($J['kesenian'] ?? []); ?></div>
        <div class="stack-sm mt"><?php notes($J['tradisi'] ?? []); ?></div>
      </div>
      <div class="card" id="wisata" data-reveal style="--i:1">
        <span class="eyebrow">Wisata</span>
        <h2>Destinasi desa</h2>
        <div class="stack-sm"><?php notes($K['objek'] ?? []); ?></div>
      </div>
    </div>

    <div class="grid-2">
      <div class="card" id="organisasi" data-reveal>
        <span class="eyebrow">Organisasi & kegiatan rutin</span>
        <h2>Lembaga kemasyarakatan</h2>
        <div class="grid-2"><?php tiles($L['organisasi'] ?? []); ?></div>
        <h3 class="mt">Kegiatan rutin</h3>
        <div class="stack-sm"><?php notes($L['kegiatan'] ?? []); ?></div>
      </div>
      <div class="card" id="umkm" data-reveal style="--i:1">
        <span class="eyebrow">UMKM & produk lokal</span>
        <h2>Usaha warga</h2>
        <div class="grid-2"><?php tiles($M['umkm'] ?? []); ?></div>
        <h3 class="mt">Produk unggulan</h3>
        <div class="stack-sm"><?php notes($M['produk'] ?? []); ?></div>
        <p class="mt"><a class="btn btn-primary" href="<?= url('/umkm') ?>">Lihat direktori UMKM & beli produk →</a></p>
      </div>
    </div>

    <div id="apbdes">
      <span class="eyebrow">Transparansi APBDes <?= e($apbdes[0]['tahun'] ?? '') ?></span>
      <div class="grid-3">
        <?php foreach ($apbdes as $k => $a): $pct = $a['anggaran'] > 0 ? round($a['realisasi'] / $a['anggaran'] * 100) : 0; ?>
          <div class="card budget" data-reveal style="--i:<?= $k ?>">
            <h3><?= e($a['jenis']) ?></h3>
            <p>Anggaran <b><?= rupiah($a['anggaran']) ?></b><br>Realisasi <b><?= rupiah($a['realisasi']) ?></b></p>
            <span class="progress"><span style="--w:<?= min($pct, 100) ?>%"></span></span>
            <small><span data-count="<?= $pct ?>">0</span>% terealisasi</small>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div id="peta"><span class="eyebrow">Peta desa</span><?php partial('map'); ?></div>
  </div>
</section>
