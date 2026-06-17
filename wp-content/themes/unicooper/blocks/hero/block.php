<?php
$bg      = $attributes['bgImage']           ?? '';
$eyebrow = $attributes['eyebrow']           ?? '';
$title   = $attributes['title']             ?? '';
$desc    = $attributes['description']       ?? '';
$cta_pl  = $attributes['ctaPrimaryLabel']   ?? '';
$cta_pu  = $attributes['ctaPrimaryUrl']     ?? '';
$cta_sl  = $attributes['ctaSecondaryLabel'] ?? '';
$cta_su  = $attributes['ctaSecondaryUrl']   ?? '';
$panel   = $attributes['panelType']         ?? 'none';
$ptxt    = $attributes['panelText']         ?? '';

$style     = $bg ? ' style="--hero-image: url(' . esc_url($bg) . ')"' : '';
$has_panel = $panel !== 'none';
?>
<section class="hero<?= $has_panel ? ' hero-grid' : '' ?>"<?= $style ?>>
  <div class="hero-content">
    <?php if ($eyebrow): ?><p class="eyebrow"><?= esc_html($eyebrow) ?></p><?php endif; ?>
    <h1><?= esc_html($title) ?></h1>
    <?php if ($desc): ?><p class="lead"><?= nl2br(esc_html($desc)) ?></p><?php endif; ?>
    <?php if ($cta_pl || $cta_sl): ?>
    <div class="hero-ctas">
      <?php if ($cta_pl): ?><a class="button primary" href="<?= esc_url($cta_pu ?: '#') ?>"><?= esc_html($cta_pl) ?></a><?php endif; ?>
      <?php if ($cta_sl): ?><a class="button secondary" href="<?= esc_url($cta_su ?: '#') ?>"><?= esc_html($cta_sl) ?></a><?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php if ($has_panel): ?>
  <div class="hero-panel">
    <?php if ($panel === 'text' && $ptxt): ?>
      <?php echo wpautop(esc_html($ptxt)); ?>
    <?php elseif ($panel === 'metrics'): ?>
      <div class="metric-grid">
        <?php for ($i = 1; $i <= 4; $i++):
          $val   = $attributes['metric' . $i . 'Val']   ?? '';
          $label = $attributes['metric' . $i . 'Label'] ?? '';
          if (!$val) continue;
        ?>
          <div class="metric">
            <span class="metric-val"><?= esc_html($val) ?></span>
            <span class="metric-label"><?= esc_html($label) ?></span>
          </div>
        <?php endfor; ?>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</section>
