<?php $labels = ['berita' => 'Berita Desa', 'pengumuman' => 'Pengumuman', 'laporan' => 'Laporan']; ?>
<article class="card post-card" data-reveal style="--i:<?= (int)($i ?? 0) ?>">
  <a href="<?= url('/berita/' . $p['slug']) ?>" class="post-media <?= $p['cover_id'] ? '' : 'ph ph-' . ($p['id'] % 4) ?>">
    <?php if ($p['cover_id']): ?><img src="<?= media_url((int)$p['cover_id']) ?>" alt="" loading="lazy"><?php endif; ?>
    <span class="badge"><?= e(tgl($p['published_at'])) ?></span>
  </a>
  <div class="post-body">
    <span class="eyebrow"><?= e($labels[$p['category']] ?? 'Berita') ?></span>
    <h3><a href="<?= url('/berita/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
    <div class="post-meta"><span><?= num($p['views']) ?> kali dibaca</span><span>Admin Desa</span></div>
  </div>
</article>
