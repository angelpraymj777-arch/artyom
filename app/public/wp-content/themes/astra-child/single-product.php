<?php
/**
 * Single Product Template - Child Theme Override
 * 
 * Este archivo sobrescribe single-product.php del parent theme (Astra)
 * o single.php si no existe single-product.php en el padre.
 * 
 * IMPORTANTE: WooCommerce usa su propia jerarquía de templates:
 * - single-product.php (WooCommerce) → single.php (WordPress)
 * 
 * Este archivo solo funciona si WooCommerce no tiene su propio template.
 * Para sobrescribir templates de WooCommerce, usar:
 * wp-content/themes/astra-child/woocommerce/single-product.php
 * 
 * @package Astra Child
 */

get_header();
?>

<style>
.product-custom-template {
    max-width: 800px;
    margin: 40px auto;
    padding: 20px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    background: #f9f9f9;
}
.product-custom-template h1 {
    color: #333;
    border-bottom: 2px solid #ccc;
    padding-bottom: 10px;
}
.product-custom-template h2 {
    color: #555;
    margin-top: 20px;
}
.product-info {
    background: #fff;
    padding: 15px;
    border-radius: 4px;
    margin: 15px 0;
}
.product-price {
    font-size: 24px;
    color: #2ecc71;
    font-weight: bold;
}
</style>

<div class="product-custom-template">
    <h1>Soy el template personalizado de producto</h1>
    <p><em>Este archivo: <code>single-product.php</code> en el child theme</em></p>
    
    <div class="product-info">
        <?php
        while (have_posts()) : the_post();
            global $product;
            ?>
            <h2><?php the_title(); ?></h2>
            
            <?php if ($product) : ?>
                <p class="product-price">
                    Precio: $<?php echo number_format($product->get_price(), 2); ?>
                </p>
                <p>SKU: <?php echo $product->get_sku(); ?></p>
                <p>Status: <?php echo $product->get_status(); ?></p>
            <?php endif; ?>
            
            <hr>
            
            <div class="product-content">
                <?php the_content(); ?>
            </div>
            
            <hr>
            
            <p>
                <small>
                    Template: <code>single-product.php</code> (child theme)<br>
                    Post ID: <?php the_ID(); ?><br>
                    Post Type: <?php echo get_post_type(); ?>
                </small>
            </p>
            <?php
        endwhile;
        ?>
    </div>
    
    <p>
        <a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">
            ← Volver a la tienda
        </a>
    </p>
</div>

<?php get_footer(); ?>