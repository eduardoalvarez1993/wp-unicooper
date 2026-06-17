<?php get_header(); ?>

<main>
  <section class="hero">
    <div class="hero-grid">
      <div>
        <p class="eyebrow">Erro 404</p>
        <h1>Página não encontrada</h1>
        <p class="lead">O endereço que você acessou não existe. Verifique o link ou volte para a página inicial.</p>
        <div class="hero-actions">
          <a class="button primary" href="<?php echo home_url('/'); ?>">Voltar para o início</a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>
