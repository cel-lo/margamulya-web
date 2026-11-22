<?php
// Grafik batang horizontal. $items: data_items, $tone: kelas warna, $neutral: tanpa penekanan
$max = max(array_map(fn($i) => (float)$i['value'], $items) ?: [1]) ?: 1;
?>
<div class="bars <?= e($tone ?? '') ?>">
  <?php foreach ($items as $k => $it): $pct = round(((float)$it['value'] / $max) * 100, 1); ?>
    <div class="bar-row" style="--i:<?= $k ?>">
      <span class="bar-label"><?= e($it['label']) ?></span>
      <span class="bar-track"><span class="bar-fill" style="--w:<?= max($pct, $it['value'] > 0 ? 1.2 : 0) ?>%"></span></span>
      <span class="bar-val"><?= num($it['value']) ?> <?= e($it['unit']) ?></span>
    </div>
  <?php endforeach; ?>
</div>
