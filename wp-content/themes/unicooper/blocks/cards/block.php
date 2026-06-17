<?php
$eyebrow    = $attributes['eyebrow'] ?? '';
$title      = $attributes['title']   ?? '';
$band       = !empty($attributes['band']);
$card_items = $attributes['cards']   ?? [];
if (!$card_items) return;
?>
<section class="section<?= $band ? ' band' : '' ?>">
  <div class="wrap">
    <?php if ($eyebrow || $title): ?>
    <div class="section-head">
      <?php if ($eyebrow): ?><p class="eyebrow"><?= esc_html($eyebrow) ?></p><?php endif; ?>
      <?php if ($title): ?><h2><?= esc_html($title) ?></h2><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="cards">
      <?php foreach ($card_items as $card):
        $tag   = $card['tag']         ?? '';
        $ctitle= $card['title']       ?? '';
        $desc  = $card['description'] ?? '';
        $cta_l = $card['ctaLabel']    ?? '';
        $cta_u = $card['ctaUrl']      ?? '';
      ?>
      <article class="card">
        <?php if ($tag): ?><span class="tag"><?= esc_html($tag) ?></span><?php endif; ?>
        <h3><?= esc_html($ctitle) ?></h3>
        <?php if ($desc): ?><p><?= nl2br(esc_html($desc)) ?></p><?php endif; ?>
        <?php if ($cta_l): ?>
          <a class="button primary" href="<?= esc_url($cta_u ?: '#') ?>"><?= esc_html($cta_l) ?></a>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
