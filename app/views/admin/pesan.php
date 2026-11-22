<div class="card">
  <?php if (!$list): ?><p class="muted">Belum ada pesan.</p><?php endif; ?>
  <?php foreach ($list as $m): ?>
    <div class="msg <?= $m['is_read'] ? '' : 'unread' ?>">
      <div class="msg-head">
        <b><?= e($m['nama']) ?> • <?= e($m['kategori']) ?></b>
        <small class="muted"><?= e(tgl($m['created_at'])) ?>, <?= date('H:i', strtotime($m['created_at'])) ?><?= $m['kontak'] ? ' • ' . e($m['kontak']) : '' ?></small>
      </div>
      <p><?= nl2br(e($m['isi'])) ?></p>
      <div class="msg-actions">
        <?php if (!$m['is_read']): ?><form method="post" action="<?= url('/admin/pesan/' . $m['id'] . '/baca') ?>" class="inline"><?= csrf_field() ?><button class="btn btn-soft btn-sm">Tandai dibaca</button></form><?php endif; ?>
        <form method="post" action="<?= url('/admin/pesan/' . $m['id'] . '/hapus') ?>" class="inline" data-confirm="Hapus pesan ini?"><?= csrf_field() ?><button class="btn btn-sm btn-del">Hapus</button></form>
      </div>
    </div>
  <?php endforeach; ?>
</div>
