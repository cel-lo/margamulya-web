<?php
partial('banner', ['judul' => 'Galeri Desa', 'crumb' => 'Galeri', 'desk' => 'Dokumentasi foto dan video kegiatan masyarakat Desa ' . setting('nama_desa')]);
function yt_id(string $url): string { return preg_match('~(?:youtu\.be/|v=|embed/)([\w-]{11})~', $url, $m) ? $m[1] : ''; }
?>
<section class="section">
  <div class="container">
    <div class="chips" data-reveal>
      <a class="chip <?= $album === '' ? 'active' : '' ?>" href="<?= url('/galeri') ?>">Semua</a>
      <?php foreach ($albums as $a): ?><a class="chip <?= $album === $a ? 'active' : '' ?>" href="<?= url('/galeri?album=' . urlencode($a)) ?>"><?= e($a) ?></a><?php endforeach; ?>
    </div>
    <?php if (!$items): ?><div class="card empty mt">Belum ada dokumentasi di album ini.</div><?php endif; ?>
    <div class="gallery-grid mt">
      <?php foreach ($items as $k => $g): $yt = $g['tipe'] === 'video' ? yt_id($g['video_url']) : ''; ?>
        <button type="button" class="g-item <?= $g['media_id'] || $yt ? '' : 'ph ph-' . ($k % 4) ?> <?= $g['tipe'] === 'video' ? 'is-video' : '' ?>" data-reveal style="--i:<?= $k % 8 ?>"
          data-full="<?= $g['media_id'] ? e(media_url((int)$g['media_id'])) : '' ?>" data-yt="<?= e($yt) ?>" data-title="<?= e($g['judul']) ?>">
          <?php if ($g['media_id']): ?><img src="<?= media_url((int)$g['media_id']) ?>" alt="<?= e($g['judul']) ?>" loading="lazy">
          <?php elseif ($yt): ?><img src="https://i.ytimg.com/vi/<?= e($yt) ?>/hqdefault.jpg" alt="<?= e($g['judul']) ?>" loading="lazy"><?php endif; ?>
          <?php if ($g['tipe'] === 'video'): ?><span class="play">▶</span><?php endif; ?>
          <span class="g-cap"><?= e($g['judul']) ?><small><?= e($g['album']) ?></small></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Pratinjau galeri">
  <button class="lb-close" aria-label="Tutup">✕</button>
  <figure><div class="lb-body"></div><figcaption></figcaption></figure>
</div>
