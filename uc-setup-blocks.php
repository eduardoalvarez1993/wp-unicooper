<?php
/**
 * Setup único — popula as páginas do Unicooper com blocos Gutenberg nativos.
 * Acesse UMA VEZ: http://unicooper-local/uc-setup-blocks.php
 * Delete este arquivo após executar.
 */

if (!file_exists(__DIR__ . '/wp-load.php')) {
    die('Coloque este arquivo na raiz do WordPress (onde está o wp-load.php).');
}
require_once __DIR__ . '/wp-load.php';

if (!is_user_logged_in() || !current_user_can('manage_options')) {
    wp_die('Faça login como administrador antes. <a href="' . wp_login_url(esc_url($_SERVER['REQUEST_URI'])) . '">Login</a>');
}

$run     = isset($_POST['run']) && wp_verify_nonce($_POST['_nonce'] ?? '', 'uc_setup_blocks');
$results = [];

/* ── helpers ──────────────────────────────────────────────── */

function uc_blk(string $name, array $attrs = []): string {
    $json = $attrs ? ' ' . wp_json_encode($attrs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
    return '<!-- wp:' . $name . $json . ' /-->';
}

function uc_save(string $slug, string $content, bool $is_front = false): array {
    if ($is_front) {
        $pid  = (int) get_option('page_on_front');
        $page = $pid ? get_post($pid) : get_page_by_path('home');
    } else {
        $page = get_page_by_path($slug);
    }

    $label = $is_front ? 'Home (página inicial)' : $slug;

    if (!$page) {
        return ['label' => $label, 'status' => 'not_found', 'id' => null];
    }

    $ok = wp_update_post(['ID' => $page->ID, 'post_content' => $content], true);

    return is_wp_error($ok)
        ? ['label' => $label, 'status' => 'error',   'id' => $page->ID, 'err' => $ok->get_error_message()]
        : ['label' => $label, 'status' => 'updated', 'id' => $page->ID];
}

/* ── execução ─────────────────────────────────────────────── */

if ($run) {

    $contact   = get_option('uc_contact', []);
    $wa_digits = preg_replace('/\D/', '', $contact['whatsapp'] ?? '');
    $wa_url    = $wa_digits ? 'https://wa.me/' . $wa_digits : '';

    $p_area      = get_permalink(get_page_by_path('area-do-cooperado')) ?: '/area-do-cooperado';
    $p_convenios = get_permalink(get_page_by_path('convenios'))         ?: '/convenios';
    $p_contato   = get_permalink(get_page_by_path('contato'))           ?: '/contato';

    /* ── HOME ───────────────────────────────────────────── */
    $results[] = uc_save('', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'            => 'Cooperativismo moderno',
            'title'              => 'Bem Vindos à Unicooper Cooperativa de Médicos',
            'description'        => 'O cooperativismo faz surgir nos associados espírito de equipe, compartilhamento de valores e objetivos.',
            'ctaPrimaryLabel'    => 'Quero me cooperar',
            'ctaPrimaryUrl'      => $p_area,
            'ctaSecondaryLabel'  => $wa_url ? 'Falar no WhatsApp' : '',
            'ctaSecondaryUrl'    => $wa_url,
            'panelType'          => 'metrics',
            'metric1Val'   => '+20',  'metric1Label' => 'Anos de atuação cooperativa',
            'metric2Val'   => '72h',  'metric2Label' => 'Prazo de retorno do SAC',
            'metric3Val'   => '2026', 'metric3Label' => 'Calendário de repasses',
            'metric4Val'   => 'MG',   'metric4Label' => 'Atendimento em Belo Horizonte',
        ]),

        uc_blk('unicooper/cta-split', [
            'eyebrow'     => 'Sobre',
            'title'       => 'Cooperativismo médico com retorno justo',
            'description' => 'A Unicooper fortalece a classe médica por meio da cooperação, da organização dos processos e da valorização do trabalho junto a convênios e operadoras.',
        ]),

        uc_blk('unicooper/benefits', [
            'eyebrow'     => 'Benefícios',
            'title'       => 'Vantagens para cooperados',
            'description' => 'Benefícios pensados para fortalecer a rotina do médico cooperado.',
            'band'        => true,
        ]),

        uc_blk('unicooper/agreements', [
            'mode'        => 'resumido',
            'eyebrow'     => 'Convênios',
            'title'       => 'Destaques de parceiros',
            'description' => 'Informações organizadas para orientar o atendimento e o faturamento junto aos convênios.',
            'ctaLabel'    => 'Ver todos os convênios',
            'ctaUrl'      => $p_convenios,
        ]),

        uc_blk('unicooper/cta-split', [
            'eyebrow'          => 'Área do Cooperado',
            'title'            => 'Portal do Cooperado',
            'description'      => 'Encontre orientações para adesão, acesso ao portal, cadastro de pessoa jurídica, acompanhamento de repasse, sistema de consultório e documentos oficiais.',
            'ctaPrimaryLabel'  => 'Ver área do cooperado',
            'ctaPrimaryUrl'    => $p_area,
            'band'             => true,
        ]),

    ]), true);

    /* ── INSTITUCIONAL ──────────────────────────────────── */
    $results[] = uc_save('institucional', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'     => 'Institucional',
            'title'       => 'Cooperação com transparência, proximidade e propósito',
            'description' => 'Unimos médicos cooperados em uma estrutura organizada, transparente e comprometida com a valorização do trabalho médico.',
        ]),

        uc_blk('unicooper/cta-split', [
            'eyebrow'     => 'Quem somos',
            'title'       => 'União médica com gestão cooperativa',
            'description' => 'A Unicooper reúne médicos de Belo Horizonte em uma estrutura cooperativa com foco na valorização do trabalho médico junto a convênios e operadoras.',
        ]),

        uc_blk('unicooper/cards', [
            'band'  => true,
            'cards' => [
                ['tag' => 'Negócio',  'title' => 'Negócio',  'description' => 'Cooperativa médica que une profissionais para fortalecer o atendimento com qualidade e ética.', 'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Missão',   'title' => 'Missão',   'description' => 'Valorizar a atividade médica e a qualidade de vida dos cooperados e da sociedade.',              'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Visão',    'title' => 'Visão',    'description' => 'Ser referência em cooperativismo médico em Minas Gerais.',                                        'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Valores',  'title' => 'Valores',  'description' => 'Ética, transparência, responsabilidade social e valorização do cooperado.',                       'ctaLabel' => '', 'ctaUrl' => ''],
            ],
        ]),

        uc_blk('unicooper/cta-split', [
            'eyebrow'     => 'Classe médica',
            'title'       => 'Fortalecimento pelo cooperativismo',
            'description' => 'O cooperativismo faz surgir nos associados espírito de equipe, compartilhamento de valores e objetivos comuns.',
        ]),

        uc_blk('unicooper/directors', [
            'title' => 'Diretoria',
            'term'  => 'Diretoria 2026/2029',
        ]),

    ]));

    /* ── CONVÊNIOS ──────────────────────────────────────── */
    $results[] = uc_save('convenios', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'     => 'Convênios',
            'title'       => 'Parcerias ativas para ampliar o cuidado',
            'description' => 'Consulte orientações por categoria e acompanhe informações importantes para atendimento e faturamento.',
        ]),

        uc_blk('unicooper/agreements', [
            'mode'    => 'completo',
            'eyebrow' => 'Convênios',
        ]),

    ]));

    /* ── VANTAGENS ──────────────────────────────────────── */
    $results[] = uc_save('vantagens', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'     => 'Vantagens',
            'title'       => 'Benefícios pensados para cooperados',
            'description' => 'Benefícios e diferenciais para apoiar o médico cooperado no dia a dia.',
        ]),

        uc_blk('unicooper/benefits', [
            'eyebrow' => 'Lista de benefícios',
            'title'   => 'O que o cooperado encontra aqui',
            'band'    => false,
        ]),

    ]));

    /* ── ÁREA DO COOPERADO ──────────────────────────────── */
    $results[] = uc_save('area-do-cooperado', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'     => 'Área do Cooperado',
            'title'       => 'Acessos e orientações para médicos cooperados',
            'description' => 'Encontre orientações para adesão, acesso ao portal, cadastro de pessoa jurídica, acompanhamento de repasse, sistema de consultório e documentos oficiais.',
        ]),

        uc_blk('unicooper/cards', [
            'cards' => [
                ['tag' => 'Como se cooperar',   'title' => 'Cartilha de adesão',    'description' => '', 'ctaLabel' => 'Falar com atendimento', 'ctaUrl' => $p_contato],
                ['tag' => 'Pessoa Jurídica',    'title' => 'Cadastro de PJ',        'description' => '', 'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Repasse',            'title' => 'Acompanhamento online', 'description' => '', 'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Consultório Médico', 'title' => 'Sistema de consultório','description' => '', 'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'Documentos',         'title' => 'Downloads',             'description' => '', 'ctaLabel' => '', 'ctaUrl' => ''],
                ['tag' => 'SAC Unicooper',      'title' => 'Dúvidas',               'description' => '', 'ctaLabel' => '', 'ctaUrl' => ''],
            ],
        ]),

    ]));

    /* ── CONTATO ────────────────────────────────────────── */
    $results[] = uc_save('contato', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'           => 'Contato',
            'title'             => 'Fale com a Unicooper',
            'description'       => 'Entre em contato com a Unicooper pelos canais oficiais de atendimento.',
            'ctaPrimaryLabel'   => $wa_url ? 'Conversar no WhatsApp' : '',
            'ctaPrimaryUrl'     => $wa_url,
        ]),

        uc_blk('unicooper/contact'),

    ]));

    /* ── LGPD ───────────────────────────────────────────── */
    $results[] = uc_save('lgpd', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'            => 'LGPD',
            'title'              => 'Compromisso com a privacidade dos dados',
            'description'        => 'A Unicooper valoriza a privacidade e a segurança das informações, em conformidade com a LGPD.',
            'ctaPrimaryLabel'    => 'Requisição do Titular',
            'ctaPrimaryUrl'      => '',
            'ctaSecondaryLabel'  => 'Canal de Denúncia',
            'ctaSecondaryUrl'    => '',
        ]),

    ]));

    /* ── CALENDÁRIO ─────────────────────────────────────── */
    $results[] = uc_save('calendario', implode("\n\n", [

        uc_blk('unicooper/hero', [
            'eyebrow'     => 'Calendário de Repasse',
            'title'       => 'Calendário de repasses para cooperados',
            'description' => 'Consulte as datas e observações de repasse para acompanhar sua programação financeira.',
        ]),

        uc_blk('unicooper/calendar', [
            'eyebrow' => 'Calendário',
            'title'   => 'Calendário de Repasses',
        ]),

    ]));

} // end if $run

