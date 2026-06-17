<?php
$eyebrow = $attributes['eyebrow']     ?? 'Benefícios';
$title   = $attributes['title']       ?? '';
$desc    = $attributes['description'] ?? '';
$band    = !empty($attributes['band']);
$items   = uc_get_vantagens();
if (!$items) return;
?>
<section class="section<?= $band ? ' band' : '' ?>">
  <div class="wrap">
    <?php if ($eyebrow || $title || $desc): ?>
    <div class="section-head">
      <?php if ($eyebrow): ?><p class="eyebrow"><?= esc_html($eyebrow) ?></p><?php endif; ?>
      <?php if ($title): ?><h2><?= esc_html($title) ?></h2><?php endif; ?>
      <?php if ($desc): ?><p class="lead"><?= esc_html($desc) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="cards benefits-grid">
      <?php foreach ($items as $item): echo uc_render_vantagem_card($item); endforeach; ?>
    </div>
  </div>
</section>
