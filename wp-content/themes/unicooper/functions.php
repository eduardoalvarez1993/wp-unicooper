<?php
defined('ABSPATH') || exit;

/* ──────────────────────────────────────────
   THEME SETUP
────────────────────────────────────────── */
add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_editor_style(get_stylesheet_uri());
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('unicooper-style', get_stylesheet_uri(), [], '1.3');
});

/* ──────────────────────────────────────────
   CUSTOM POST TYPES
────────────────────────────────────────── */
add_action('init', function () {
    register_post_type('uc_convenio', [
        'labels'       => ['name' => 'Convênios', 'singular_name' => 'Convênio', 'add_new_item' => 'Adicionar Convênio', 'edit_item' => 'Editar Convênio'],
        'public'       => true,
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail'],
        'menu_icon'    => 'dashicons-networking',
        'has_archive'  => false,
        'rewrite'      => ['slug' => 'convenios'],
    ]);

    register_post_type('uc_vantagem', [
        'labels'       => ['name' => 'Vantagens', 'singular_name' => 'Vantagem', 'add_new_item' => 'Adicionar Vantagem', 'edit_item' => 'Editar Vantagem'],
        'public'       => true,
        'show_in_rest' => true,
        'supports'     => ['title', 'editor', 'thumbnail'],
        'menu_icon'    => 'dashicons-star-filled',
        'has_archive'  => false,
    ]);

    register_post_type('uc_diretor', [
        'labels'       => ['name' => 'Diretores', 'singular_name' => 'Diretor', 'add_new_item' => 'Adicionar Diretor', 'edit_item' => 'Editar Diretor'],
        'public'       => true,
        'show_in_rest' => true,
        'supports'     => ['title', 'thumbnail'],
        'menu_icon'    => 'dashicons-businessperson',
        'has_archive'  => false,
    ]);

    register_post_type('uc_evento', [
        'labels'       => ['name' => 'Calendário', 'singular_name' => 'Evento', 'add_new_item' => 'Adicionar Evento', 'edit_item' => 'Editar Evento'],
        'public'       => true,
        'show_in_rest' => true,
        'supports'     => ['title'],
        'menu_icon'    => 'dashicons-calendar-alt',
        'has_archive'  => false,
    ]);

});

/* ──────────────────────────────────────────
   META BOXES (CPTs existentes)
────────────────────────────────────────── */
add_action('add_meta_boxes', function () {
    add_meta_box('uc_convenio_meta', 'Dados do Convênio', 'uc_render_convenio_meta', 'uc_convenio', 'normal', 'high');
    add_meta_box('uc_vantagem_meta', 'Dados da Vantagem', 'uc_render_vantagem_meta', 'uc_vantagem', 'normal', 'high');
    add_meta_box('uc_diretor_meta',  'Dados do Diretor',  'uc_render_diretor_meta',  'uc_diretor',  'normal', 'high');
    add_meta_box('uc_evento_meta',   'Dados do Evento',   'uc_render_evento_meta',   'uc_evento',   'normal', 'high');
});

function uc_meta_field($label, $name, $value, $type = 'text') {
    echo '<p><label style="font-weight:600;display:block;margin-bottom:4px">' . esc_html($label) . '</label>';
    if ($type === 'textarea') {
        echo '<textarea name="' . esc_attr($name) . '" style="width:100%;min-height:80px">' . esc_textarea($value) . '</textarea>';
    } else {
        echo '<input type="' . esc_attr($type) . '" name="' . esc_attr($name) . '" value="' . esc_attr($value) . '" style="width:100%">';
    }
    echo '</p>';
}

