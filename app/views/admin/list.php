<div class="toolbar">
  <form class="search search-inline" action="<?= url('/admin/' . $key) ?>"><input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari…" aria-label="Cari"><button aria-label="Cari">⌕</button></form>
  <a class="btn btn-primary" href="<?= url('/admin/' . $key . '/baru') ?>">+ Tambah</a>
</div>
<div class="card p0">
  <div class="table-wrap flat">
    <table class="table left">
      <thead><tr><?php foreach ($cfg['list'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?><th class="right">Aksi</th></tr></thead>
      <tbody>
        <?php if (!$list): ?><tr><td colspan="<?= count($cfg['list']) + 1 ?>" class="muted">Belum ada data.</td></tr><?php endif; ?>
        <?php foreach ($list as $row): ?>
          <tr>
            <?php foreach ($cfg['list'] as $col => $label):
              $v = $row[$col];
              $type = $cfg['fields'][$col][1] ?? 'text';
              if ($type === 'select') $v = $cfg['fields'][$col][3][$v] ?? $v;
              elseif ($type === 'checkbox') $v = $v ? 'Ya' : 'Tidak';
              elseif ($type === 'datetime' || $type === 'date') $v = tgl($v);
              elseif ($type === 'rupiah' || in_array($col, ['anggaran', 'realisasi'], true)) $v = rupiah($v);
            ?><td><?= e($v) ?></td><?php endforeach; ?>
            <td class="right nowrap">
              <a class="btn btn-soft btn-sm" href="<?= url('/admin/' . $key . '/' . $row['id']) ?>">Ubah</a>
              <form method="post" action="<?= url('/admin/' . $key . '/' . $row['id'] . '/hapus') ?>" class="inline" data-confirm="Hapus data ini? Tindakan tidak bisa dibatalkan.">
                <?= csrf_field() ?><button class="btn btn-sm btn-del">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
