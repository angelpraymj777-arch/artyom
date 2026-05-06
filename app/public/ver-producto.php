<?php
// Script para ver y editar un producto específico
// Accede a este archivo desde el navegador: ver-producto.php?slug=mila-dual-pocket-pant

require_once('../public/wp-load.php');

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$new_description = isset($_POST['new_description']) ? $_POST['new_description'] : '';
$new_short_description = isset($_POST['new_short_description']) ? $_POST['new_short_description'] : '';
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if ($product_id > 0 && !empty($new_description)) {
    $product = wc_get_product($product_id);
    if ($product) {
        $product->set_description($new_description);
        if (!empty($new_short_description)) {
            $product->set_short_description($new_short_description);
        }
        $product->save();
        echo '<p style="color: green; font-weight: bold;">✅ Producto actualizado exitosamente!</p>';
        echo '<p><a href="' . get_permalink($product_id) . '">Ver el producto</a></p>';
        echo '<p><a href="?slug=' . $slug . '">Volver</a></p>';
        exit;
    }
}

if (empty($slug)) {
    echo '<h1>Error: Debes especificar el slug del producto</h1>';
    echo '<p>Usa: ver-producto.php?slug=nombre-del-producto</p>';
    exit;
}

$product = wc_get_product(wc_get_product_id_by_slug($slug));

if (!$product) {
    echo '<h1>Producto no encontrado</h1>';
    echo '<p>No se encontró ningún producto con el slug: ' . esc_html($slug) . '</p>';
    exit;
}

$img = wp_get_attachment_image_url($product->get_image_id(), 'large') ?: wc_placeholder_img_src();
$gallery_images = $product->get_gallery_image_ids();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Editar: <?php echo esc_html($product->get_name()); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        .product-header { display: flex; gap: 30px; margin-bottom: 30px; }
        .product-image img { max-width: 400px; border-radius: 10px; }
        .product-info h1 { margin: 0 0 10px; color: #333; }
        .price { color: #c0392b; font-size: 24px; font-weight: bold; margin-bottom: 15px; }
        .section { margin-bottom: 25px; padding: 20px; background: #f9f9f9; border-radius: 8px; }
        .section h3 { margin-top: 0; color: #333; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group textarea { width: 100%; min-height: 100px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-family: Arial, sans-serif; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-update { background: #c0392b; color: white; padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-update:hover { background: #a93226; }
        .gallery { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 15px; }
        .gallery img { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; }
        .current-content { background: #fff3cd; padding: 15px; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="product-header">
            <div class="product-image">
                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($product->get_name()); ?>">
                <?php if (!empty($gallery_images)): ?>
                <div class="gallery">
                    <h4>Galería:</h4>
                    <?php foreach ($gallery_images as $img_id): ?>
                        <img src="<?php echo esc_url(wp_get_attachment_image_url($img_id, 'thumbnail')); ?>">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <h1><?php echo esc_html($product->get_name()); ?></h1>
                <p class="price"><?php echo wp_kses_post($product->get_price_html()); ?></p>
                <p><strong>ID:</strong> <?php echo $product->get_id(); ?></p>
                <p><strong>SKU:</strong> <?php echo esc_html($product->get_sku()); ?></p>
                <p><strong>Stock:</strong> <?php echo $product->get_stock_quantity() !== null ? $product->get_stock_quantity() : 'Ilimitado'; ?></p>
            </div>
        </div>
        
        <form method="post">
            <input type="hidden" name="product_id" value="<?php echo $product->get_id(); ?>">
            <input type="hidden" name="slug" value="<?php echo esc_attr($slug); ?>">
            
            <div class="section">
                <h3>📝 Descripción Corta Actual:</h3>
                <div class="current-content"><?php echo wp_kses_post($product->get_short_description()); ?></div>
                <div class="form-group">
                    <label for="new_short_description">Nueva Descripción Corta:</label>
                    <textarea name="new_short_description" id="new_short_description" placeholder="Ingresa la nueva descripción corta en español..."></textarea>
                </div>
            </div>
            
            <div class="section">
                <h3>📄 Descripción Completa Actual:</h3>
                <div class="current-content"><?php echo wp_kses_post($product->get_description()); ?></div>
                <div class="form-group">
                    <label for="new_description">Nueva Descripción Completa (en español):</label>
                    <textarea name="new_description" id="new_description" rows="10" placeholder="Ingresa la nueva descripción completa en español. Puedes usar HTML si lo necesitas..."></textarea>
                </div>
            </div>
            
            <button type="submit" class="btn-update">Actualizar Producto</button>
        </form>
    </div>
</body>
</html>
