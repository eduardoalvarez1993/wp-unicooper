<?php
$eyebrow = $attributes['eyebrow']           ?? '';
$title   = $attributes['title']             ?? '';
$desc    = $attributes['description']       ?? '';
$cta_pl  = $attributes['ctaPrimaryLabel']   ?? '';
$cta_pu  = $attributes['ctaPrimaryUrl']     ?? '';
$cta_sl  = $attributes['ctaSecondaryLabel'] ?? '';
$cta_su  = $attributes['ctaSecondaryUrl']   ?? '';
$band    = !empty($attributes['band']);
?>
<section class="section<?= $band ? ' band' : '' ?>">
  <div class="wrap split">
    <div>
      <?php if ($eyebrow): ?><p class="eyebrow"><?= esc_html($eyebrow) ?></p><?php endif; ?>
      <h2><?= esc_html($title) ?></h2>
      <?php if ($desc): ?><p><?= nl2br(esc_html($desc)) ?></p><?php endif; ?>
      <?php if ($cta_pl || $cta_sl): ?>
      <div class="cta-row">
        <?php if ($cta_pl): ?><a class="button primary" href="<?= esc_url($cta_pu ?: '#') ?>"><?= esc_html($cta_pl) ?></a><?php endif; ?>
        <?php if ($cta_sl): ?><a class="button secondary" href="<?= esc_url($cta_su ?: '#') ?>"><?= esc_html($cta_sl) ?></a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
    <div></div>
  </div>
</section>
