<?php
/**
 * Search & Replace seguro para WordPress (respeita serialização).
 * Acesse uma vez: https://rosybrown-hamster-300811.hostingersite.com/uc-fix-urls.php?secret=fixurl2026
 * Delete o arquivo após rodar.
 */
if (($_GET['secret'] ?? '') !== 'fixurl2026') { http_response_code(403); die('Negado.'); }

define('DB_HOST_FIX', 'localhost');
define('DB_USER_FIX', 'u429212339_unicooper_db');
define('DB_PASS_FIX', '~LacSuy#?1');
define('DB_NAME_FIX', 'u429212339_unicooper');

$from = 'http://unicooper-local';
$to   = 'https://rosybrown-hamster-300811.hostingersite.com';

$pdo = new PDO("mysql:host=" . DB_HOST_FIX . ";dbname=" . DB_NAME_FIX . ";charset=utf8mb4", DB_USER_FIX, DB_PASS_FIX);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

header('Content-Type: text/plain; charset=utf-8');
echo "=== Search & Replace: $from → $to ===\n\n";

$tables = [
    'wp_options'   => ['option_value'],
    'wp_posts'     => ['post_content', 'post_excerpt', 'guid'],
    'wp_postmeta'  => ['meta_value'],
    'wp_usermeta'  => ['meta_value'],
    'wp_comments'  => ['comment_content', 'comment_author_url'],
];

$total = 0;

foreach ($tables as $table => $columns) {
    foreach ($columns as $col) {
        // Verifica se a coluna existe
        $cols = $pdo->query("SHOW COLUMNS FROM `$table` LIKE '$col'")->fetchAll();
        if (!$cols) continue;

        $rows = $pdo->query("SELECT * FROM `$table` WHERE `$col` LIKE '%" . $pdo->quote($from)[1] . "%'")->fetchAll(PDO::FETCH_ASSOC);

        // Pega o nome da PK
        $pk_info = $pdo->query("SHOW KEYS FROM `$table` WHERE Key_name='PRIMARY'")->fetchAll(PDO::FETCH_ASSOC);
        $pk = $pk_info[0]['Column_name'] ?? null;
        if (!$pk) continue;

        // Re-busca via LIKE seguro
        $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$col` LIKE ?");
        $stmt->execute(['%' . $from . '%']);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            $old_val = $row[$col];
            $new_val = uc_replace($old_val, $from, $to);
            if ($new_val === $old_val) continue;

            $upd = $pdo->prepare("UPDATE `$table` SET `$col` = ? WHERE `$pk` = ?");
            $upd->execute([$new_val, $row[$pk]]);
            echo "  [$table.$col] pk={$row[$pk]}\n";
            $total++;
        }
    }
}

echo "\n✓ $total substituição(ões) feita(s).\n";
echo "DELETE este arquivo agora: /uc-fix-urls.php\n";

/* Substitui string simples e strings serializadas */
function uc_replace($data, $from, $to) {
    if (!is_string($data)) return $data;

    // Tenta desserializar
    $unserialized = @unserialize($data);
    if ($unserialized !== false || $data === 'b:0;') {
        $replaced = uc_replace_recursive($unserialized, $from, $to);
        return serialize($replaced);
    }

    return str_replace($from, $to, $data);
}

function uc_replace_recursive($data, $from, $to) {
    if (is_string($data))  return str_replace($from, $to, $data);
    if (is_array($data))   return array_map(fn($v) => uc_replace_recursive($v, $from, $to), $data);
    if (is_object($data)) {
        foreach (get_object_vars($data) as $k => $v) {
            $data->$k = uc_replace_recursive($v, $from, $to);
        }
    }
    return $data;
}
