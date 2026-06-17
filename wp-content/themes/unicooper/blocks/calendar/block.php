<?php
$eyebrow = $attributes['eyebrow']     ?? '';
$title   = $attributes['title']       ?? '';
$desc    = $attributes['description'] ?? '';
$events  = uc_get_eventos();
?>
<section class="section">
  <div class="wrap">
    <?php if ($eyebrow || $title || $desc): ?>
    <div class="section-head">
      <?php if ($eyebrow): ?><p class="eyebrow"><?= esc_html($eyebrow) ?></p><?php endif; ?>
      <?php if ($title): ?><h2><?= esc_html($title) ?></h2><?php endif; ?>
      <?php if ($desc): ?><p class="lead"><?= esc_html($desc) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <?= uc_render_calendar($events) ?>
  </div>
</section>
