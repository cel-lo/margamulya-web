<?php
partial('banner', ['judul' => 'Berita & Pengumuman', 'crumb' => 'Berita', 'desk' => 'Kabar terbaru kegiatan, pengumuman, dan laporan Desa ' . setting('nama_desa')]);
$cats = ['' => 'Semua', 'berita' => 'Berita Desa', 'pengumuman' => 'Pengumuman', 'laporan' => 'Laporan'];
$qs = fn(array $extra) => '?' . http_build_query(array_filter(array_merge(['kategori' => $kat, 'q' => $q], $extra), fn($v) => $v !== '' && $v !== null));
?>
<section class="section">
  <div class="container">
    <div class="toolbar" data-reveal>
      <div class="chips">
        <?php foreach ($cats as $k => $lbl): ?><a class="chip <?= $kat === $k ? 'active' : '' ?>" href="<?= url('/berita') . $qs(['kategori' => $k, 'page' => null]) ?>"><?= e($lbl) ?></a><?php endforeach; ?>
      </div>
      <form class="search search-inline" action="<?= url('/berita') ?>">
        <?php if ($kat): ?><input type="hidden" name="kategori" value="<?= e($kat) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari berita…" aria-label="Cari berita">
        <button aria-label="Cari"><svg viewBox="0 0 24 24" width="18" height="18"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg></button>
      </form>
    </div>
    <div class="with-side">
      <div>
        <?php if ($q !== ''): ?><p class="muted"><?= $total ?> hasil untuk “<?= e($q) ?>”</p><?php endif; ?>
        <?php if (!$posts): ?><div class="card empty">Belum ada berita yang cocok.</div><?php endif; ?>
        <div class="grid-3"><?php foreach ($posts as $i => $p) partial('post_card', ['p' => $p, 'i' => $i]); ?></div>
        <?php if ($pages > 1): ?>
          <nav class="pager" aria-label="Halaman">
            <span>Halaman <?= $page ?> dari <?= $pages ?></span>
            <?php for ($n = 1; $n <= $pages; $n++): ?><a class="<?= $n === $page ? 'active' : '' ?>" href="<?= url('/berita') . $qs(['page' => $n]) ?>"><?= $n ?></a><?php endfor; ?>
          </nav>
        <?php endif; ?>
      </div>
      <aside class="side">
        <?php partial('agenda', ['agenda' => $agenda]); ?>
        <?php if ($pengumuman): ?>
          <a class="card side-card notice" href="<?= url('/berita/' . $pengumuman['slug']) ?>" data-reveal>
            <h3>Pengumuman Penting</h3><p><?= e($pengumuman['excerpt']) ?></p><span class="link-arrow">Baca</span>
          </a>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>
