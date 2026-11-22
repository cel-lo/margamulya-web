<div class="login">
  <div class="login-art">
    <div class="blob b1"></div><div class="blob b2"></div>
    <img src="<?= asset('img/logo.png') ?>" alt="" width="96" height="96" class="login-logo">
    <h1>CMS Website<br>Desa <?= e(setting('nama_desa')) ?></h1>
    <p>Kelola profil, data desa, berita, galeri, laporan warga, dan pesan dalam satu tempat. Semua perubahan langsung tampil di website.</p>
  </div>
  <div class="login-form">
    <form class="card" method="post" action="<?= url('/admin/login') ?>">
      <?= csrf_field() ?>
      <h2>Masuk Admin</h2>
      <p class="muted">Gunakan akun yang diberikan Pemerintah Desa.</p>
      <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
      <label class="field"><span>Email</span><input type="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></label>
      <label class="field"><span>Kata sandi</span><input type="password" name="password" required autocomplete="current-password"></label>
      <button class="btn btn-primary btn-lg btn-block">Masuk</button>
      <a class="link-arrow back" href="<?= url('/') ?>">Kembali ke website</a>
    </form>
  </div>
</div>
