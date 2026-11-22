<section class="map-wrap" data-reveal>
  <div id="petaMap" class="map" data-api="<?= url('/api/peta') ?>" aria-label="Peta Desa <?= e(setting('nama_desa')) ?>"></div>
  <div class="map-panel glass">
    <h3>Peta Desa <?= e(setting('nama_desa')) ?></h3>
    <p>Kantor Desa: <?= e(setting('lat')) ?>, <?= e(setting('lng')) ?></p>
    <label><input type="checkbox" data-layer="places" checked> Fasilitas & tempat penting</label>
    <label><input type="checkbox" data-layer="laporan" checked> Laporan warga</label>
    <label class="muted-light"><input type="checkbox" disabled> Batas desa (menunggu data)</label>
  </div>
  <div class="map-controls glass">
    <button type="button" data-map="tilt" title="Mode 3D (miring)">3D</button>
    <button type="button" data-map="home" title="Kembali ke kantor desa">⌖</button>
  </div>
  <a class="btn btn-glass map-open" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query=<?= e(setting('lat')) ?>,<?= e(setting('lng')) ?>">Buka di Google Maps →</a>
</section>
