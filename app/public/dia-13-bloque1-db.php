<?php
/**
 * Día 13 - Bloque 1: Exploración de Base de Datos
 * 
 * Explora las tablas principales de WordPress para entender
 * la estructura y relaciones de datos.
 */

// Cargar WordPress
require_once __DIR__ . '/wp-load.php';

echo "=== DÍA 13 - BLOQUE 1: BASE DE DATOS ===\n\n";

global $wpdb;
$prefix = $wpdb->prefix;

echo "Base de datos: " . DB_NAME . "\n";
echo "Prefijo de tablas: {$prefix}\n\n";

// ==========================================
// CONTAR TABLAS QUE EMPIEZAN CON wp_
// ==========================================

echo "--- CONTEO DE TABLAS ---\n\n";

$all_tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
$wp_tables = 0;
$wp_tables_list = array();

foreach ($all_tables as $table) {
    $table_name = $table[0];
    if (strpos($table_name, $prefix) === 0) {
        $wp_tables++;
        $wp_tables_list[] = $table_name;
    }
}

echo "Total de tablas con prefijo '{$prefix}': {$wp_tables}\n\n";

echo "Lista de tablas:\n";
sort($wp_tables_list);
foreach ($wp_tables_list as $table) {
    $short = str_replace($prefix, '', $table);
    echo "  • {$short}\n";
}
echo "\n";

// ==========================================
// 1. wp_posts - El corazón de WordPress
// ==========================================

echo "--- 1. wp_posts (Contenido principal) ---\n\n";

$posts_columns = $wpdb->get_results("DESCRIBE {$prefix}posts");
echo "Columnas de {$prefix}posts:\n";
foreach ($posts_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Null === 'YES') echo " [NULL]";
    echo "\n";
}
echo "\n";

// Conteo por post_type
$post_types_count = $wpdb->get_results("
    SELECT post_type, post_status, COUNT(*) as total 
    FROM {$prefix}posts 
    GROUP BY post_type, post_status 
    ORDER BY post_type, post_status
");

echo "Conteo por post_type y status:\n";
$current_type = '';
foreach ($post_types_count as $row) {
    if ($current_type !== $row->post_type) {
        echo "\n  [{$row->post_type}]\n";
        $current_type = $row->post_type;
    }
    echo "    {$row->post_status}: {$row->total}\n";
}
echo "\n";

// Ejemplo: últimos 3 posts
echo "Últimos 3 posts:\n";
$recent_posts = $wpdb->get_results("
    SELECT ID, post_title, post_type, post_status, post_date 
    FROM {$prefix}posts 
    WHERE post_type IN ('post', 'page') AND post_status = 'publish'
    ORDER BY ID DESC 
    LIMIT 3
");
foreach ($recent_posts as $p) {
    echo "  • [{$p->ID}] {$p->post_title}\n";
    echo "    Type: {$p->post_type} | Status: {$p->post_status} | Date: {$p->post_date}\n";
}
echo "\n";

// ==========================================
// 2. wp_postmeta - Metadatos de posts
// ==========================================

echo "--- 2. wp_postmeta (Metadatos de posts) ---\n\n";

$postmeta_columns = $wpdb->get_results("DESCRIBE {$prefix}postmeta");
echo "Columnas de {$prefix}postmeta:\n";
foreach ($postmeta_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Key === 'MUL') echo " [INDEX]";
    echo "\n";
}
echo "\n";

$total_meta = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}postmeta");
echo "Total de filas en postmeta: {$total_meta}\n\n";

// Ejemplo: metadatos de un post
if (!empty($recent_posts)) {
    $example_post_id = $recent_posts[0]->ID;
    echo "Ejemplo de metadatos del post #{$example_post_id}:\n";
    $post_meta = $wpdb->get_results($wpdb->prepare(
        "SELECT meta_id, meta_key, meta_value FROM {$prefix}postmeta WHERE post_id = %d LIMIT 10",
        $example_post_id
    ));
    foreach ($post_meta as $meta) {
        $value = substr($meta->meta_value, 0, 50);
        if (strlen($meta->meta_value) > 50) $value .= '...';
        echo "  • {$meta->meta_key} = {$value}\n";
    }
    echo "\n";
}

