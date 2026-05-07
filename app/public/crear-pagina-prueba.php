<?php
/**
 * Día 11 - Script para crear página de prueba del shortcode
 * Tienda de Ropa "Artyom"
 */
require_once __DIR__ . '/wp-load.php';

// Verificar si ya existe la página
$pagina_existente = get_page_by_path('posts-recientes-prueba');

if ($pagina_existente) {
    echo '<p>La página ya existe: <a href="' . esc_url(get_permalink($pagina_existente->ID)) . '">' . esc_html($pagina_existente->post_title) . '</a></p>';
} else {
    // Crear la página
    $pagina_id = wp_insert_post([
        'post_title' => 'Posts Recientes - Prueba',
        'post_name' => 'posts-recientes-prueba',
        'post_content' => '[ultimos_posts numposts="5"]',
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_author' => 1,
    ]);
    
    if (!is_wp_error($pagina_id)) {
        echo '<p style="color: green;">✅ Página creada exitosamente</p>';
        echo '<p><a href="' . esc_url(get_permalink($pagina_id)) . '" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Ver página de prueba</a></p>';
    } else {
        echo '<p style="color: red;">❌ Error al crear la página: ' . esc_html($pagina_id->get_error_message()) . '</p>';
    }
}

echo '<p><a href="limpiar-paginas.php">← Ver todas las páginas</a></p>';