<?php
/**
 * Día 13 - Bloque 3: Template Hierarchy
 * 
 * Este script explica qué archivo renderiza cada URL en WordPress
 * según la Template Hierarchy oficial.
 */

// Cargar WordPress
require_once __DIR__ . '/wp-load.php';

echo "=== DÍA 13 - BLOQUE 3: TEMPLATE HIERARCHY ===\n\n";

// ==========================================
// 1. DIAGRAMA OFICIAL DE TEMPLATE HIERARCHY
// ==========================================

echo "--- 1. JERARQUÍA OFICIAL DE TEMPLATES ---\n\n";

echo "La Template Hierarchy de WordPress define qué archivo PHP\n";
echo "se usa para renderizar cada tipo de página.\n\n";

echo "Referencia: https://developer.wordpress.org/themes/basics/template-hierarchy/\n\n";

// ==========================================
// 2. JERARQUÍA COMPLETA POR TIPO DE PÁGINA
// ==========================================

echo "--- 2. JERARQUÍA COMPLETA ---\n\n";

$hierarchy = array(
    'homepage' => array(
        'desc' => 'Página principal del sitio',
        'files' => array('front-page.php', 'home.php', 'index.php')
    ),
    'single_post' => array(
        'desc' => 'Single post (blog)',
        'files' => array('single.php', 'singular.php', 'index.php')
    ),
    'single_page' => array(
        'desc' => 'Single page (página estática)',
        'files' => array('page.php', 'singular.php', 'index.php')
    ),
    'category' => array(
        'desc' => 'Archivo de categoría',
        'files' => array('category-{slug}.php', 'category-{id}.php', 'category.php', 'archive.php', 'index.php')
    ),
    'tag' => array(
        'desc' => 'Archivo de tag',
        'files' => array('tag-{slug}.php', 'tag-{id}.php', 'tag.php', 'archive.php', 'index.php')
    ),
    'custom_taxonomy' => array(
        'desc' => 'Taxonomía personalizada',
        'files' => array('taxonomy-{taxonomy}-{term}.php', 'taxonomy-{taxonomy}.php', 'taxonomy.php', 'archive.php', 'index.php')
    ),
    'custom_post_type' => array(
        'desc' => 'Single Custom Post Type',
        'files' => array('single-{post_type}.php', 'single.php', 'singular.php', 'index.php')
    ),
    'author' => array(
        'desc' => 'Archivo de autor',
        'files' => array('author-{nicename}.php', 'author-{id}.php', 'author.php', 'archive.php', 'index.php')
    ),
    'date' => array(
        'desc' => 'Archivo por fecha',
        'files' => array('date.php', 'archive.php', 'index.php')
    ),
    'search' => array(
        'desc' => 'Resultados de búsqueda',
        'files' => array('search.php', 'index.php')
    ),
    '404' => array(
        'desc' => 'Página no encontrada',
        'files' => array('404.php', 'index.php')
    ),
    'attachment' => array(
        'desc' => 'Attachment (media)',
        'files' => array('image.php', 'audio.php', 'video.php', 'application.php', 'single-attachment.php', 'attachment.php', 'single.php', 'index.php')
    ),
    'embed' => array(
        'desc' => 'Embed (oEmbed)',
        'files' => array('embed-{post-type}.php', 'embed.php', 'index.php')
    ),
);

foreach ($hierarchy as $key => $info) {
    echo "[{$info['desc']}]\n";
    echo "  Archivos (en orden de prioridad):\n";
    foreach ($info['files'] as $i => $file) {
        echo "    " . ($i + 1) . ". {$file}\n";
    }
    echo "\n";
}

// ==========================================
// 3. EJEMPLOS PRÁCTICOS CON LA URL ACTUAL
// ==========================================

echo "--- 3. EJEMPLOS PRÁCTICOS ---\n\n";

