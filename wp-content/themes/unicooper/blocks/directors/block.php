<?php
$title     = $attributes['title'] ?? 'Diretoria';
$term      = $attributes['term']  ?? '';
$directors = uc_get_diretores();
if (!$directors) return;
?>
<section class="section band">
  <div class="wrap">
    <div class="section-head">
      <?php if ($term): ?><p class="eyebrow"><?= esc_html($term) ?></p><?php endif; ?>
      <h2><?= esc_html($title) ?></h2>
    </div>
    <div class="cards directors-grid">
      <?php foreach ($directors as $d): echo uc_render_diretor_card($d); endforeach; ?>
    </div>
  </div>
</section>
