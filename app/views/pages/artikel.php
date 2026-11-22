<?php
$labels = ['berita' => 'Berita Desa', 'pengumuman' => 'Pengumuman', 'laporan' => 'Laporan'];
partial('banner', ['judul' => $post['title'], 'crumb' => 'Berita / ' . ($labels[$post['category']] ?? ''), 'desk' => tgl($post['published_at'], true) . ' • Admin Desa • ' . num($post['views'] + 1) . ' kali dibaca']);
$shareUrl = (env('APP_URL') ?: '') . url('/berita/' . $post['slug']);
?>
<section class="section">
  <div class="container with-side">
    <article class="card article" data-reveal>
      <div class="article-media <?= $post['cover_id'] ? '' : 'ph ph-' . ($post['id'] % 4) ?>">
        <?php if ($post['cover_id']): ?><img src="<?= media_url((int)$post['cover_id']) ?>" alt=""><?php endif; ?>
        <span class="badge"><?= e($labels[$post['category']] ?? 'Berita') ?></span>
      </div>
      <?php if ($post['excerpt']): ?><p class="lead"><?= e($post['excerpt']) ?></p><?php endif; ?>
      <div class="prose"><?= paragraphs($post['body']) ?></div>
      <div class="share">
        <span>Bagikan:</span>
        <a class="share-btn" target="_blank" rel="noopener" href="https://wa.me/?text=<?= urlencode($post['title'] . ' ' . $shareUrl) ?>">WhatsApp</a>
        <a class="share-btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($shareUrl) ?>">Facebook</a>
        <button class="share-btn" type="button" data-copy="<?= e($shareUrl) ?>">Salin tautan</button>
      </div>
    </article>
    <aside class="side">
      <div class="card side-card" data-reveal>
        <h3>Berita Terkait</h3>
        <?php foreach ($terkait as $t): ?>
          <a class="related" href="<?= url('/berita/' . $t['slug']) ?>">
            <span class="thumb <?= $t['cover_id'] ? '' : 'ph ph-' . ($t['id'] % 4) ?>"><?php if ($t['cover_id']): ?><img src="<?= media_url((int)$t['cover_id']) ?>" alt=""><?php endif; ?></span>
            <span><strong><?= e($t['title']) ?></strong><small><?= e(tgl($t['published_at'])) ?></small></span>
          </a>
        <?php endforeach; ?>
      </div>
      <?php partial('agenda', ['agenda' => $agenda]); ?>
    </aside>
  </div>
</section>