$examples = array(
    '/' => array(
        'desc' => 'Página principal',
        'expected' => 'front-page.php → home.php → index.php'
    ),
    '/blog/mi-post/' => array(
        'desc' => 'URL de un post individual',
        'expected' => 'single.php → singular.php → index.php'
    ),
    '/producto/camiseta/' => array(
        'desc' => 'URL de un producto WooCommerce',
        'expected' => 'single-product.php → single.php → singular.php → index.php'
    ),
    '/categoria/ropa/' => array(
        'desc' => 'URL de categoría',
        'expected' => 'category-ropa.php → category.php → archive.php → index.php'
    ),
    '/product_cat/vestidos/' => array(
        'desc' => 'Categoría de producto WooCommerce',
        'expected' => 'taxonomy-product_cat.php → archive-product.php → index.php'
    ),
    '/author/angel/' => array(
        'desc' => 'Archivo de autor',
        'expected' => 'author-angel.php → author.php → archive.php → index.php'
    ),
    '/2024/05/' => array(
        'desc' => 'Archivo por fecha',
        'expected' => 'date.php → archive.php → index.php'
    ),
    '/?s=camiseta' => array(
        'desc' => 'Resultados de búsqueda',
        'expected' => 'search.php → index.php'
    ),
);

foreach ($examples as $url => $info) {
    echo "URL: {$url}\n";
    echo "  Tipo: {$info['desc']}\n";
    echo "  Template: {$info['expected']}\n\n";
}

// ==========================================
// 4. ESTADO ACTUAL DEL SITIO
// ==========================================

echo "--- 4. ESTADO ACTUAL DEL SITIO ---\n\n";

global $wp_query;
$current = $wp_query->get_queried_object();

echo "URL actual: " . home_url(add_query_arg(null, null)) . "\n\n";

if (is_front_page()) {
    echo "Tipo de página: Homepage (front page)\n";
    echo "Template: front-page.php → home.php → index.php\n";
} elseif (is_home()) {
    echo "Tipo de página: Blog (home)\n";
    echo "Template: home.php → index.php\n";
} elseif (is_single()) {
    echo "Tipo de página: Single Post\n";
    echo "Post type: " . get_post_type() . "\n";
    echo "Post ID: " . get_the_ID() . "\n";
    echo "Template: single-" . get_post_type() . ".php → single.php → singular.php → index.php\n";
} elseif (is_page()) {
    echo "Tipo de página: Single Page\n";
    echo "Page ID: " . get_the_ID() . "\n";
    echo "Page slug: " . get_post_field('post_name') . "\n";
    echo "Template: page-" . get_post_field('post_name') . ".php → page.php → singular.php → index.php\n";
} elseif (is_category()) {
    echo "Tipo de página: Category Archive\n";
    echo "Category: " . $current->name . "\n";
    echo "Slug: " . $current->slug . "\n";
    echo "Template: category-" . $current->slug . ".php → category.php → archive.php → index.php\n";
} elseif (is_tag()) {
    echo "Tipo de página: Tag Archive\n";
    echo "Tag: " . $current->name . "\n";
    echo "Template: tag.php → archive.php → index.php\n";
} elseif (is_author()) {
    echo "Tipo de página: Author Archive\n";
    echo "Author: " . $current->display_name . "\n";
    echo "Template: author-" . $current->user_nicename . ".php → author.php → archive.php → index.php\n";
} elseif (is_date()) {
    echo "Tipo de página: Date Archive\n";
    echo "Template: date.php → archive.php → index.php\n";
} elseif (is_search()) {
    echo "Tipo de página: Search Results\n";
    echo "Template: search.php → index.php\n";
} elseif (is_404()) {
    echo "Tipo de página: 404 Not Found\n";
    echo "Template: 404.php → index.php\n";
} elseif (is_archive()) {
    echo "Tipo de página: Archive (genérico)\n";
    if (is_post_type_archive()) {
        echo "Post type: " . get_post_type() . "\n";
        echo "Template: archive-" . get_post_type() . ".php → archive.php → index.php\n";
    } else {
        echo "Template: archive.php → index.php\n";
    }
} else {
    echo "Tipo de página: Desconocido\n";
}

echo "\n";

