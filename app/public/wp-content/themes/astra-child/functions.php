<?php
// Salir si se accede directamente
if ( !defined( 'ABSPATH' ) ) exit;

// Desactivar modo Coming Soon de WooCommerce para que funcionen las páginas de productos
// Estas líneas sobreescriben las opciones de la base de datos directamente
add_filter( 'pre_option_woocommerce_coming_soon', '__return_false' );
add_filter( 'pre_option_woocommerce_store_pages_only', '__return_false' );

// También forzar la actualización de las opciones al cargar el sitio
add_action( 'init', function() {
    if ( get_option( 'woocommerce_coming_soon' ) === 'yes' ) {
        update_option( 'woocommerce_coming_soon', 'no' );
    }
    if ( get_option( 'woocommerce_store_pages_only' ) === 'yes' ) {
        update_option( 'woocommerce_store_pages_only', 'no' );
    }
}, 1 );

// COMIENZO DE ACCIÓN DE CARGA DEL TEMA PADRE
// AUTO GENERADO - No modificar o eliminar los marcadores de comentario arriba o abajo:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'astra-theme-css','woocommerce-layout','woocommerce-smallscreen','woocommerce-general' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// FIN DE ACCIÓN DE CARGA DEL TEMA PADRE

// Cambiar el texto de "Leer más" en los extractos
add_filter( 'excerpt_more', function() {
    return '... <a class="read-more-link" href="' . get_permalink() . '"> Descubre más sobre Artyom</a>';
}, 21 );

// Crear shortcode para el año actual
add_shortcode( 'anio_actual', function() {
    return date( 'Y' );
});

/**
 * Shortcode Artyom - Grid + Carrusel de productos
 */