function uc_render_convenio_meta($post) {
    wp_nonce_field('uc_convenio_save', 'uc_convenio_nonce');
    $m = fn($k) => get_post_meta($post->ID, $k, true);
    uc_meta_field('Categoria', '_uc_category', $m('_uc_category'));
    uc_meta_field('Cidade', '_uc_city', $m('_uc_city'));
    uc_meta_field('Unidade', '_uc_unit', $m('_uc_unit'));
    uc_meta_field('Seção', '_uc_section', $m('_uc_section'));
    uc_meta_field('Regras / Alerta', '_uc_rules', $m('_uc_rules'), 'textarea');
    uc_meta_field('Link externo', '_uc_link', $m('_uc_link'), 'url');
    uc_meta_field('URL da imagem/logo', '_uc_image_url', $m('_uc_image_url'), 'url');
    echo '<p><label style="font-weight:600"><input type="checkbox" name="_uc_allows_instrumentation" value="1" ' . checked($m('_uc_allows_instrumentation'), '1', false) . '> Permite instrumentação</label></p>';
    echo '<p><label style="font-weight:600"><input type="checkbox" name="_uc_requires_onsite_audit" value="1" ' . checked($m('_uc_requires_onsite_audit'), '1', false) . '> Exige auditoria in loco</label></p>';
    echo '<p><label style="font-weight:600"><input type="checkbox" name="_uc_active" value="1" ' . checked($m('_uc_active') !== '0' ? '1' : '0', '1', false) . '> Ativo</label></p>';
}

function uc_render_vantagem_meta($post) {
    wp_nonce_field('uc_vantagem_save', 'uc_vantagem_nonce');
    uc_meta_field('URL da imagem', '_uc_image_url', get_post_meta($post->ID, '_uc_image_url', true), 'url');
}

function uc_render_diretor_meta($post) {
    wp_nonce_field('uc_diretor_save', 'uc_diretor_nonce');
    $m = fn($k) => get_post_meta($post->ID, $k, true);
    uc_meta_field('Cargo', '_uc_role', $m('_uc_role'));
    uc_meta_field('URL da foto', '_uc_photo_url', $m('_uc_photo_url'), 'url');
    uc_meta_field('Ordem', '_uc_order', $m('_uc_order'), 'number');
}

function uc_render_evento_meta($post) {
    wp_nonce_field('uc_evento_save', 'uc_evento_nonce');
    $m = fn($k) => get_post_meta($post->ID, $k, true);
    uc_meta_field('Data (DD/MM/AAAA)', '_uc_date', $m('_uc_date'));
    echo '<p><label style="font-weight:600;display:block;margin-bottom:4px">Tipo</label><select name="_uc_type" style="width:100%">';
    foreach (['repasse' => 'Repasse médico', 'devolucao' => 'Devolução de INSS'] as $val => $label) {
        echo '<option value="' . esc_attr($val) . '" ' . selected($m('_uc_type'), $val, false) . '>' . esc_html($label) . '</option>';
    }
    echo '</select></p>';
}

add_action('save_post', function ($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $type = get_post_type($post_id);

    if ($type === 'uc_convenio' && isset($_POST['uc_convenio_nonce']) && wp_verify_nonce($_POST['uc_convenio_nonce'], 'uc_convenio_save')) {
        foreach (['_uc_category', '_uc_city', '_uc_unit', '_uc_section', '_uc_rules', '_uc_link', '_uc_image_url'] as $f) {
            update_post_meta($post_id, $f, sanitize_text_field($_POST[$f] ?? ''));
        }
        update_post_meta($post_id, '_uc_allows_instrumentation', isset($_POST['_uc_allows_instrumentation']) ? '1' : '0');
        update_post_meta($post_id, '_uc_requires_onsite_audit',  isset($_POST['_uc_requires_onsite_audit'])  ? '1' : '0');
        update_post_meta($post_id, '_uc_active', isset($_POST['_uc_active']) ? '1' : '0');
    }
    if ($type === 'uc_vantagem' && isset($_POST['uc_vantagem_nonce']) && wp_verify_nonce($_POST['uc_vantagem_nonce'], 'uc_vantagem_save')) {
        update_post_meta($post_id, '_uc_image_url', esc_url_raw($_POST['_uc_image_url'] ?? ''));
    }
    if ($type === 'uc_diretor' && isset($_POST['uc_diretor_nonce']) && wp_verify_nonce($_POST['uc_diretor_nonce'], 'uc_diretor_save')) {
        update_post_meta($post_id, '_uc_role',      sanitize_text_field($_POST['_uc_role']      ?? ''));
        update_post_meta($post_id, '_uc_photo_url', esc_url_raw($_POST['_uc_photo_url']         ?? ''));
        update_post_meta($post_id, '_uc_order',     intval($_POST['_uc_order']                   ?? 0));
    }
    if ($type === 'uc_evento' && isset($_POST['uc_evento_nonce']) && wp_verify_nonce($_POST['uc_evento_nonce'], 'uc_evento_save')) {
        update_post_meta($post_id, '_uc_date', sanitize_text_field($_POST['_uc_date'] ?? ''));
        update_post_meta($post_id, '_uc_type', in_array($_POST['_uc_type'] ?? '', ['repasse', 'devolucao']) ? $_POST['_uc_type'] : 'repasse');
    }
});

