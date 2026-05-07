<?php
/**
 * Día 13 - Bloque 2: The Loop de WordPress
 * 
 * Este script demuestra:
 * 1. El Loop estándar de WordPress
 * 2. Funciones del Loop: the_title(), the_content(), the_excerpt(), the_permalink()
 * 3. WP_Query personalizado
 */

// Cargar WordPress
require_once __DIR__ . '/wp-load.php';

echo "=== DÍA 13 - BLOQUE 2: THE LOOP ===\n\n";

// ==========================================
// 1. ANATOMÍA DEL LOOP EN EL TEMA ASTRA
// ==========================================

echo "--- 1. EL LOOP EN ASTRA (tema activo) ---\n\n";

echo "El tema Astra usa un sistema de template parts.\n";
echo "Flow del Loop:\n\n";

echo "1. index.php (plantilla base)\n";
echo "   → astra_content_loop() [action hook]\n\n";

echo "2. template-parts/content.php (template part para posts)\n";
echo "   → the_title()      → Muestra el título del post\n";
echo "   → the_content()    → Muestra el contenido completo\n";
echo "   → the_excerpt()    → Muestra el excerpt (resumen)\n";
echo "   → the_permalink()  → URL del post\n";
echo "   → get_the_id()     → ID del post\n";
echo "   → get_post_class() → Clases CSS del post\n\n";

// ==========================================
// 2. CÓDIGO DEL LOOP ESTÁNDAR
// ==========================================

echo "--- 2. CÓDIGO CLÁSICO DEL LOOP ---\n\n";

echo "El Loop estándar de WordPress es así:\n\n";

echo "<?php\n";
echo "if ( have_posts() ) :\n";
echo "    while ( have_posts() ) : the_post();\n";
echo "        // Aquí dentro puedes usar:\n";
echo "        the_title();         // Título del post\n";
echo "        the_content();       // Contenido completo\n";
echo "        the_excerpt();       // Resumen del post\n";
echo "        the_permalink();     // URL del post\n";
echo "        the_ID();            // ID del post\n";
echo "        the_author();        // Autor\n";
echo "        the_date();          // Fecha\n";
echo "        the_time();          // Hora\n";
echo "        the_category();      // Categorías\n";
echo "        the_tags();          // Tags\n";
echo "        the_post_thumbnail(); // Imagen destacada\n";
echo "    endwhile;\n";
echo "else :\n";
echo "    echo 'No se encontraron posts';\n";
echo "endif;\n";
echo "?>\n\n";

// ==========================================
// 3. FUNCIONES DEL LOOP Y SUS EQUIVALENTES
// ==========================================

echo "--- 3. FUNCIONES DEL LOOP ---\n\n";

$loop_functions = array(
    'the_title()' => array(
        'desc' => 'Muestra/el título del post actual',
        'equiv' => 'get_the_title() - retorna en vez de imprimir'
    ),
    'the_content()' => array(
        'desc' => 'Muestra el contenido completo del post',
        'equiv' => 'get_the_content() - retorna en vez de imprimir'
    ),
    'the_excerpt()' => array(
        'desc' => 'Muestra el resumen (excerpt) del post',
        'equiv' => 'get_the_excerpt() - retorna en vez de imprimir'
    ),
    'the_permalink()' => array(
        'desc' => 'Muestra la URL del post',
        'equiv' => 'get_permalink() - retorna en vez de imprimir ( requiere ID )'
    ),
    'the_ID()' => array(
        'desc' => 'Muestra el ID del post actual',
        'equiv' => 'get_the_ID() - retorna en vez de imprimir'
    ),
    'the_author()' => array(
        'desc' => 'Muestra el nombre del autor',
        'equiv' => 'get_the_author() - retorna en vez de imprimir'
    ),
    'the_date()' => array(
        'desc' => 'Muestra la fecha de publicación',
        'equiv' => 'get_the_date() - retorna en vez de imprimir'
    ),
    'the_time()' => array(
        'desc' => 'Muestra la hora de publicación',
        'equiv' => 'get_the_time() - retorna en vez de imprimir'
    ),
    'the_category()' => array(
        'desc' => 'Muestra las categorías',
        'equiv' => 'get_the_category() - retorna array'
    ),
    'the_tags()' => array(
        'desc' => 'Muestra los tags',
        'equiv' => 'get_the_tags() - retorna array'
    ),
    'the_post_thumbnail()' => array(
        'desc' => 'Muestra la imagen destacada',
        'equiv' => 'get_the_post_thumbnail() - retorna en vez de imprimir'
    ),
);

