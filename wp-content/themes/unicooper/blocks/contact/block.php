<?php
$c = get_option('uc_contact', []);

$map = [
    'address'  => ['Endereço',    'Onde estamos'],
    'phone'    => ['Telefone',    'Telefone'],
    'whatsapp' => ['WhatsApp',    'WhatsApp'],
    'email'    => ['E-mail',      'E-mail'],
    'cnpj'     => ['CNPJ',        'Cadastro nacional'],
    'hours'    => ['Atendimento', 'Horários'],
];

$cards = [];
foreach ($map as $key => [$tag, $title]) {
    $val = $c[$key] ?? '';
    if ($val) {
        $cards[] = ['tag' => $tag, 'title' => $title, 'description' => $val];
    }
}
if (!$cards) return;
?>
<section class="section">
  <div class="wrap">
    <div class="cards">
      <?php foreach ($cards as $card): ?>
      <article class="card">
        <span class="tag"><?= esc_html($card['tag']) ?></span>
        <h3><?= esc_html($card['title']) ?></h3>
        <p><?= nl2br(esc_html($card['description'])) ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