add_shortcode('artyom_home', function($atts) {
    $atts = shortcode_atts([
        'limit' => 8,
        'columns' => 4
    ], $atts, 'artyom_home');

    // Obtener productos
    $products = wc_get_products([
        'limit' => intval($atts['limit']),
        'orderby' => 'id',
        'order' => 'DESC',
        'visibility' => 'visible'
    ]);

    // Grid de productos WooCommerce
    $grid = do_shortcode('[products limit="' . intval($atts['limit']) . '" columns="4" orderby="id" order="DESC" visibility="visible"]');

    // Carrusel dinámico
    $carousel = '';
    if (!empty($products)) {
        $carousel .= '<div class="artyom-carousel-section">';
        $carousel .= '<h2>⭐ Productos Destacados</h2>';
        $carousel .= '<div class="artyom-carousel-container">';
        $carousel .= '<div class="artyom-carousel-track">';

        foreach ($products as $product) {
            $img = wp_get_attachment_image_url($product->get_image_id(), 'medium') ?: wc_placeholder_img_src();
            $carousel .= '<div class="artyom-carousel-slide">';
            $carousel .= '<a href="' . get_permalink($product->get_id()) . '">';
            $carousel .= '<img src="' . esc_url($img) . '" alt="' . esc_attr($product->get_name()) . '">';
            $carousel .= '<div class="slide-overlay">';
            $carousel .= '<span class="slide-title">' . esc_html($product->get_name()) . '</span>';
            $carousel .= '<span class="slide-price">' . $product->get_price_html() . '</span>';
            $carousel .= '</div></a></div>';
        }

        $carousel .= '</div>';
        $carousel .= '<button class="artyom-carousel-btn prev" onclick="moveArtyomCarousel(-1)">❮</button>';
        $carousel .= '<button class="artyom-carousel-btn next" onclick="moveArtyomCarousel(1)">❯</button>';
        $carousel .= '</div></div>';
    }

    // HTML completo
    $output = '<div class="artyom-homepage">';
    $output .= '<div class="artyom-header-section">';
    $output .= '<h1>🛍️ Bienvenido a Artyom</h1>';
    $output .= '<p>Descubre nuestros productos exclusivos</p>';
    $output .= '</div>';
    $output .= '<div class="artyom-products-section"><h2>Nuestros Productos</h2>' . $grid . '</div>';
    $output .= $carousel;
    $output .= '</div>';

    // CSS y JS (solo una vez)
    static $added = false;
    if (!$added) {
        $output .= '<style>
.artyom-homepage { max-width:1400px; margin:0 auto; padding:20px; font-family:Segoe UI,sans-serif; }
.artyom-header-section { text-align:center; padding:60px 20px; background:linear-gradient(135deg,#667eea 0%,#764ba2 100%); color:white; border-radius:20px; margin-bottom:50px; }
.artyom-header-section h1 { font-size:3em; margin-bottom:15px; text-shadow:2px 2px 4px rgba(0,0,0,0.2); }
.artyom-header-section p { font-size:1.3em; opacity:0.9; }
.artyom-products-section h2, .artyom-carousel-section h2 { text-align:center; font-size:2.2em; color:#333; margin-bottom:40px; }
.artyom-products-section h2::after, .artyom-carousel-section h2::after { content:""; display:block; width:80px; height:4px; background:linear-gradient(135deg,#667eea,#764ba2); margin:15px auto 0; border-radius:2px; }
.artyom-carousel-section { margin-bottom:60px; }
.artyom-carousel-container { position:relative; width:100%; overflow:hidden; border-radius:15px; box-shadow:0 10px 40px rgba(0,0,0,0.1); background:#fff; }
.artyom-carousel-track { display:flex; gap:20px; transition:transform 0.5s ease-in-out; padding:20px; }
.artyom-carousel-slide { min-width:calc(25% - 20px); position:relative; border-radius:12px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1); transition:transform 0.3s ease; }
.artyom-carousel-slide:hover { transform:translateY(-10px); box-shadow:0 15px 30px rgba(0,0,0,0.2); }
.artyom-carousel-slide img { width:100%; height:250px; object-fit:cover; display:block; }
.artyom-carousel-slide a { text-decoration:none; color:inherit; display:block; }
.slide-overlay { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top,rgba(0,0,0,0.85),transparent); color:white; padding:20px 15px; display:flex; flex-direction:column; gap:5px; }
.slide-title { font-size:1em; font-weight:600; }
.slide-price { font-size:0.9em; color:#a8e6cf; }
.artyom-carousel-btn { position:absolute; top:50%; transform:translateY(-50%); background:rgba(102,126,234,0.9); color:white; border:none; width:50px; height:50px; border-radius:50%; cursor:pointer; font-size:20px; z-index:10; transition:all 0.3s ease; display:flex; align-items:center; justify-content:center; }
.artyom-carousel-btn:hover { background:rgba(118,75,162,1); transform:translateY(-50%) scale(1.1); }
.artyom-carousel-btn.prev { left:15px; }
.artyom-carousel-btn.next { right:15px; }
@media(max-width:768px) { .artyom-header-section h1{font-size:2em} .artyom-header-section{padding:40px 15px} .artyom-carousel-slide{min-width:calc(50% - 10px)} .artyom-carousel-slide img{height:180px} }
@media(max-width:480px) { .artyom-carousel-slide{min-width:calc(100% - 20px)} }
</style>';
        $output .= '<script>
let ap=0;
function moveArtyomCarousel(d){
    const t=document.querySelector(".artyom-carousel-track");
    const s=document.querySelectorAll(".artyom-carousel-slide");
    if(!t||!s.length)return;
    const spv=window.innerWidth<480?1:window.innerWidth<768?2:4;
    const mx=s.length-spv;
    ap+=d;
    if(ap<0)ap=0;
    if(ap>mx)ap=mx;
    t.style.transform="translateX(-"+(ap*(100/spv))+"%)";
}
document.addEventListener("keydown",e=>{if(e.key==="ArrowLeft")moveArtyomCarousel(-1);if(e.key==="ArrowRight")moveArtyomCarousel(1);});
</script>';
        $added=true;
    }
    return $output;
});

/**
 * Crear página "Nosotros" al inicializar el tema
 */
add_action('init', function() {
    // Verificar si la página ya existe
    $pagina_nosotros = get_page_by_title('Nosotros');
    
    if (!$pagina_nosotros) {
        // Crear la página
        wp_insert_post([
            'post_title' => 'Nosotros',
            'post_name' => 'nosotros',
            'post_content' => '
<div class="artyom-nosotros-page">
    <div class="nosotros-hero">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1400" alt="Tienda Artyom">
        <div class="hero-overlay">
            <h1>Sobre Nosotros</h1>
            <p>Tu destino para moda femenina y masculina de calidad</p>
        </div>
    </div>
    
    <div class="nosotros-content">
        <div class="nosotros-intro">
            <img src="https://images.unsplash.com/photo-1558171813-4c088753af8f?w=800" alt="Moda Artyom" class="intro-image">
            <h2>Bienvenido a Artyom</h2>
            <p>Somos tu tienda online de moda favorita. Ofrecemos prendas y accesorios de alta calidad que combinen estilo contemporáneo, comodidad excepcional y versatilidad para cada momento de tu vida.</p>
            <p>Desde nuestros inicios nos hemos enfocado en curar las mejores colecciones de ropa y accesorios, cuidadosamente seleccionados para mujer y hombre que buscan expresar su estilo único.</p>
        </div>
        
        <div class="nosotros-section">
            <h2 class="section-title">Nuestras Categorías</h2>
            <div class="nosotros-grid">
                <div class="grid-item">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=500" alt="Moda Femenina">
                    <div class="grid-item-content">
                        <h3>Ropa Femenina</h3>
                        <p>Desde vestidos elegantes hasta conjuntos casuales, prendas diseñadas para la mujer moderna.</p>
                    </div>
                </div>
                <div class="grid-item">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500" alt="Moda Masculina">
                    <div class="grid-item-content">
                        <h3>Ropa Masculina</h3>
                        <p>Camisas, pantalones y abrigos versátiles para el hombre contemporáneo.</p>
                    </div>
                </div>
                <div class="grid-item">
                    <img src="https://images.unsplash.com/photo-1606760227091-3dd870d97f1d?w=500" alt="Accesorios">
                    <div class="grid-item-content">
                        <h3>Accesorios</h3>
                        <p>Bolsos, cinturones y joyería que elevan cualquier conjunto.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="nosotros-section bg-alt">
            <h2 class="section-title">Nuestra Esencia</h2>
            <div class="nosotros-mission">
                <div class="mission-card">
                    <span class="mission-icon">🎯</span>
                    <h3>Misión</h3>
                    <p>Ofrecer acceso a moda de calidad a precios accesibles, con prendas cuidadosamente seleccionadas que combinan últimas tendencias con piezas atemporales.</p>
                </div>
                <div class="mission-card">
                    <span class="mission-icon">🚀</span>
                    <h3>Visión</h3>
                    <p>Convertirnos en la tienda online líder de moda en Argentina, reconocidas por anticipar tendencias y ofrecer productos que inspiren confianza.</p>
                </div>
            </div>
        </div>
        
        <div class="nosotros-section">
            <h2 class="section-title">Lo Que Nos Define</h2>
            <div class="values-container">
                <div class="value-box">
                    <span class="value-icon">✨</span>
                    <h4>Estilo Auténtico</h4>
                    <p>Cada pieza seleccionada para ayudarte a expresar tu personalidad.</p>
                </div>
                <div class="value-box">
                    <span class="value-icon">💎</span>
                    <h4>Calidad Premium</h4>
                    <p>Proveedores que cumplen rigurosos estándares de calidad.</p>
                </div>
                <div class="value-box">
                    <span class="value-icon">🌱</span>
                    <h4>Moda Sostenible</h4>
                    <p>Marcas comprometidas con prácticas éticas.</p>
                </div>
                <div class="value-box">
                    <span class="value-icon">💡</span>
                    <h4>Últimas Tendencias</h4>
                    <p>Catálogo actualizado constantemente.</p>
                </div>
            </div>
        </div>
        
        <div class="nosotros-stats">
            <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Productos</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">2000+</span>
                <span class="stat-label">Clientes</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50+</span>
                <span class="stat-label">Marcas</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">4.9</span>
                <span class="stat-label">Valoración</span>
            </div>
        </div>
        
        <div class="nosotros-cta">
            <h3>¿Listo para descubrir nuestra moda?</h3>
            <p>Explora nuestras colecciones y encuentra las piezas perfectas para tu estilo.</p>
            <a href="' . home_url('/') . '" class="cta-button">Ver Nuevas Llegadas</a>
        </div>
    </div>
</div>',
            'post_type' => 'page',
            'post_status' => 'publish',
            'post_author' => 1,
        ]);
    }
});

// Estilos de la página Nosotros
add_action('wp_head', function() {
    if (is_page('nosotros')) {
        echo '<style>
.artyom-nosotros-page { max-width:1200px; margin:0 auto; padding:0 20px 60px; font-family:"Segoe UI",system-ui,sans-serif; color:#333; background:#fff; }
.nosotros-hero { position:relative; height:450px; overflow:hidden; margin:0 0 60px; border-radius:0 0 20px 20px; }
.nosotros-hero img { width:100%; height:100%; object-fit:cover; display:block; }
.hero-overlay { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top,rgba(0,0,0,0.8),transparent); padding:40px; text-align:center; color:#fff; }
.hero-overlay h1 { font-size:2.8em; margin:0 0 10px; font-weight:300; letter-spacing:3px; }
.hero-overlay p { font-size:1.2em; opacity:0.9; margin:0; }
.nosotros-content { max-width:1100px; margin:0 auto; padding:0 40px; }
.nosotros-intro { text-align:center; background:#f8f9fa; padding:50px 40px; border-radius:16px; margin-bottom:60px; }
.intro-image { width:100%; max-width:700px; height:300px; object-fit:cover; border-radius:12px; margin:0 auto 30px; display:block; }
.nosotros-intro h2 { font-size:2em; color:#1a1a2e; margin:0 0 20px; font-weight:400; }
.nosotros-intro p { font-size:1.1em; line-height:1.9; color:#555; max-width:700px; margin:0 auto 15px; }
.nosotros-section { margin-bottom:60px; text-align:center; }
.section-title { font-size:2em; color:#1a1a2e; margin:0 0 40px; font-weight:400; position:relative; }
.section-title::after { content:""; display:block; width:60px; height:4px; background:#c0392b; margin:15px auto 0; border-radius:2px; }
.nosotros-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:30px; max-width:1000px; margin:0 auto; }
.grid-item { background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition:transform 0.3s ease; text-align:center; }
.grid-item:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.15); }
.grid-item img { width:100%; max-width:400px; height:200px; object-fit:cover; display:block; margin:0 auto; }
.grid-item-content { padding:25px 20px; text-align:center; }
.grid-item-content h3 { font-size:1.2em; color:#1a1a2e; margin:0 0 10px; text-align:center; }
.grid-item-content p { font-size:0.95em; color:#666; line-height:1.6; margin:0; text-align:center; }
.bg-alt { background:#f8f9fa; padding:50px 40px; border-radius:16px; margin:0 -40px 60px -40px; overflow:hidden; }
.nosotros-mission { display:grid; grid-template-columns:repeat(2,1fr); gap:30px; max-width:800px; margin:0 auto; }
.mission-card { background:#fff; padding:35px 30px; border-radius:16px; text-align:center; }
.mission-icon { font-size:2.5em; display:block; margin-bottom:15px; }
.mission-card h3 { font-size:1.3em; color:#1a1a2e; margin:0 0 12px; }
.mission-card p { font-size:1em; color:#555; line-height:1.7; margin:0; }
.values-container { display:grid; grid-template-columns:repeat(4,1fr); gap:25px; max-width:1000px; margin:0 auto; text-align:center; }
.value-box { background:#f8f9fa; padding:30px 20px; border-radius:16px; text-align:center; transition:transform 0.3s ease; }
.value-box:hover { transform:translateY(-5px); }
.value-icon { font-size:2.2em; display:block; margin-bottom:12px; }
.value-box h4 { font-size:1.05em; color:#1a1a2e; margin:0 0 8px; text-align:center; }
.value-box p { font-size:0.9em; color:#666; line-height:1.5; margin:0; text-align:center; }
.nosotros-stats { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; max-width:800px; margin:0 auto 60px; }
.stat-item { background:linear-gradient(135deg,#c0392b,#a93226); padding:35px 20px; border-radius:16px; text-align:center; color:#fff; }
.stat-number { font-size:2.2em; font-weight:700; display:block; margin-bottom:5px; }
.stat-label { font-size:0.95em; opacity:0.9; }
.nosotros-cta { background:#1a1a2e; padding:50px 40px; border-radius:16px; text-align:center; color:#fff; overflow:hidden; margin-bottom:60px; }
.nosotros-cta h3 { font-size:1.6em; margin:0 0 15px; }
.nosotros-cta p { font-size:1.05em; opacity:0.9; margin:0 0 25px; max-width:500px; margin-left:auto; margin-right:auto; }
.cta-button { display:inline-block; padding:14px 35px; background:#c0392b; color:#fff; text-decoration:none; border-radius:30px; font-weight:600; transition:all 0.3s ease; }
.cta-button:hover { background:#fff; color:#c0392b; transform:translateY(-3px); }
/* Corregir footer y layout */
.site-footer, .ast-footer-copyright, footer { background:#f0f0f0 !important; }
body { overflow-x:hidden; }
.artyom-nosotros-page { overflow:hidden; }
#page { overflow:visible; }
@media(max-width:900px) { .nosotros-grid { grid-template-columns:repeat(2,1fr); } .values-container { grid-template-columns:repeat(2,1fr); } .nosotros-stats { grid-template-columns:repeat(2,1fr); } .nosotros-mission { grid-template-columns:1fr; } }
@media(max-width:600px) { .nosotros-hero { height:300px; } .hero-overlay h1 { font-size:2em; } .nosotros-grid { grid-template-columns:1fr; } .values-container { grid-template-columns:1fr; } .nosotros-stats { grid-template-columns:1fr; } .nosotros-intro { padding:40px 25px; } .intro-image { height:200px; } }
</style>';
    }
});

/**
 * Crear página "Servicios" al inicializar el tema
 */
add_action('init', function() {
    // Eliminar página Servicios existente si existe
    $pagina_servicios = get_page_by_title('Servicios');
    if ($pagina_servicios) {
        wp_delete_post($pagina_servicios->ID, true);
    }
    
    // Crear nueva página Servicios para tienda de ropa Artyom
    $contenido_servicios = '
<div class="artyom-servicios-page">
    <div class="servicios-hero">
        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1400" alt="Servicios Artyom">
        <div class="hero-overlay">
            <h1>Nuestros Servicios</h1>
            <p>Tu experiencia de compra en Artyom</p>
        </div>
    </div>
    
    <div class="servicios-content">
        <div class="servicios-intro">
            <h2>Bienvenido a nuestro servicio</h2>
            <p>En Artyom nos esforzamos por ofrecerte la mejor experiencia de compra. Desde envío gratuito hasta atención personalizada, estamos aquí para ti.</p>
        </div>
        
        <div class="servicios-section">
            <h2 class="section-title">Envío y Delivery</h2>
            <div class="servicios-grid">
                <div class="servicio-card">
                    <span class="servicio-icon">🚚</span>
                    <h3>Envío Gratis</h3>
                    <p>En pedidos superiores a $25.000 ARS. Recibe tus prendas favoritas sin costo adicional.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">⚡</span>
                    <h3>Envío Express</h3>
                    <p>Recibe tu pedido en 24-48 horas en toda Argentina. Solo $1.500 ARS adicionales.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">📦</span>
                    <h3>Retiro en Tienda</h3>
                    <p>Recoge tu pedido en nuestro punto de entrega en Buenos Aires, sin costo.</p>
                </div>
            </div>
        </div>
        
        <div class="servicios-section bg-alt">
            <h2 class="section-title">Cambios y Devoluciones</h2>
            <div class="servicios-grid">
                <div class="servicio-card">
                    <span class="servicio-icon">↩️</span>
                    <h3>Devolución Gratuita</h3>
                    <p>30 días para devolver cualquier producto. Sin preguntas, sin costos ocultos.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">👕</span>
                    <h3>Cambio de Talla</h3>
                    <p>¿No te queda bien? Cambia tu talla gratis en cualquier momento durante los primeros 15 días.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">💳</span>
                    <h3>Reembolso Rápido</h3>
                    <p>Reembolso en 5-7 días hábiles a tu método de pago original.</p>
                </div>
            </div>
        </div>
        
        <div class="servicios-section">
            <h2 class="section-title">Atención al Cliente</h2>
            <div class="servicios-grid">
                <div class="servicio-card">
                    <span class="servicio-icon">💬</span>
                    <h3>Chat en Vivo</h3>
                    <p>Asesores disponibles 24/7 para responder tus preguntas sobre productos y pedidos.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">📧</span>
                    <h3>Email Personalizado</h3>
                    <p>Respuesta a tu correo en menos de 12 horas. Estamos para ayudarte.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">📱</span>
                    <h3>WhatsApp</h3>
                    <p>Escríbenos directamente para una atención rápida y cercana.</p>
                </div>
            </div>
        </div>
        
        <div class="servicios-section bg-alt">
            <h2 class="section-title">Servicios Exclusivos</h2>
            <div class="servicios-grid">
                <div class="servicio-card">
                    <span class="servicio-icon">🎁</span>
                    <h3>Programa de Puntos</h3>
                    <p>Acumula puntos con cada compra y canjéalos por descuentos exclusivos.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">⭐</span>
                    <h3>Club de Miembros</h3>
                    <p>Accede a ventas privadas, early access a nuevas colecciones y ofertas especiales.</p>
                </div>
                <div class="servicio-card">
                    <span class="servicio-icon">📏</span>
                    <h3>Guía de Tallas</h3>
                    <p>Tabla de medidas detallada para que siempre elijas la talla correcta.</p>
                </div>
            </div>
        </div>
        
        <div class="servicios-section">
            <h2 class="section-title">Pagos y Seguridad</h2>
            <div class="pagos-container">
                <div class="pago-item">
                    <span class="pago-icon">🔒</span>
                    <h4>Pago Seguro</h4>
                    <p>Todos tus datos protegidos con encriptación SSL de 256 bits.</p>
                </div>
                <div class="pago-item">
                    <span class="pago-icon">💳</span>
                    <h4>Múltiples Formas de Pago</h4>
                    <p>Tarjetas de crédito/débito, Mercado Pago, Transferencia bancaria.</p>
                </div>
                <div class="pago-item">
                    <span class="pago-icon">🏦</span>
                    <h4>Pago en Cuotas</h4>
                    <p>Hasta 12 cuotas sin interés con tarjetas seleccionadas.</p>
                </div>
            </div>
        </div>
        
        <div class="servicios-cta">
            <h3>¿Tienes alguna pregunta?</h3>
            <p>Nuestro equipo está siempre disponible para ayudarte. Contáctanos por el medio que prefieras.</p>
            <a href="' . home_url('/') . '" class="cta-button">Volver al Inicio</a>
        </div>
    </div>
</div>';
    
    wp_insert_post([
        'post_title' => 'Servicios',
        'post_name' => 'servicios',
        'post_content' => $contenido_servicios,
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_author' => 1,
    ]);
});

// Estilos de la página Servicios
add_action('wp_head', function() {
    if (is_page('servicios')) {
        echo '<style>
.artyom-servicios-page { max-width:1200px; margin:0 auto; padding:0 20px 60px; font-family:"Segoe UI",system-ui,sans-serif; color:#333; background:#fff; }
.servicios-hero { position:relative; height:450px; overflow:hidden; margin:0 0 60px; border-radius:0 0 20px 20px; }
.servicios-hero img { width:100%; height:100%; object-fit:cover; display:block; }
.hero-overlay { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top,rgba(0,0,0,0.8),transparent); padding:40px; text-align:center; color:#fff; }
.hero-overlay h1 { font-size:2.8em; margin:0 0 10px; font-weight:300; letter-spacing:3px; }
.hero-overlay p { font-size:1.2em; opacity:0.9; margin:0; }
.servicios-content { max-width:1100px; margin:0 auto; padding:0 40px; }
.servicios-intro { text-align:center; background:#f8f9fa; padding:50px 40px; border-radius:16px; margin-bottom:60px; }
.servicios-intro h2 { font-size:2em; color:#1a1a2e; margin:0 0 20px; font-weight:400; }
.servicios-intro p { font-size:1.1em; line-height:1.9; color:#555; max-width:700px; margin:0 auto; }
.servicios-section { margin-bottom:60px; text-align:center; }
.section-title { font-size:2em; color:#1a1a2e; margin:0 0 40px; font-weight:400; position:relative; }
.section-title::after { content:""; display:block; width:60px; height:4px; background:#c0392b; margin:15px auto 0; border-radius:2px; }
.servicios-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:30px; max-width:1000px; margin:0 auto; }
.servicio-card { background:#fff; border-radius:16px; padding:40px 30px; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition:transform 0.3s ease; text-align:center; }
.servicio-card:hover { transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.15); }
.servicio-icon { font-size:2.5em; display:block; margin-bottom:15px; }
.servicio-card h3 { font-size:1.2em; color:#1a1a2e; margin:0 0 12px; text-align:center; }
.servicio-card p { font-size:0.95em; color:#666; line-height:1.6; margin:0; text-align:center; }
.bg-alt { background:#f8f9fa; padding:50px 40px; border-radius:16px; margin:0 -40px 60px -40px; overflow:hidden; }
.pagos-container { display:grid; grid-template-columns:repeat(3,1fr); gap:30px; max-width:900px; margin:0 auto; }
.pago-item { background:#fff; padding:35px 25px; border-radius:16px; text-align:center; box-shadow:0 5px 15px rgba(0,0,0,0.05); }
.pago-icon { font-size:2.2em; display:block; margin-bottom:12px; }
.pago-item h4 { font-size:1.1em; color:#1a1a2e; margin:0 0 10px; text-align:center; }
.pago-item p { font-size:0.9em; color:#666; line-height:1.5; margin:0; text-align:center; }
.servicios-cta { background:#1a1a2e; padding:50px 40px; border-radius:16px; text-align:center; color:#fff; overflow:hidden; margin-bottom:60px; }
.servicios-cta h3 { font-size:1.6em; margin:0 0 15px; }
.servicios-cta p { font-size:1.05em; opacity:0.9; margin:0 0 25px; max-width:500px; margin-left:auto; margin-right:auto; }
.cta-button { display:inline-block; padding:14px 35px; background:#c0392b; color:#fff; text-decoration:none; border-radius:30px; font-weight:600; transition:all 0.3s ease; }
.cta-button:hover { background:#fff; color:#c0392b; transform:translateY(-3px); }
.site-footer, .ast-footer-copyright, footer { background:#f0f0f0 !important; }
body { overflow-x:hidden; }
.artyom-servicios-page { overflow:hidden; }
#page { overflow:visible; }
@media(max-width:900px) { .servicios-grid { grid-template-columns:repeat(2,1fr); } .pagos-container { grid-template-columns:repeat(2,1fr); } }
@media(max-width:600px) { .servicios-hero { height:300px; } .hero-overlay h1 { font-size:2em; } .servicios-grid { grid-template-columns:1fr; } .pagos-container { grid-template-columns:1fr; } .servicios-intro { padding:40px 25px; } }
</style>';
    }
});

// ============================================
// DÍA 11 - Shortcode [ultimos_posts]
// ============================================

/**
 * Obtiene los últimos posts
 * @param int $numposts Número de posts a obtener
 * @return array Array de posts
 */
function obtener_ultimos_posts($numposts = 5) {
    return get_posts([
        'numberposts' => intval($numposts),
        'orderby' => 'date',
        'order' => 'DESC',
        'post_status' => 'publish'
    ]);
}

/**
 * Obtiene el precio especial de un post
 * @param object $post Objeto post de WordPress
 * @return string Precio especial o vacío si no existe
 */
function obtener_precio_especial_post($post) {
    return get_post_meta($post->ID, '_precio_especial', true) ?: '';
}

/**
 * Shortcode [ultimos_posts]
 * Muestra los últimos 5 posts en una lista <ul>
 */
function mi_ultimos_posts_shortcode($atts) {
    $atts = shortcode_atts([
        'numposts' => 5
    ], $atts, 'ultimos_posts');

    $posts = obtener_ultimos_posts(intval($atts['numposts']));
    
    if (empty($posts)) {
        return '<p>No hay posts disponibles.</p>';
    }

    $html = '<ul class="ultimos-posts-list">';
    foreach ($posts as $p) {
        $precio_especial = obtener_precio_especial_post($p);
        $li_class = $precio_especial ? 'has-special-price' : '';
        $html .= '<li class="' . esc_attr($li_class) . '">';
        $html .= '<a href="' . esc_url(get_permalink($p->ID)) . '">';
        $html .= esc_html($p->post_title);
        $html .= '</a>';
        if ($precio_especial) {
            $html .= ' <span class="special-price">' . esc_html($precio_especial) . '</span>';
        }
        $html .= '</li>';
    }
    $html .= '</ul>';

    // CSS inline para el shortcode
    static $added_styles = false;
    if (!$added_styles) {
        $html .= '<style>
        .ultimos-posts-list { list-style:none; padding:0; margin:20px 0; }
        .ultimos-posts-list li { padding:10px 0; border-bottom:1px solid #eee; }
        .ultimos-posts-list li:last-child { border-bottom:none; }
        .ultimos-posts-list a { color:#333; text-decoration:none; }
        .ultimos-posts-list a:hover { color:#667eea; }
        .ultimos-posts-list .special-price { color:#c0392b; font-weight:bold; margin-left:10px; }
        </style>';
        $added_styles = true;
    }

    return $html;
}
add_shortcode('ultimos_posts', 'mi_ultimos_posts_shortcode');

// ============================================
// DÍA 12 - AJAX Handlers
// ============================================

/**
 * AJAX: Cargar productos para práctica del día 12
 */
function artyom_ajax_cargar_productos() {
    // Verificar nonce por seguridad
    if (!wp_verify_nonce($_POST['nonce'], 'artyom_ajax_nonce')) {
        wp_send_json_error('Nonce inválido');
        return;
    }
    
    // Verificar que es una petición AJAX
    if (!defined('DOING_AJAX') || !DOING_AJAX) {
        wp_send_json_error('No es AJAX');
        return;
    }
    
    // Obtener productos (usando WooCommerce si está disponible)
    $productos = [];
    
    if (function_exists('wc_get_products')) {
        $products = wc_get_products([
            'limit' => 5,
            'orderby' => 'date',
            'order' => 'DESC'
        ]);
        
        foreach ($products as $product) {
            $productos[] = [
                'id' => $product->get_id(),
                'nombre' => $product->get_name(),
                'precio' => $product->get_price(),
                'stock' => $product->get_stock_quantity() ?: 0
            ];
        }
    } else {
        // fallback: usar get_posts
        $posts = get_posts([
            'post_type' => 'product',
            'numberposts' => 5,
            'post_status' => 'publish'
        ]);
        
        foreach ($posts as $post) {
            $productos[] = [
                'id' => $post->ID,
                'nombre' => $post->post_title,
                'precio' => get_post_meta($post->ID, '_price', true) ?: '0',
                'stock' => get_post_meta($post->ID, '_stock', true) ?: '0'
            ];
        }
    }
    
    wp_send_json_success($productos);
}
add_action('wp_ajax_artyom_cargar_productos', 'artyom_ajax_cargar_productos');

/**
 * AJAX: Buscar productos
 */
function artyom_ajax_buscar_productos() {
    if (!wp_verify_nonce($_POST['nonce'], 'artyom_ajax_nonce')) {
        wp_send_json_error('Nonce inválido');
        return;
    }
    
    $busqueda = sanitize_text_field($_POST['busqueda']);
    
    $productos = [];
    $posts = get_posts([
        'post_type' => 'product',
        'numberposts' => 10,
        'post_status' => 'publish',
        's' => $busqueda
    ]);
    
    foreach ($posts as $post) {
        $productos[] = [
            'id' => $post->ID,
            'nombre' => $post->post_title,
            'precio' => get_post_meta($post->ID, '_price', true) ?: '0'
        ];
    }
    
    wp_send_json_success($productos);
}
add_action('wp_ajax_artyom_buscar_productos', 'artyom_ajax_buscar_productos');

/**
 * AJAX: Enviar mensaje de contacto
 */
function artyom_ajax_enviar_contacto() {
    if (!wp_verify_nonce($_POST['nonce'], 'artyom_ajax_nonce')) {
        wp_send_json_error('Nonce inválido');
        return;
    }
    
    $nombre = sanitize_text_field($_POST['nombre']);
    $email = sanitize_email($_POST['email']);
    $mensaje = sanitize_textarea_field($_POST['mensaje']);
    
    // Validar datos
    if (empty($nombre) || empty($email) || empty($mensaje)) {
        wp_send_json_error('Todos los campos son requeridos');
        return;
    }
    
    if (!is_email($email)) {
        wp_send_json_error('Email inválido');
        return;
    }
    
    // Aquí podrías guardar en BD o enviar email
    // Por ahora solo retornamos éxito
    wp_send_json_success('Mensaje enviado correctamente');
}
add_action('wp_ajax_artyom_enviar_contacto', 'artyom_ajax_enviar_contacto');

/**
 * Enqueue scripts y localize para AJAX
 */
function artyom_enqueue_ajax_scripts() {
    // Script principal para AJAX
    wp_enqueue_script('artyom-ajax', get_stylesheet_directory_uri() . '/js/artyom-ajax.js', ['jquery'], '1.0.0', true);
    
    wp_localize_script('artyom-ajax', 'artyom_ajax', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('artyom_ajax_nonce')
    ]);
    
    // Script para formulario de leads
    wp_enqueue_script('artyom-leads', get_stylesheet_directory_uri() . '/js/artyom-leads.js', ['jquery'], '1.0.0', true);
    
    wp_localize_script('artyom-leads', 'leadData', [
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('artyom_lead_nonce')
    ]);
}
add_action('wp_enqueue_scripts', 'artyom_enqueue_ajax_scripts');

// ============================================
// DÍA 12 - BLOQUE 4: Handlers de Leads
// ============================================

/**
 * AJAX: Guardar lead (Custom Post Type)
 */
function artyom_guardar_lead_ajax() {
    // Verificar nonce usando check_ajax_referer
    check_ajax_referer('artyom_lead_nonce', 'seguridad');
    
    // Sanitizar datos
    $nombre = sanitize_text_field($_POST['nombre'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $telefono = sanitize_text_field($_POST['telefono'] ?? '');
    
    // Validar datos
    if (empty($nombre)) {
        wp_send_json_error('El nombre es requerido');
        return;
    }
    
    if (empty($email) || !is_email($email)) {
        wp_send_json_error('El email no es válido');
        return;
    }
    
    // Verificar si ya existe un lead con este email
    $lead_existente = get_posts([
        'post_type' => 'lead',
        'meta_query' => [
            ['key' => '_lead_email', 'value' => $email]
        ]
    ]);
    
    if (!empty($lead_existente)) {
        wp_send_json_error('Ya existe un lead registrado con este email');
        return;
    }
    
    // Crear el lead como Custom Post Type
    $lead_id = wp_insert_post([
        'post_title' => 'Lead: ' . $nombre . ' - ' . current_time('d/m/Y H:i'),
        'post_name' => 'lead-' . sanitize_title($nombre) . '-' . time(),
        'post_type' => 'lead',
        'post_status' => 'publish',
        'post_author' => 1,
        'meta_input' => [
            '_lead_nombre' => $nombre,
            '_lead_email' => $email,
            '_lead_telefono' => $telefono,
            '_lead_fecha' => current_time('d/m/Y H:i'),
            '_lead_origen' => 'formulario-web'
        ]
    ]);
    
    if (is_wp_error($lead_id)) {
        wp_send_json_error('Error al guardar el lead');
        return;
    }
    
    wp_send_json_success([
        'mensaje' => '¡Gracias ' . $nombre . '! Te contactaremos pronto.',
        'lead_id' => $lead_id
    ]);
}
add_action('wp_ajax_nopriv_artyom_guardar_lead', 'artyom_guardar_lead_ajax');
add_action('wp_ajax_artyom_guardar_lead', 'artyom_guardar_lead_ajax');

/**
 * Registrar Custom Post Type 'lead'
 */
function artyom_register_lead_cpt() {
    register_post_type('lead', [
        'label' => 'Leads',
        'description' => 'Leads captados del formulario web',
        'labels' => [
            'name' => 'Leads',
            'singular_name' => 'Lead',
            'add_new_item' => 'Agregar Lead',
            'edit_item' => 'Editar Lead',
            'view_item' => 'Ver Lead'
        ],
        'public' => false,
        'show_ui' => true,
        'capability_type' => 'post',
        'supports' => ['title', 'custom-fields']
    ]);
}
add_action('init', 'artyom_register_lead_cpt');