<?php
// Script para ver los productos con sus imágenes
// Accede a este archivo desde el navegador

require_once('../public/wp-load.php');

$products = wc_get_products([
    'limit' => -1,
    'orderby' => 'id',
    'order' => 'ASC',
    'visibility' => 'visible'
]);

echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Productos Artyom</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .product-card { background: white; border-radius: 10px; padding: 15px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .product-card img { width: 100%; height: 250px; object-fit: cover; border-radius: 8px; }
        .product-card h3 { margin: 10px 0 5px; color: #333; font-size: 16px; }
        .product-card .price { color: #c0392b; font-weight: bold; font-size: 18px; }
        .product-card .description { color: #666; font-size: 14px; margin-top: 10px; }
        .product-card .short-description { color: #888; font-size: 13px; margin-top: 5px; }
        h1 { color: #333; text-align: center; }
    </style>
</head>
<body>
    <h1>🛍️ Productos Artyom (' . count($products) . ' productos)</h1>
    <div class="product-grid">';

foreach ($products as $product) {
    $img = wp_get_attachment_image_url($product->get_image_id(), 'medium') ?: wc_placeholder_img_src();
    $description = $product->get_description();
    $short_description = $product->get_short_description();
    
    echo '<div class="product-card">';
    echo '<img src="' . esc_url($img) . '" alt="' . esc_attr($product->get_name()) . '">';
    echo '<h3>' . esc_html($product->get_name()) . '</h3>';
    echo '<p class="price">' . wp_kses_post($product->get_price_html()) . '</p>';
    echo '<p class="short-description"><strong>Descripción corta:</strong> ' . esc_html(wp_strip_all_tags($short_description)) . '</p>';
    echo '<p class="description"><strong>Descripción:</strong> ' . esc_html(wp_strip_all_tags($description)) . '</p>';
    echo '</div>';
}

echo '    </div>
</body>
</html>';
?>