/* ──────────────────────────────────────────
   SETTINGS PAGE — apenas Contato
────────────────────────────────────────── */
add_action('admin_menu', function () {
    add_options_page('Unicooper — Contato', 'Unicooper', 'manage_options', 'unicooper-settings', 'uc_settings_page');
});
add_action('admin_init', function () {
    register_setting('uc_contact_group', 'uc_contact', ['sanitize_callback' => fn($i) => is_array($i) ? array_map('sanitize_text_field', $i) : []]);
});

function uc_settings_page() { ?>
    <div class="wrap">
        <h1>Unicooper — Informações de Contato</h1>
        <p class="description">Alimenta o botão flutuante de WhatsApp.</p>
        <form method="post" action="options.php">
            <?php settings_fields('uc_contact_group'); $c = get_option('uc_contact', []); ?>
            <table class="form-table">
            <?php foreach (['address' => ['Endereço','text'], 'phone' => ['Telefone','text'], 'whatsapp' => ['WhatsApp (somente dígitos)','text'], 'email' => ['E-mail','text'], 'cnpj' => ['CNPJ','text'], 'hours' => ['Horários','textarea']] as $key => [$label, $type]):
                $val = $c[$key] ?? ''; ?>
            <tr><th><label for="uc_c_<?= esc_attr($key) ?>"><?= esc_html($label) ?></label></th><td>
            <?php if ($type === 'textarea'): ?>
                <textarea id="uc_c_<?= esc_attr($key) ?>" name="uc_contact[<?= esc_attr($key) ?>]" class="large-text" rows="3"><?= esc_textarea($val) ?></textarea>
            <?php else: ?>
                <input id="uc_c_<?= esc_attr($key) ?>" type="text" name="uc_contact[<?= esc_attr($key) ?>]" value="<?= esc_attr($val) ?>" class="large-text">
            <?php endif; ?>
            </td></tr>
            <?php endforeach; ?>
            </table>
            <?php submit_button('Salvar contato'); ?>
        </form>
    </div>
<?php }

/* ──────────────────────────────────────────
   HELPER FUNCTIONS
────────────────────────────────────────── */
function uc_contact_field(string $key, string $default = ''): string {
    return get_option('uc_contact', [])[$key] ?? $default;
}

function uc_whatsapp_url(): string {
    $w = preg_replace('/\D/', '', uc_contact_field('whatsapp'));
    return $w ? 'https://wa.me/' . $w : '#';
}

function uc_is_external(string $url): bool {
    if (!$url || $url === '#') return false;
    $host = wp_parse_url($url, PHP_URL_HOST);
    return $host && $host !== wp_parse_url(home_url(), PHP_URL_HOST);
}

