<section class="page-banner">
  <div class="blob b1" aria-hidden="true"></div><div class="blob b2" aria-hidden="true"></div>
  <div class="container" data-reveal>
    <nav class="crumb" aria-label="Breadcrumb"><a href="<?= url('/') ?>">Beranda</a><span>/</span><?= e($crumb ?? $judul) ?></nav>
    <h1><?= e($judul) ?></h1>
    <?php if (!empty($desk)): ?><p><?= e($desk) ?></p><?php endif; ?>
  </div>
</section>