foreach ($loop_functions as $func => $info) {
    echo "• {$func}\n";
    echo "  Descripción: {$info['desc']}\n";
    echo "  Alternativa: {$info['equiv']}\n\n";
}

// ==========================================
// 4. WP_QUERY PERSONALIZADO
// ==========================================

echo "--- 4. WP_QUERY PERSONALIZADO ---\n\n";

echo "WP_Query permite crear loops personalizados:\n\n";

// Ejemplo de WP_Query
$args = array(
    'post_type' => 'post',
    'posts_per_page' => 3,
    'category_name' => 'noticias',
    'post_status' => 'publish',
);

echo "Ejemplo de código:\n\n";

echo "<?php\n";
echo "\$args = array(\n";
echo "    'post_type' => 'post',\n";
echo "    'posts_per_page' => 3,\n";
echo "    'category_name' => 'noticias',\n";
echo "    'post_status' => 'publish',\n";
echo ");\n";
echo "\n";
echo "\$my_query = new WP_Query(\$args);\n";
echo "\n";
echo "if (\$my_query->have_posts()) :\n";
echo "    while (\$my_query->have_posts()) : \$my_query->the_post();\n";
echo "        echo '<h2>' . get_the_title() . '</h2>';\n";
echo "        echo '<p>' . get_the_excerpt() . '</p>';\n";
echo "        echo '<a href=\"' . get_permalink() . '\">Leer más</a>';\n";
echo "    endwhile;\n";
echo "    wp_reset_postdata();\n";
echo "endif;\n";
echo "?>\n\n";

// ==========================================
// 5. DEMOSTRACIÓN EN VIVO
// ==========================================

echo "--- 5. DEMOSTRACIÓN EN VIVO ---\n\n";

// WP_Query para mostrar últimos posts
$demo_query = new WP_Query(array(
    'post_type' => array('post', 'page'),
    'posts_per_page' => 5,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
));

echo "Últimos 5 posts/páginas del sitio:\n\n";

if ($demo_query->have_posts()) {
    $count = 0;
    while ($demo_query->have_posts() && $count < 5) {
        $demo_query->the_post();
        $count++;
        
        echo "{$count}. " . get_the_title() . "\n";
        echo "   Tipo: " . get_post_type() . " | ID: " . get_the_ID() . "\n";
        echo "   URL: " . get_permalink() . "\n";
        
        $excerpt = get_the_excerpt();
        if (strlen($excerpt) > 80) {
            $excerpt = substr($excerpt, 0, 80) . '...';
        }
        echo "   Excerpt: {$excerpt}\n";
        echo "\n";
    }
    wp_reset_postdata();
} else {
    echo "No se encontraron posts.\n";
}

echo "\n";

// ==========================================
// 6. LOOP PARA PRODUCTS (WOOCOMMERCE)
// ===========================================

echo "--- 6. WP_QUERY PARA PRODUCTOS WOOCOMMERCE ---\n\n";

$product_args = array(
    'post_type' => 'product',
    'posts_per_page' => 4,
    'post_status' => 'publish',
);

$product_query = new WP_Query($product_args);

echo "Productos en la tienda (" . $product_query->found_posts . " total):\n\n";

if ($product_query->have_posts()) {
    $p_count = 0;
    while ($product_query->have_posts() && $p_count < 4) {
        $product_query->the_post();
        global $product;
        $p_count++;
        
        echo "{$p_count}. " . get_the_title() . "\n";
        echo "   ID: " . get_the_ID() . "\n";
        echo "   Price: " . ($product ? $product->get_price() : 'N/A') . "\n";
        echo "   URL: " . get_permalink() . "\n\n";
    }
    wp_reset_postdata();
} else {
    echo "No se encontraron productos.\n";
}

echo "\n=== FIN DEL BLOQUE 2 ===\n";