// ==========================================
// 5. TEMPLATES DISPONIBLES EN ASTRA
// ==========================================

echo "--- 5. TEMPLATES EN EL TEMA ACTIVO ---\n\n";

$template_dir = get_template_directory();
$stylesheet_dir = get_stylesheet_directory();

echo "Theme: " . wp_get_theme()->Name . "\n";
echo "Parent: " . get_template() . "\n";
echo "Child: " . get_stylesheet() . "\n\n";

$template_files = array(
    'index.php' => 'Plantilla base (último recurso)',
    'front-page.php' => 'Página principal',
    'home.php' => 'Blog/home',
    'single.php' => 'Posts individuales',
    'page.php' => 'Páginas',
    'archive.php' => 'Archives (categorías, tags, etc.)',
    'search.php' => 'Resultados de búsqueda',
    '404.php' => 'Página de error 404',
    'category.php' => 'Categoría',
    'tag.php' => 'Tag',
    'author.php' => 'Autor',
    'date.php' => 'Fecha',
    'tag.php' => 'Tag',
    'sidebar.php' => 'Sidebar',
    'footer.php' => 'Footer',
    'header.php' => 'Header',
);

echo "Archivos de template en el tema:\n";
foreach ($template_files as $file => $desc) {
    $child_path = $stylesheet_dir . '/' . $file;
    $parent_path = $template_dir . '/' . $file;
    
    if (file_exists($child_path)) {
        echo "  ✓ {$file} (child theme) - {$desc}\n";
    } elseif (file_exists($parent_path)) {
        echo "  ✓ {$file} (parent theme) - {$desc}\n";
    } else {
        echo "  ✗ {$file} - {$desc}\n";
    }
}

echo "\n";

// ==========================================
// 6. PLUGIN TEMPLATES (WOOCCOMMERCE, ETC)
// ===========================================

echo "--- 6. TEMPLATES DE PLUGINS ---\n\n";

echo "Algunos pluginsSobrescriben templates:\n";
echo "  • WooCommerce: usa templates en wp-content/plugins/woocommerce/templates/\n";
echo "  • Easy Digital Downloads: wp-content/plugins/edd/templates/\n";
echo "  • Event Calendar: wp-content/plugins/the-events-calendar/views/\n\n";

echo "Para sobrescribir, copiar a tu theme child:\n";
echo "  wp-content/themes/astra-child/woocommerce/single-product.php\n\n";

// ==========================================
// 7. FUNCIONES ÚTILES
// ===========================================

echo "--- 7. FUNCIONES ÚTILES PARA TEMPLATES ---\n\n";

$template_functions = array(
    'get_template()' => 'Retorna el tema padre',
    'get_stylesheet()' => 'Retorna el tema hijo',
    'get_template_directory()' => 'Ruta absoluta del tema padre',
    'get_stylesheet_directory()' => 'Ruta absoluta del tema hijo',
    'get_template_part($slug)' => 'Carga template part (ej: get_template_part("content"))',
    'get_header()' => 'Carga header.php',
    'get_footer()' => 'Carga footer.php',
    'get_sidebar()' => 'Carga sidebar.php',
    'is_front_page()' => '¿Es homepage?',
    'is_home()' => '¿Es blog home?',
    'is_single()' => '¿Es single post?',
    'is_page()' => '¿Es page?',
    'is_category()' => '¿Es category archive?',
    'is_tag()' => '¿Es tag archive?',
    'is_author()' => '¿Es author archive?',
    'is_archive()' => '¿Es cualquier archive?',
    'is_404()' => '¿Es 404?',
    'is_search()' => '¿Es búsqueda?',
    'get_post_type()' => 'Obtiene el post type actual',
    'get_queried_object()' => 'Obtiene el objeto de la query actual',
);

foreach ($template_functions as $func => $desc) {
    echo "  • {$func} → {$desc}\n";
}

echo "\n=== FIN DEL BLOQUE 3 ===\n";
echo "\nPara más info: https://developer.wordpress.org/themes/basics/template-hierarchy/\n";