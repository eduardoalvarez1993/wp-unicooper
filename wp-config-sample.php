<?php
/**
 * Sample de configuração do WordPress — Unicooper.
 *
 * Copie este arquivo para `wp-config.php` e preencha os valores.
 * O ambiente é detectado pelo hostname: se o HTTP_HOST contém
 * "unicooper-local", usa as credenciais locais; caso contrário,
 * usa as de produção (Hostinger).
 *
 * Gere AUTH_KEY/SALT em: https://api.wordpress.org/secret-key/1.1/salt/
 */

// ── Detecta ambiente pelo hostname ───────────────────────────
$is_local = str_contains($_SERVER['HTTP_HOST'] ?? '', 'unicooper-local');

if ($is_local) {
    define( 'DB_NAME',    'unicooper' );
    define( 'DB_USER',    'root' );
    define( 'DB_PASSWORD','' );
    define( 'DB_HOST',    'localhost' );
    define( 'WP_HOME',    'http://unicooper-local' );
    define( 'WP_SITEURL', 'http://unicooper-local' );
    define( 'WP_DEBUG',    true );
    define( 'WP_DEBUG_LOG',true );
} else {
    define( 'DB_NAME',     'SEU_DB_NAME' );
    define( 'DB_USER',     'SEU_DB_USER' );
    define( 'DB_PASSWORD', 'SUA_DB_PASSWORD' );
    define( 'DB_HOST',     'localhost' );
    define( 'WP_HOME',    'https://SEU_DOMINIO' );
    define( 'WP_SITEURL', 'https://SEU_DOMINIO' );
    define( 'WP_DEBUG',    false );
}

define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

define( 'AUTH_KEY',         'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'SECURE_AUTH_KEY',  'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'LOGGED_IN_KEY',    'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'NONCE_KEY',        'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'AUTH_SALT',        'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'SECURE_AUTH_SALT', 'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'LOGGED_IN_SALT',   'COLOQUE_SUA_CHAVE_UNICA_AQUI' );
define( 'NONCE_SALT',       'COLOQUE_SUA_CHAVE_UNICA_AQUI' );

$table_prefix = 'wp_';

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
