<form class="card form admin-form" method="post" action="<?= url('/admin/profil') ?>">
  <?= csrf_field() ?>
  <div class="grid-2">
    <?php foreach (SETTING_FIELDS as $k => [$label, $type]): ?>
      <label class="field <?= str_starts_with($type, 'textarea') ? 'span-2' : '' ?>"><span><?= e($label) ?></span>
        <?php if (str_starts_with($type, 'textarea')): ?>
          <textarea name="<?= e($k) ?>" rows="<?= $type === 'textarea-lg' ? 10 : 5 ?>"><?= e(setting($k)) ?></textarea>
        <?php else: ?>
          <input name="<?= e($k) ?>" value="<?= e(setting($k)) ?>">
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
  </div>
  <div class="form-actions"><button class="btn btn-primary btn-lg">Simpan Pengaturan</button></div>
</form>