/* ── UI ───────────────────────────────────────────────────── */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Unicooper — Setup Blocos</title>
<style>
  * { box-sizing: border-box; }
  body { font-family: system-ui, sans-serif; max-width: 680px; margin: 48px auto; padding: 0 20px; color: #183650; }
  h1   { font-size: 24px; margin-bottom: 4px; }
  p.sub { color: #5d7183; margin: 0 0 28px; font-size: 14px; }
  .warn { background: #fff8e1; border: 1px solid #ffc107; border-radius: 8px; padding: 16px 18px; margin-bottom: 24px; font-size: 14px; line-height: 1.6; }
  .pages { background: #f4f8fb; border: 1px solid rgba(24,54,80,.1); border-radius: 8px; padding: 16px 18px; margin-bottom: 24px; font-size: 14px; }
  .pages ul { margin: 8px 0 0; padding-left: 20px; }
  .pages li { margin: 4px 0; }
  .btn  { background: #1871b7; color: white; border: none; padding: 13px 28px; border-radius: 8px; font-size: 15px; font-weight: 700; cursor: pointer; }
  .btn:hover { background: #1560a0; }
  .result { display: flex; align-items: center; gap: 10px; padding: 10px 14px; border-radius: 6px; margin: 6px 0; font-size: 14px; }
  .updated   { background: #d4edda; color: #155724; }
  .not_found { background: #fff3cd; color: #856404; }
  .error     { background: #f8d7da; color: #721c24; }
  .result a  { color: inherit; font-weight: 700; margin-left: auto; }
  .delete { background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 14px 18px; margin-top: 28px; font-size: 13px; }
  code { background: rgba(0,0,0,.07); border-radius: 4px; padding: 2px 6px; font-size: 12px; }
</style>
</head>
<body>

<h1>Unicooper — Populando páginas com blocos</h1>

<?php if (!$run): ?>

<p class="sub">Este script popula cada página WordPress com os blocos Gutenberg correspondentes.</p>

<div class="warn">
  <strong>⚠ Atenção:</strong> O conteúdo atual das páginas abaixo será <strong>substituído</strong>.
  Execute apenas uma vez e delete o arquivo logo em seguida.
</div>

<div class="pages">
  <strong>Páginas que serão atualizadas:</strong>
  <ul>
    <li>Home (página inicial)</li>
    <li>institucional</li>
    <li>convenios</li>
    <li>vantagens</li>
    <li>area-do-cooperado</li>
    <li>contato</li>
    <li>lgpd</li>
    <li>calendario</li>
  </ul>
</div>

<form method="post">
  <?php wp_nonce_field('uc_setup_blocks', '_nonce'); ?>
  <button type="submit" name="run" value="1" class="btn">Executar setup →</button>
</form>

<?php else: ?>

<h2 style="margin-bottom:12px">Resultado</h2>

<?php foreach ($results as $r): ?>
<div class="result <?= esc_attr($r['status']) ?>">
  <?php
  $icons  = ['updated' => '✅', 'not_found' => '⚠', 'error' => '❌'];
  $labels = ['updated' => 'Atualizado', 'not_found' => 'Página não encontrada (verifique o slug)', 'error' => 'Erro'];
  echo $icons[$r['status']] . ' <strong>' . esc_html($r['label']) . '</strong> — ' . $labels[$r['status']];
  if (!empty($r['err'])) echo ': ' . esc_html($r['err']);
  if ($r['id'] && $r['status'] === 'updated') {
      echo ' <a href="' . esc_url(get_edit_post_link($r['id'])) . '" target="_blank">Abrir editor →</a>';
  }
  ?>
</div>
<?php endforeach; ?>

<div class="delete">
  <strong>Delete este arquivo agora.</strong> Ele não deve ficar acessível publicamente.<br>
  Caminho: <code><?= esc_html(__FILE__) ?></code>
</div>

<?php endif; ?>

</body>
</html>
