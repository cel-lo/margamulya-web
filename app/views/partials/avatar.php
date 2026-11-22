<?php if (!empty($foto)): ?>
<img class="avatar" src="<?= media_url((int)$foto) ?>" alt="" loading="lazy">
<?php else: ?>
<svg class="avatar" viewBox="0 0 100 100" aria-hidden="true"><rect width="100" height="100" rx="50" fill="#CFE6DA"/><circle cx="50" cy="40" r="17" fill="#7FBF9F"/><path d="M18 92c4-20 18-30 32-30s28 10 32 30" fill="#7FBF9F"/></svg>
<?php endif; ?>