function uc_get_vantagens(): array {
    $q = new WP_Query(['post_type' => 'uc_vantagem', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order', 'order' => 'ASC']);
    return array_map(fn($p) => [
        'title'       => $p->post_title,
        'description' => $p->post_content ? wp_strip_all_tags($p->post_content) : get_post_meta($p->ID, '_uc_description', true),
        'imageUrl'    => get_post_meta($p->ID, '_uc_image_url', true),
    ], $q->posts);
}

function uc_get_convenios(bool $active_only = true): array {
    $q = new WP_Query(['post_type' => 'uc_convenio', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'menu_order title', 'order' => 'ASC']);
    $items = [];
    foreach ($q->posts as $p) {
        $active = get_post_meta($p->ID, '_uc_active', true);
        if ($active_only && $active === '0') continue;
        $items[] = [
            'id'                    => $p->ID,
            'name'                  => $p->post_title,
            'description'           => wp_strip_all_tags($p->post_content),
            'category'              => get_post_meta($p->ID, '_uc_category', true),
            'city'                  => get_post_meta($p->ID, '_uc_city', true),
            'unit'                  => get_post_meta($p->ID, '_uc_unit', true),
            'section'               => get_post_meta($p->ID, '_uc_section', true),
            'rules'                 => get_post_meta($p->ID, '_uc_rules', true),
            'link'                  => get_post_meta($p->ID, '_uc_link', true),
            'imageUrl'              => get_post_meta($p->ID, '_uc_image_url', true),
            'allowsInstrumentation' => get_post_meta($p->ID, '_uc_allows_instrumentation', true) === '1',
            'requiresOnsiteAudit'   => get_post_meta($p->ID, '_uc_requires_onsite_audit', true) === '1',
            'active'                => $active !== '0',
        ];
    }
    return $items;
}

function uc_get_diretores(): array {
    $q = new WP_Query(['post_type' => 'uc_diretor', 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => 'meta_value_num', 'meta_key' => '_uc_order', 'order' => 'ASC']);
    return array_map(fn($p) => [
        'name'     => $p->post_title,
        'role'     => get_post_meta($p->ID, '_uc_role', true),
        'photoUrl' => get_post_meta($p->ID, '_uc_photo_url', true),
    ], $q->posts);
}

function uc_get_eventos(): array {
    $q = new WP_Query(['post_type' => 'uc_evento', 'posts_per_page' => -1, 'post_status' => 'publish', 'meta_key' => '_uc_date', 'orderby' => 'meta_value', 'order' => 'ASC']);
    return array_map(fn($p) => [
        'label' => $p->post_title,
        'date'  => get_post_meta($p->ID, '_uc_date', true),
        'type'  => get_post_meta($p->ID, '_uc_type', true) ?: 'repasse',
    ], $q->posts);
}

function uc_render_vantagem_card(array $item): string {
    $has_image = filter_var($item['imageUrl'], FILTER_VALIDATE_URL);
    $media = $has_image
        ? '<div class="benefit-media has-image"><img src="' . esc_attr($item['imageUrl']) . '" alt="" loading="lazy"></div>'
        : '<div class="benefit-media"></div>';
    return '<article class="card">' . $media . '<h3>' . esc_html($item['title']) . '</h3><p>' . esc_html($item['description']) . '</p></article>';
}

function uc_category_icon(string $cat): string {
    $c = strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $cat));
    if (str_contains($c, 'consultorio'))   return '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>';
    if (str_contains($c, 'faturamento'))   return '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>';
    if (str_contains($c, 'procedimento'))  return '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
    return '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>';
}

function uc_render_convenio_card(array $item): string {
    $IC_PIN    = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>';
    $IC_PEOPLE = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
    $IC_TOOL   = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>';
    $IC_CLIP   = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>';
    $IC_INFO   = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
    $IC_EXT    = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>';

    $img_url = filter_var($item['imageUrl'], FILTER_VALIDATE_URL) ? $item['imageUrl'] : '';
    $thumb   = $img_url
        ? '<figure class="agreement-thumb"><img src="' . esc_attr($img_url) . '" alt="' . esc_attr($item['name']) . '" loading="lazy"></figure>'
        : '<div class="agreement-thumb agreement-thumb--placeholder"></div>';
    $rules = $item['rules'] ? '<div class="agreement-alert">' . $IC_INFO . '<span>' . esc_html($item['rules']) . '</span></div>' : '';
    $link  = $item['link']  ? '<div class="actions"><a class="button primary partner-button" href="' . esc_url($item['link']) . '" target="_blank" rel="noopener">Acessar parceiro ' . $IC_EXT . '</a></div>' : '';

    return '<article class="agreement-card">
  <span class="tag">' . uc_category_icon($item['category']) . esc_html($item['category'] ?: 'Convênio') . '</span>
  <div class="agreement-header">' . $thumb . '
    <div class="agreement-title"><h3>' . esc_html($item['name']) . '</h3><p>' . esc_html($item['description']) . '</p></div>
  </div>
  <div class="meta-list">
    ' . ($item['city'] ? '<span class="meta-chip">' . $IC_PIN . esc_html($item['city']) . '</span>' : '') . '
    ' . ($item['unit'] ? '<span class="meta-chip">' . $IC_PEOPLE . esc_html($item['unit']) . '</span>' : '') . '
    <span class="meta-chip">' . $IC_TOOL . 'Instrumentação: ' . ($item['allowsInstrumentation'] ? 'Sim' : 'Não') . '</span>
    <span class="meta-chip">' . $IC_CLIP . 'Auditoria in loco: ' . ($item['requiresOnsiteAudit'] ? 'Sim' : 'Não') . '</span>
  </div>
  ' . $rules . $link . '
</article>';
}

