<?php
/**
 * Día 11 - Práctica APIs WordPress
 * Tienda de Ropa "Artyom"
 * Ejercicios con get_posts(), get_post_meta(), wp_remote_get(), WP_Query
 */
require_once __DIR__ . '/wp-load.php';

echo "=== APIs WordPress - Tienda de Ropa Artyom ===\n\n";

// ============================================
// 1. get_posts() - Obtener últimos posts
// ============================================
echo "=== 1. get_posts() ===\n";
$posts = get_posts(['numberposts' => 3, 'post_status' => 'publish']);
echo "Últimos 3 posts:\n";
foreach ($posts as $post) {
    echo "- ID: {$post->ID} | Título: {$post->post_title}\n";
}
echo "\n";

// ============================================
// 2. get_post_meta() - Obtener metadatos de producto WooCommerce
// ============================================
echo "=== 2. get_post_meta() ===\n";
$productos = get_posts([
    'post_type' => 'product', 
    'numberposts' => 1, 
    'post_status' => 'publish'
]);

if (!empty($productos)) {
    $producto = $productos[0];
    $precio = get_post_meta($producto->ID, '_price', true);
    $sku = get_post_meta($producto->ID, '_sku', true);
    $stock = get_post_meta($producto->ID, '_stock', true);
    
    echo "Producto encontrado:\n";
    echo "- Título: {$producto->post_title}\n";
    echo "- Precio: " . ($precio ? '$' . $precio : 'No disponible') . "\n";
    echo "- SKU: " . ($sku ? $sku : 'No disponible') . "\n";
    echo "- Stock: " . ($stock ? $stock : 'No disponible') . "\n";
} else {
    echo "No se encontraron productos WooCommerce\n";
}
echo "\n";

// ============================================
// 3. wp_remote_get() - Obtener datos de API externa
// ============================================
echo "=== 3. wp_remote_get() ===\n";
$response = wp_remote_get('https://api.github.com/users/octocat');

if (is_wp_error($response)) {
    echo "Error: " . $response->get_error_message() . "\n";
} else {
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if ($data && isset($data['login'])) {
        echo "Usuario GitHub:\n";
        echo "- Login: {$data['login']}\n";
        echo "- Nombre: " . ($data['name'] ?? 'No disponible') . "\n";
        echo "- Seguidores: {$data['followers']}\n";
    }
}
echo "\n";

// ============================================
// 4. WP_Query vs get_posts()
// ============================================
echo "=== 4. WP_Query vs get_posts() ===\n";
$wp_query_obj = new WP_Query(['posts_per_page' => 2, 'post_status' => 'publish']);

echo "Usando WP_Query:\n";
if ($wp_query_obj->have_posts()) {
    $contador = 0;
    while ($wp_query_obj->have_posts() && $contador < 2) {
        $wp_query_obj->the_post();
        echo "- ID: " . get_the_ID() . " | Título: " . get_the_title() . "\n";
        $contador++;
    }
    wp_reset_postdata();
}

echo "\n=== Resumen APIs WordPress ===\n";
echo "✓ get_posts() - obtiene array de posts\n";
echo "✓ get_post_meta() - obtiene metadatos de un post\n";
echo "✓ wp_remote_get() - hace peticiones HTTP\n";
echo "✓ WP_Query - clase avanzada para consultas\n";
echo "\n¡Practica APIs WordPress completada!\n";