// Relación posts ↔ postmeta
echo "Relación posts ↔ postmeta:\n";
echo "  Un post (wp_posts.ID) tiene N filas en wp_postmeta (postmeta.post_id)\n";
echo "  Esto es una relación 1:N\n\n";

// ==========================================
// 3. wp_options - Configuración del sitio
// ==========================================

echo "--- 3. wp_options (Configuración del sitio) ---\n\n";

$options_columns = $wpdb->get_results("DESCRIBE {$prefix}options");
echo "Columnas de {$prefix}options:\n";
foreach ($options_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Key === 'UNI') echo " [UNIQUE]";
    echo "\n";
}
echo "\n";

$total_options = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}options");
echo "Total de opciones: {$total_options}\n\n";

// Conteo por autoload
$autoload_count = $wpdb->get_results("
    SELECT autoload, COUNT(*) as total 
    FROM {$prefix}options 
    GROUP BY autoload
");
echo "Conteo por autoload:\n";
foreach ($autoload_count as $row) {
    echo "  • autoload='{$row->autoload}': {$row->total} opciones\n";
}
echo "\n";

// Importancia de autoload
echo "📌 NOTA: La columna 'autoload' es importante para performance:\n";
echo "   - 'yes': Se carga en cada página (úsar para opciones frecuentes)\n";
echo "   - 'no': Solo se carga cuando se solicita (úsar para opciones raras)\n\n";

// Ejemplo de opciones importantes
echo "Opciones importantes (siteurl, blogname, etc.):\n";
$important_keys = array('siteurl', 'home', 'blogname', 'blogdescription', 'template', 'stylesheet');
foreach ($important_keys as $key) {
    $value = $wpdb->get_var($wpdb->prepare(
        "SELECT option_value FROM {$prefix}options WHERE option_name = %s",
        $key
    ));
    if ($value) {
        $display = strlen($value) > 60 ? substr($value, 0, 60) . '...' : $value;
        echo "  • {$key} = {$display}\n";
    }
}
echo "\n";

// ==========================================
// 4. wp_users + wp_usermeta
// ===========================================

echo "--- 4. wp_users + wp_usermeta (Usuarios) ---\n\n";

$users_columns = $wpdb->get_results("DESCRIBE {$prefix}users");
echo "Columnas de {$prefix}users:\n";
foreach ($users_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    echo "\n";
}
echo "\n";

$total_users = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}users");
echo "Total de usuarios: {$total_users}\n\n";

echo "Lista de usuarios:\n";
$users = $wpdb->get_results("SELECT ID, user_login, user_email, user_registered FROM {$prefix}users");
foreach ($users as $user) {
    echo "  • [{$user->ID}] {$user->user_login} <{$user->user_email}>\n";
    echo "    Registered: {$user->user_registered}\n";
}
echo "\n";

$usermeta_columns = $wpdb->get_results("DESCRIBE {$prefix}usermeta");
echo "Columnas de {$prefix}usermeta:\n";
foreach ($usermeta_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Key === 'MUL') echo " [INDEX]";
    echo "\n";
}
echo "\n";

$total_usermeta = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}usermeta");
echo "Total de filas en usermeta: {$total_usermeta}\n\n";

// Ejemplo: metadatos del primer usuario
if (!empty($users)) {
    $example_user_id = $users[0]->ID;
    echo "Ejemplo de metadatos del usuario #{$example_user_id}:\n";
    $user_meta = $wpdb->get_results($wpdb->prepare(
        "SELECT umeta_id, meta_key, meta_value FROM {$prefix}usermeta WHERE user_id = %d",
        $example_user_id
    ));
    foreach ($user_meta as $meta) {
        echo "  • {$meta->meta_key} = {$meta->meta_value}\n";
    }
    echo "\n";
}