function uc_render_diretor_card(array $item): string {
    $photo = filter_var($item['photoUrl'], FILTER_VALIDATE_URL)
        ? '<figure class="director-photo"><img src="' . esc_attr($item['photoUrl']) . '" alt="' . esc_attr($item['name']) . '" loading="lazy"></figure>'
        : '<div class="director-photo"></div>';
    return '<article class="card director-card">' . $photo . '<h3>' . esc_html($item['name']) . '</h3><p>' . esc_html($item['role']) . '</p></article>';
}

/* ──────────────────────────────────────────
   CALENDAR HELPERS
────────────────────────────────────────── */
function uc_parse_date(string $value): int {
    [$d, $m, $y] = array_map('intval', explode('/', $value) + [1, 1, 2026]);
    return mktime(0, 0, 0, $m, $d, $y ?: 2026);
}

function uc_group_calendar(array $events): array {
    usort($events, fn($a, $b) => uc_parse_date($a['date']) - uc_parse_date($b['date']));
    $groups = [];
    foreach ($events as $ev) {
        if (!$ev['date']) continue;
        $ts    = uc_parse_date($ev['date']);
        static $pt_months = [1=>'janeiro','fevereiro','março','abril','maio','junho','julho','agosto','setembro','outubro','novembro','dezembro'];
        $month = function_exists('IntlDateFormatter')
            ? (new IntlDateFormatter('pt_BR', IntlDateFormatter::NONE, IntlDateFormatter::NONE, null, null, "MMMM 'de' yyyy"))->format($ts)
            : ($pt_months[(int) date('n', $ts)] . ' de ' . date('Y', $ts));
        $groups[$month][] = $ev;
    }
    return $groups;
}

function uc_render_calendar(array $events): string {
    $groups = uc_group_calendar($events);
    if (!$groups) return '<p class="empty">Nenhum evento cadastrado.</p>';
    $html = '';
    $i    = 0;
    foreach ($groups as $month => $items) {
        $html .= '<details class="calendar-month"' . ($i === 0 ? ' open' : '') . '><summary>' . esc_html(ucfirst($month)) . '</summary><div class="calendar-events">';
        foreach ($items as $ev) {
            $day  = implode('/', array_slice(explode('/', $ev['date']), 0, 2));
            $type = $ev['type'] === 'devolucao' ? 'devolucao' : 'repasse';
            $html .= '<article class="calendar-event"><time>' . esc_html($day) . '</time><span class="event-type ' . $type . '">' . ($type === 'devolucao' ? 'Devolução' : 'Repasse') . '</span><strong>' . esc_html($ev['label']) . '</strong></article>';
        }
        $html .= '</div></details>';
        $i++;
    }
    return $html;
}

/* ──────────────────────────────────────────
   BLOCK EDITOR — categoria Gutenberg
────────────────────────────────────────── */
add_filter('block_categories_all', function (array $cats): array {
    array_unshift($cats, ['slug' => 'unicooper', 'title' => 'Unicooper', 'icon' => null]);
    return $cats;
});

/* ──────────────────────────────────────────
   BLOCOS GUTENBERG NATIVOS
────────────────────────────────────────── */
add_action('enqueue_block_editor_assets', function () {
    wp_enqueue_script(
        'unicooper-blocks',
        get_theme_file_uri('assets/blocks.js'),
        ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render'],
        '1.2',
        true
    );
});

