<?php
/**
 * Día 13 - Anatomía de WordPress
 * 
 * Este script explora la estructura interna de WordPress:
 * 1. Tablas de la base de datos
 * 2. Templates que renderizan cada URL
 * 3. Hooks y acciones del core
 */

// Cargar WordPress
require_once __DIR__ . '/wp-load.php';

echo "=== DÍA 13: ANATOMÍA DE WORDPRESS ===\n\n";

// ==========================================
// 1. EXPLORACIÓN DE LA BASE DE DATOS
// ==========================================

echo "--- 1. EXPLORACIÓN DE LA BASE DE DATOS ---\n\n";

global $wpdb;

// Obtener prefijo de tablas
$prefix = $wpdb->prefix;
echo "Prefijo de tablas: {$prefix}\n\n";

// Listar tablas de WordPress Core
$core_tables = array(
    'posts'          => 'Contenido principal (posts, páginas, attachments)',
    'postmeta'       => 'Metadatos de posts',
    'users'          => 'Usuarios',
    'usermeta'       => 'Metadatos de usuarios',
    'comments'       => 'Comentarios',
    'commentmeta'    => 'Metadatos de comentarios',
    'terms'          => 'Términos (categorías, tags)',
    'term_taxonomy'  => 'Taxonomías',
    'term_relationships' => 'Relaciones post-término',
    'options'        => 'Opciones del sitio',
    'links'          => 'Links del blogroll',
);

echo "Tablas del núcleo WordPress:\n";
foreach ($core_tables as $table => $description) {
    $full_table = $prefix . $table;
    echo "  • {$full_table} - {$description}\n";
}
echo "\n";

// Contar registros en cada tabla
echo "Registros por tabla:\n";
$count_queries = array(
    'posts' => "SELECT COUNT(*) FROM {$prefix}posts WHERE post_type IN ('post', 'page', 'attachment')",
    'users' => "SELECT COUNT(*) FROM {$prefix}users",
    'comments' => "SELECT COUNT(*) FROM {$prefix}comments",
    'terms' => "SELECT COUNT(*) FROM {$prefix}terms",
    'options' => "SELECT COUNT(*) FROM {$prefix}options",
);

foreach ($count_queries as $key => $sql) {
    $count = $wpdb->get_var($sql);
    echo "  • {$prefix}{$key}: {$count} registros\n";
}
echo "\n";

// ==========================================
// 2. ESTRUCTURA DE LA TABLA POSTS
// ==========================================

echo "--- 2. ESTRUCTURA DE LA TABLA POSTS ---\n\n";

