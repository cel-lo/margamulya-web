<a class="link-back" href="<?= url('/admin/' . $key) ?>">← Kembali ke daftar</a>
<form class="card form admin-form" method="post" enctype="multipart/form-data" action="<?= url('/admin/' . $key . '/' . ($id ?: 'baru')) ?>">
  <?= csrf_field() ?>
  <?php if ($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
  <?php foreach ($cfg['fields'] as $f => $def):
    [$label, $type, $req] = $def;
    $v = $item[$f] ?? ($type === 'datetime' ? date('Y-m-d H:i') : ($type === 'number' && $f === 'tahun' ? date('Y') : ''));
    $max = isset($def['max']) ? ' maxlength="' . (int)$def['max'] . '"' : '';
  ?>
    <?php if ($type === 'image'): ?>
      <div class="field">
        <span><?= e($label) ?></span>
        <?php if (!empty($item[$f])): ?>
          <div class="img-current"><img src="<?= media_url((int)$item[$f]) ?>" alt=""><label class="check"><input type="checkbox" name="<?= e($f) ?>_hapus" value="1"> Hapus gambar ini</label></div>
        <?php endif; ?>
        <label class="dropzone"><input type="file" name="<?= e($f) ?>" accept="image/jpeg,image/png,image/webp"><b>Klik untuk memilih gambar</b><small>JPG / PNG / WEBP, maks. 5 MB</small></label>
      </div>
    <?php elseif ($type === 'checkbox'): ?>
      <label class="check"><input type="checkbox" name="<?= e($f) ?>" value="1" <?= $v ? 'checked' : '' ?>> <?= e($label) ?></label>
    <?php else: ?>
      <label class="field"><span><?= e($label) ?><?= $req ? ' *' : '' ?></span>
        <?php if ($type === 'select'): ?>
          <select name="<?= e($f) ?>" <?= $req ? 'required' : '' ?>><?php foreach ($def[3] as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= (string)$v === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?></select>
        <?php elseif ($type === 'textarea' || $type === 'textarea-lg'): ?>
          <textarea name="<?= e($f) ?>" rows="<?= $type === 'textarea-lg' ? 14 : 3 ?>" <?= $req ? 'required' : '' ?><?= $max ?>><?= e($v) ?></textarea>
        <?php else:
          $html = ['number' => 'number', 'date' => 'date', 'datetime' => 'datetime-local', 'url' => 'url', 'wa' => 'tel', 'rupiah' => 'number'][$type] ?? 'text';
          if ($type === 'datetime' && $v) $v = date('Y-m-d\TH:i', strtotime((string)$v));
          $extra = ['number' => 'step="any"', 'rupiah' => 'min="0" step="1" inputmode="numeric"', 'wa' => 'inputmode="tel" autocomplete="off" placeholder="0812 3456 7890" maxlength="20"'][$type] ?? '';
        ?>
          <input type="<?= $html ?>" name="<?= e($f) ?>" value="<?= e($v) ?>" <?= $req ? 'required' : '' ?> <?= $extra ?><?= $max ?>>
        <?php endif; ?>
      </label>
    <?php endif; ?>
  <?php endforeach; ?>
  <div class="form-actions"><button class="btn btn-primary btn-lg">Simpan</button><a class="btn btn-soft btn-lg" href="<?= url('/admin/' . $key) ?>">Batal</a></div>
</form>