// Relación users ↔ usermeta
echo "Relación users ↔ usermeta:\n";
echo "  Un usuario (wp_users.ID) tiene N filas en wp_usermeta (usermeta.user_id)\n";
echo "  Esto es una relación 1:N (igual que posts ↔ postmeta)\n\n";

// ==========================================
// 5. Sistema de Taxonomías (terms, term_taxonomy, term_relationships)
// ===========================================

echo "--- 5. Sistema de Taxonomías (wp_terms, wp_term_taxonomy, wp_term_relationships) ---\n\n";

echo "--- wp_terms ---\n";
$terms_columns = $wpdb->get_results("DESCRIBE {$prefix}terms");
foreach ($terms_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    echo "\n";
}
echo "\n";

$total_terms = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}terms");
echo "Total de términos: {$total_terms}\n\n";

echo "Lista de términos:\n";
$terms = $wpdb->get_results("SELECT t.term_id, t.name, t.slug, tt.taxonomy FROM {$prefix}terms t JOIN {$prefix}term_taxonomy tt ON t.term_id = tt.term_id LIMIT 15");
foreach ($terms as $term) {
    echo "  • [{$term->term_id}] {$term->name} (slug: {$term->slug})\n";
    echo "    Taxonomía: {$term->taxonomy}\n";
}
echo "\n";

echo "--- wp_term_taxonomy ---\n";
$term_tax_columns = $wpdb->get_results("DESCRIBE {$prefix}term_taxonomy");
foreach ($term_tax_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Key === 'MUL') echo " [INDEX]";
    echo "\n";
}
echo "\n";

echo "Taxonomías y conteo de términos:\n";
$tax_counts = $wpdb->get_results("
    SELECT taxonomy, COUNT(*) as total, SUM(description != '') as with_description
    FROM {$prefix}term_taxonomy 
    GROUP BY taxonomy
");
foreach ($tax_counts as $row) {
    echo "  • {$row->taxonomy}: {$row->total} términos";
    if ($row->taxonomy !== 'link_category') {
        echo " ({$row->with_description} con descripción)";
    }
    echo "\n";
}
echo "\n";

echo "--- wp_term_relationships ---\n";
$term_rel_columns = $wpdb->get_results("DESCRIBE {$prefix}term_relationships");
foreach ($term_rel_columns as $col) {
    echo "  • {$col->Field} ({$col->Type})";
    if ($col->Key === 'PRI') echo " [PRIMARY KEY]";
    if ($col->Key === 'MUL') echo " [INDEX]";
    echo "\n";
}
echo "\n";

$total_relationships = $wpdb->get_var("SELECT COUNT(*) FROM {$prefix}term_relationships");
echo "Total de relaciones: {$total_relationships}\n\n";

// Explicación del sistema de taxonomías
echo "📌 NOTA: Sistema de Taxonomías de WordPress (relación 1:N:N):\n";
echo "   1. wp_terms = los términos (nombre, slug)\n";
echo "   2. wp_term_taxonomy = la taxonomía (category, post_tag, o custom)\n";
echo "   3. wp_term_relationships = conecta posts con términos (post_id ↔ term_taxonomy_id)\n\n";

echo "Ejemplo de relación:\n";
$example_cat = $wpdb->get_row("SELECT * FROM {$prefix}term_taxonomy WHERE taxonomy = 'category' LIMIT 1");
if ($example_cat) {
    $term = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$prefix}terms WHERE term_id = %d", $example_cat->term_id));
    echo "  Término: {$term->name}\n";
    echo "  Taxonomía: {$example_cat->taxonomy}\n";
    echo "  Description: " . substr($example_cat->description, 0, 80) . "...\n";
    echo "  Count: {$example_cat->count} posts\n";
}

echo "\n=== FIN DEL BLOQUE 1 ===\n";