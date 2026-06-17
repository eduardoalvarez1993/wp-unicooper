<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="https://unicooper.coop.br/wp-content/uploads/2019/02/Logo-Unicooper-logo-site.png" type="image/png">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <nav class="nav">
    <a class="brand" href="<?php echo home_url('/'); ?>">
      <img class="brand-mark" src="https://unicooper.coop.br/wp-content/uploads/2019/02/Logo-Unicooper-logo-site.png" alt="Unicooper">
    </a>
    <button class="nav-toggle" type="button" aria-label="Abrir menu" id="nav-toggle"><span></span></button>
    <div class="nav-links" id="nav-links">
      <?php
      $current = get_queried_object();
      $pages = [
        'institucional'      => 'Institucional',
        'vantagens'          => 'Vantagens',
        'convenios'          => 'Convênios',
        'area-do-cooperado'  => 'Área do Cooperado',
        'calendario'         => 'Calendário',
        'contato'            => 'Contato',
        'lgpd'               => 'LGPD',
      ];
      foreach ($pages as $slug => $label):
        $page = get_page_by_path($slug);
        if (!$page) continue;
        $active = ($current instanceof WP_Post && $current->ID === $page->ID) ? ' class="active"' : '';
        echo '<a href="' . get_permalink($page->ID) . '"' . $active . '>' . esc_html($label) . '</a>';
      endforeach;
      ?>
    </div>
  </nav>
</header>

<script>
(function(){
  var t = document.getElementById('nav-toggle');
  var l = document.getElementById('nav-links');
  if(t && l) t.addEventListener('click', function(){ l.classList.toggle('open'); });
})();
</script>
