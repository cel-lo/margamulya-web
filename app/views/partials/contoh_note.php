<?php // Catatan data contoh. Pakai: partial('contoh_note', ['values' => [...nilai yang ditampilkan]]). Hanya tampil bila ada "(contoh)". ?>
<?php if (has_contoh($values ?? [])): ?>
<p class="note note-contoh" role="note"><svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v5M12 8v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>Sebagian data bertanda (contoh) menunggu konfirmasi resmi pemerintah desa.</p>
<?php endif; ?>
