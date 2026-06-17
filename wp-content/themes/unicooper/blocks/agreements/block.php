<?php
$mode    = $attributes['mode']        ?? 'completo';
$eyebrow = $attributes['eyebrow']     ?? '';
$title   = $attributes['title']       ?? '';
$desc    = $attributes['description'] ?? '';
$cta_l   = $attributes['ctaLabel']    ?? '';
$cta_u   = $attributes['ctaUrl']      ?? '';
$band    = !empty($attributes['band']);
$items   = uc_get_convenios(true);

if ($mode === 'resumido') {
    $items = array_slice($items, 0, 3);
}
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

    <?php if ($mode === 'completo'): ?>
      <?php
      $cities = [];
      foreach ($items as $item) {
          foreach (array_map('trim', preg_split('/,|\se\s|\/|;/i', $item['city'])) as $loc) {
              if ($loc) $cities[$loc] = true;
          }
      }
      ksort($cities);
      ?>
      <div class="agreements-filter">
        <input type="text" id="uc-search" placeholder="Buscar convênio…" class="filter-input">
        <select id="uc-city">
          <option value="Todos">Todas as cidades</option>
          <?php foreach (array_keys($cities) as $c): ?>
            <option value="<?= esc_attr($c) ?>"><?= esc_html($c) ?></option>
          <?php endforeach; ?>
        </select>
        <select id="uc-instrumentation">
          <option value="Todos">Instrumentação: Todos</option>
          <option value="Sim">Sim</option>
          <option value="Não">Não</option>
        </select>
        <select id="uc-audit">
          <option value="Todos">Auditoria: Todos</option>
          <option value="Sim">Sim</option>
          <option value="Não">Não</option>
        </select>
      </div>
      <div id="uc-convenios-list" class="agreements-grid">
        <?php foreach ($items as $item): echo uc_render_convenio_card($item); endforeach; ?>
      </div>
      <script>window.UC_CONVENIOS = <?= wp_json_encode(array_values($items), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;</script>
      <?php wp_enqueue_script('uc-convenios', get_theme_file_uri('assets/convenios.js'), [], '1.0', true); ?>
    <?php else: ?>
      <div class="cards">
        <?php foreach ($items as $item): echo uc_render_convenio_card($item); endforeach; ?>
      </div>
      <?php if ($cta_l): ?>
      <p class="cta-center">
        <a class="button primary" href="<?= esc_url($cta_u ?: '#') ?>"><?= esc_html($cta_l) ?></a>
      </p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
