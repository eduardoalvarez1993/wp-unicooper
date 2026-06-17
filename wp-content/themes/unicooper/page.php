<?php get_header(); ?>

<main>
  <section class="hero">
    <div class="hero-grid">
      <div>
        <p class="eyebrow">Unicooper</p>
        <h1><?php the_title(); ?></h1>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="wrap">
      <?php the_content(); ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