// Obtener post_types únicos
$post_types = $wpdb->get_results("
    SELECT DISTINCT post_type, COUNT(*) as count 
    FROM {$prefix}posts 
    GROUP BY post_type 
    ORDER BY count DESC
");

echo "Post types en la base de datos:\n";
foreach ($post_types as $pt) {
    echo "  • {$pt->post_type}: {$pt->count} posts\n";
}
echo "\n";

// Estados de posts
$post_statuses = $wpdb->get_results("
    SELECT post_status, COUNT(*) as count 
    FROM {$prefix}posts 
    WHERE post_type IN ('post', 'page') 
    GROUP BY post_status
");

echo "Estados de posts:\n";
foreach ($post_statuses as $ps) {
    echo "  • {$ps->post_status}: {$ps->count}\n";
}
echo "\n";

// ==========================================
// 3. TAXONOMÍAS Y TÉRMINOS
// ==========================================

echo "--- 3. TAXONOMÍAS Y TÉRMINOS ---\n\n";

$taxonomies = $wpdb->get_results("
    SELECT taxonomy, COUNT(DISTINCT term_id) as term_count 
    FROM {$prefix}term_taxonomy 
    GROUP BY taxonomy
");

echo "Taxonomías registradas:\n";
foreach ($taxonomies as $tax) {
    echo "  • {$tax->taxonomy}: {$tax->term_count} términos\n";
}
echo "\n";

// ==========================================
// 4. OPTIONS PRINCIPALES
// ==========================================

echo "--- 4. OPCIONES DEL SITIO (wp_options) ---\n\n";

$important_options = array(
    'blogname' => 'Nombre del sitio',
    'blogdescription' => 'Descripción',
    'siteurl' => 'URL del sitio',
    'home' => 'Página de inicio',
    'template' => 'Tema activo',
    'stylesheet' => 'Tema hijo/estilos',
    'permalink_structure' => 'Estructura de permalinks',
    'posts_per_page' => 'Posts por página',
);

echo "Opciones importantes:\n";
foreach ($important_options as $option_name => $description) {
    $value = get_option($option_name, 'No establecido');
    if (strlen($value) > 60) {
        $value = substr($value, 0, 60) . '...';
    }
    echo "  • {$option_name}: {$value}\n";
    echo "    ({$description})\n";
}
echo "\n";

// ==========================================
// 5. TEMPLATE HIERARCHY - QUÉ ARCHIVO RENDERIZA LA URL
// ==========================================

echo "--- 5. TEMPLATE HIERARCHY (¿QUÉ RENDERIZA ESTA URL?) ---\n\n";

$current_url = home_url(add_query_arg(null, null));
echo "URL actual: {$current_url}\n\n";

// Obtener información del query principal
global $wp_query;
$queried_object = $wp_query->get_queried_object();

if ($queried_object) {
    echo "Tipo de objeto: " . get_class($queried_object) . "\n";
    
    if (isset($queried_object->post_type)) {
        echo "Post type: {$queried_object->post_type}\n";
        echo "Post ID: {$queried_object->ID}\n";
        echo "Post title: {$queried_object->post_title}\n";
    }
    
    if (isset($queried_object->taxonomy)) {
        echo "Taxonomía: {$queried_object->taxonomy}\n";
        echo "Término: {$queried_object->name}\n";
    }
    
    if (isset($queried_object->user_login)) {
        echo "Usuario: {$queried_object->user_login}\n";
    }
}

echo "\n";

// Determinar qué template se usaría
echo "Templates en la jerarquía (en orden de prioridad):\n";

if (is_front_page() && is_home()) {
    echo "  1. front-page.php\n";
    echo "  2. home.php\n";
    echo "  3. index.php\n";
} elseif (is_front_page()) {
    echo "  1. front-page.php\n";
    echo "  2. index.php\n";
} elseif (is_home()) {
    echo "  1. home.php\n";
    echo "  2. index.php\n";
} elseif (is_single()) {
    $post_type = get_post_type();
    echo "  1. single-{post_type}-{$post_type}.php\n";
    echo "  2. single.php\n";
    echo "  3. singular.php\n";
    echo "  4. index.php\n";
} elseif (is_page()) {
    global $post;
    $pagename = $post->post_name;
    echo "  1. page-{slug}-{$pagename}.php\n";
    echo "  2. page-{id}-{$post->ID}.php\n";
    echo "  3. page.php\n";
    echo "  4. singular.php\n";
    echo "  5. index.php\n";
} elseif (is_category()) {
    $cat = get_queried_object();
    echo "  1. category-{slug}-{$cat->slug}.php\n";
    echo "  2. category-{id}-{$cat->term_id}.php\n";
    echo "  3. category.php\n";
    echo "  4. archive.php\n";
    echo "  5. index.php\n";
} elseif (is_tag()) {
    echo "  1. tag.php\n";
    echo "  2. archive.php\n";
    echo "  3. index.php\n";
} elseif (is_author()) {
    echo "  1. author-{nicename}.php\n";
    echo "  2. author-{id}.php\n";
    echo "  3. author.php\n";
    echo "  4. archive.php\n";
    echo "  5. index.php\n";
} elseif (is_date()) {
    echo "  1. date.php\n";
    echo "  2. archive.php\n";
    echo "  3. index.php\n";
} elseif (is_search()) {
    echo "  1. search.php\n";
    echo "  2. index.php\n";
} elseif (is_404()) {
    echo "  1. 404.php\n";
    echo "  2. index.php\n";
} else {
    echo "  1. index.php (template por defecto)\n";
}

echo "\n";

// ==========================================
// 6. TEMPLATE ACTUALMENTE EN USO
// ==========================================

echo "--- 6. TEMPLATE ACTUALMENTE EN USO ---\n\n";

$template = get_template();
$stylesheet = get_stylesheet();

echo "Template (parent theme): {$template}\n";
echo "Stylesheet (child theme): {$stylesheet}\n";
echo "Template directory: " . get_template_directory() . "\n";
echo "Stylesheet directory: " . get_stylesheet_directory() . "\n";

echo "\n";

// ==========================================
// 7. HOOKS PRINCIPALES EJECUTADOS
// ==========================================

echo "--- 7. ANÁLISIS DE HOOKS (primeros 20) ---\n\n";

// Esta es una versión simplificada - en producción usar Query Monitor
$common_hooks = array(
    'init' => 'Se ejecuta después de que WordPress ha cargado pero antes de cualquier salida',
    'wp_loaded' => 'Se ejecuta después de que WordPress completamente cargado',
    'parse_request' => 'Analiza la solicitud actual',
    'send_headers' => 'Permite modificar las cabeceras HTTP',
    'wp' => 'Se ejecuta después de que $wp está configurado',
    'template_redirect' => 'Se ejecuta antes de determinar qué template usar',
    'get_header' => 'Antes de cargar header.php',
    'wp_enqueue_scripts' => 'Para encolar scripts y estilos',
    'wp_head' => 'Antes de </head>',
    'pre_get_posts' => 'Modifica el query principal antes de ejecutarse',
    'the_post' => 'Por cada post en el loop',
    'loop_end' => 'Cuando termina el loop',
    'get_footer' => 'Antes de cargar footer.php',
    'wp_footer' => 'Antes de </body>',
    'wp_enqueue_media' => 'Para encolar medios (uploader)',
);

echo "Hooks comunes de WordPress:\n";
$count = 0;
foreach ($common_hooks as $hook => $description) {
    if (++$count > 10) break;
    echo "  • {$hook}\n";
    echo "    → {$description}\n";
}
echo "\n";

// ==========================================
// 8. CONSULTAS SQL DEL MAIN QUERY
// ==========================================

echo "--- 8. MAIN QUERY (SQL ejecutado) ---\n\n";

echo "Posts por página: " . get_option('posts_per_page') . "\n";
echo "Total posts encontrados: " . $wp_query->found_posts . "\n";
echo "Total páginas: " . $wp_query->max_num_pages . "\n";
echo "¿Es página principal?: " . (is_front_page() ? 'Sí' : 'No') . "\n";
echo "¿Es home?: " . (is_home() ? 'Sí' : 'No') . "\n";
echo "¿Es singular?: " . (is_singular() ? 'Sí' : 'No') . "\n";
echo "¿Es single?: " . (is_single() ? 'Sí' : 'No') . "\n";
echo "¿Es page?: " . (is_page() ? 'Sí' : 'No') . "\n";
echo "¿Es archive?: " . (is_archive() ? 'Sí' : 'No') . "\n";
echo "¿Es 404?: " . (is_404() ? 'Sí' : 'No') . "\n";

echo "\n";

// ==========================================
// 9. PLUGINS ACTIVOS
// ==========================================

echo "--- 9. PLUGINS ACTIVOS ---\n\n";

$active_plugins = apply_filters('active_plugins', get_option('active_plugins'));

if (!empty($active_plugins)) {
    echo "Total plugins activos: " . count($active_plugins) . "\n\n";
    
    $i = 0;
    foreach ($active_plugins as $plugin) {
        if (++$i > 15) {
            echo "  ... y " . (count($active_plugins) - 15) . " más\n";
            break;
        }
        echo "  • {$plugin}\n";
    }
} else {
    echo "No hay plugins activos.\n";
}

echo "\n";

// ==========================================
// 10. TEMA ACTIVO Y SUS ARCHIVOS DE TEMPLATE
// ==========================================

echo "--- 10. ARCHIVOS DE TEMPLATE DEL TEMA ---\n\n";

$template_dir = get_template_directory();
$stylesheet_dir = get_stylesheet_directory();

echo "Parent theme: {$template}\n";
echo "Child theme: {$stylesheet}\n\n";

// Buscar archivos de template en el tema hijo
$template_files = array(
    'index.php',
    'style.css',
    'header.php',
    'footer.php',
    'single.php',
    'page.php',
    'front-page.php',
    'home.php',
    'archive.php',
    'search.php',
    '404.php',
    'sidebar.php',
    'functions.php',
);

echo "Archivos de template disponibles:\n";
foreach ($template_files as $file) {
    $child_path = $stylesheet_dir . '/' . $file;
    $parent_path = $template_dir . '/' . $file;
    
    if (file_exists($child_path)) {
        echo "  ✓ {$file} (child theme)\n";
    } elseif (file_exists($parent_path)) {
        echo "  ✓ {$file} (parent theme)\n";
    } else {
        echo "  ✗ {$file} (no existe)\n";
    }
}

echo "\n=== FIN DEL ANÁLISIS ===\n";
echo "\nPara más detalles, usar Query Monitor en el admin.\n";
echo "Acceder a: " . admin_url('admin-bar.php', 'https') . "\n";