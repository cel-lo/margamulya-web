<?php
$desa = setting('nama_desa');
partial('banner', ['judul' => 'Profil Desa ' . $desa, 'crumb' => 'Profil Desa', 'desk' => 'Mengenal sejarah, visi misi, wilayah, dan pemerintahan Desa ' . $desa]);
$rowsByLevel = [];
foreach ($aparatur as $a) $rowsByLevel[(int)$a['baris']][] = $a;
ksort($rowsByLevel);
?>
<section class="section">
  <div class="container stack">
    <div class="card split" data-reveal>
      <div>
        <span class="eyebrow">Sejarah desa</span>
        <h2>Desa Pesisir di Utara Kabupaten <?= e(setting('kabupaten')) ?></h2>
        <div class="prose"><?= paragraphs(setting('sejarah')) ?></div>
      </div>
      <div class="split-media ph ph-1" aria-hidden="true"><img src="<?= asset('img/logo.png') ?>" alt="" class="split-logo"></div>
    </div>

    <div class="visi-misi">
      <div class="card visi" data-reveal>
        <span class="eyebrow light">Visi</span>
        <blockquote>“<?= e(setting('visi')) ?>”</blockquote>
      </div>
      <div class="card" data-reveal style="--i:1">
        <span class="eyebrow">Misi</span>
        <ol class="misi">
          <?php foreach (array_filter(array_map('trim', explode("\n", setting('misi')))) as $k => $m): ?>
            <li style="--i:<?= $k ?>"><?= e($m) ?></li>
          <?php endforeach; ?>
        </ol>
      </div>
    </div>

    <div class="card split" data-reveal>
      <div>
        <span class="eyebrow">Wilayah & batas desa</span>
        <div class="big-num"><b><?= e(num(setting('luas_km2'))) ?></b> km² luas wilayah</div>
        <div class="grid-2 batas">
          <?php foreach ($geo['batas'] ?? [] as $b): ?>
            <div class="mini"><small>Batas <?= e($b['label']) ?></small><b><?= e($b['text_value'] ?: '-') ?></b></div>
          <?php endforeach; ?>
        </div>
        <?php partial('contoh_note', ['values' => array_column($geo['batas'] ?? [], 'text_value')]); ?>
        <p class="accent-line"><?= e(setting('rw')) ?> RW • <?= e(setting('rt')) ?> RT • Kode wilayah <?= e(setting('kode_wilayah')) ?> • Kode pos <?= e(setting('kode_pos')) ?></p>
      </div>
      <iframe class="split-map" title="Lokasi Kantor Desa" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
        src="https://maps.google.com/maps?q=<?= e(setting('lat')) ?>,<?= e(setting('lng')) ?>&t=k&z=15&output=embed"></iframe>
    </div>

    <div class="card" id="struktur" data-reveal>
      <h2 class="center">Struktur Pemerintahan Desa</h2>
      <div class="org">
        <?php foreach ($rowsByLevel as $level => $list): ?>
          <div class="org-row">
            <?php foreach ($list as $k => $a): ?>
              <div class="org-card <?= $level === 1 ? 'lead' : '' ?>" data-reveal style="--i:<?= $k ?>">
                <?php partial('avatar', ['foto' => $a['foto_id']]); ?>
                <strong><?= e($a['nama']) ?></strong>
                <span><?= e($a['jabatan']) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <?php partial('contoh_note', ['values' => array_column($aparatur, 'nama')]); ?>
    </div>
  </div>
</section>
