<form class="card form admin-form narrow" method="post" action="<?= url('/admin/akun') ?>">
  <?= csrf_field() ?>
  <p><b><?= e($user['name']) ?></b><br><span class="muted"><?= e($user['email']) ?></span></p>
  <?php if ($msg): ?><div class="alert ok"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
  <label class="field"><span>Kata sandi lama</span><input type="password" name="lama" required autocomplete="current-password"></label>
  <label class="field"><span>Kata sandi baru (min. 10 karakter)</span><input type="password" name="baru" required minlength="10" autocomplete="new-password"></label>
  <label class="field"><span>Ulangi kata sandi baru</span><input type="password" name="ulang" required minlength="10" autocomplete="new-password"></label>
  <button class="btn btn-primary">Ganti Kata Sandi</button>
</form>