add_action('init', function () {
    $theme = get_theme_file_path();
    $s     = ['type' => 'string',  'default' => ''];
    $b     = ['type' => 'boolean', 'default' => false];

    $blocks = [
        'hero' => [
            'bgImage'           => $s,
            'eyebrow'           => $s,
            'title'             => $s,
            'description'       => $s,
            'ctaPrimaryLabel'   => $s,
            'ctaPrimaryUrl'     => $s,
            'ctaSecondaryLabel' => $s,
            'ctaSecondaryUrl'   => $s,
            'panelType'         => ['type' => 'string', 'default' => 'none'],
            'panelText'         => $s,
            'metric1Val'        => $s, 'metric1Label' => $s,
            'metric2Val'        => $s, 'metric2Label' => $s,
            'metric3Val'        => $s, 'metric3Label' => $s,
            'metric4Val'        => $s, 'metric4Label' => $s,
        ],
        'cta-split' => [
            'eyebrow'           => $s,
            'title'             => $s,
            'description'       => $s,
            'ctaPrimaryLabel'   => $s,
            'ctaPrimaryUrl'     => $s,
            'ctaSecondaryLabel' => $s,
            'ctaSecondaryUrl'   => $s,
            'band'              => $b,
        ],
        'benefits' => [
            'eyebrow'     => ['type' => 'string', 'default' => 'Benefícios'],
            'title'       => ['type' => 'string', 'default' => 'Vantagens para cooperados'],
            'description' => $s,
            'band'        => ['type' => 'boolean', 'default' => true],
        ],
        'agreements' => [
            'mode'        => ['type' => 'string', 'default' => 'completo'],
            'eyebrow'     => ['type' => 'string', 'default' => 'Convênios'],
            'title'       => $s,
            'description' => $s,
            'ctaLabel'    => ['type' => 'string', 'default' => 'Ver todos os convênios'],
            'ctaUrl'      => $s,
            'band'        => $b,
        ],
        'cards' => [
            'eyebrow' => $s,
            'title'   => $s,
            'band'    => $b,
            'cards'   => ['type' => 'array', 'default' => [], 'items' => ['type' => 'object']],
        ],
        'calendar' => [
            'eyebrow'     => ['type' => 'string', 'default' => 'Calendário'],
            'title'       => ['type' => 'string', 'default' => 'Calendário de Repasses'],
            'description' => $s,
        ],
        'directors' => [
            'title' => ['type' => 'string', 'default' => 'Diretoria'],
            'term'  => $s,
        ],
        'contact' => [],
    ];

    foreach ($blocks as $slug => $attrs) {
        register_block_type('unicooper/' . $slug, [
            'attributes'      => $attrs,
            'render_callback' => function ($attributes) use ($theme, $slug) {
                ob_start();
                include $theme . '/blocks/' . $slug . '/block.php';
                return ob_get_clean();
            },
        ]);
    }
});

/* ──────────────────────────────────────────
   REST API — /wp-json/unicooper/v1/convenios
────────────────────────────────────────── */
add_action('rest_api_init', function () {
    register_rest_route('unicooper/v1', '/convenios', [
        'methods'             => 'GET',
        'callback'            => 'uc_rest_convenios',
        'permission_callback' => '__return_true',
        'args' => [
            'search'          => ['type' => 'string', 'default' => ''],
            'city'            => ['type' => 'string', 'default' => 'Todos'],
            'instrumentation' => ['type' => 'string', 'default' => 'Todos'],
            'audit'           => ['type' => 'string', 'default' => 'Todos'],
        ],
    ]);
});

function uc_rest_convenios(WP_REST_Request $req): WP_REST_Response {
    $all    = uc_get_convenios(true);
    $search = uc_normalize($req->get_param('search'));
    $city   = $req->get_param('city');
    $instr  = $req->get_param('instrumentation');
    $audit  = $req->get_param('audit');

    $filtered = array_values(array_filter($all, function ($item) use ($search, $city, $instr, $audit) {
        if ($search && !str_contains(uc_normalize(implode(' ', [$item['name'], $item['section'], $item['category'], $item['city'], $item['unit'], $item['description'], $item['rules']])), $search)) return false;
        if ($city !== 'Todos') {
            $locs = array_map('trim', preg_split('/,|\se\s|\/|;/i', $item['city']));
            if (!in_array($city, array_map('uc_normalize', $locs))) return false;
        }
        if ($instr !== 'Todos' && ($instr === 'Sim') !== $item['allowsInstrumentation']) return false;
        if ($audit !== 'Todos' && ($audit === 'Sim') !== $item['requiresOnsiteAudit'])   return false;
        return true;
    }));

    return new WP_REST_Response($filtered, 200);
}

function uc_normalize(string $s): string {
    return strtolower(iconv('UTF-8', 'ASCII//TRANSLIT', $s));
}
