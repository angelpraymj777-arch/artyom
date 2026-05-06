<?php
// Script para crear la página Nosotros
// Accede a este archivo una vez desde el navegador y luego bórralo

require_once('../public/wp-load.php');

$pagina_nosotros = get_page_by_title('Nosotros');

if (!$pagina_nosotros) {
    $contenido = '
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
</div>';
    
    $pagina_id = wp_insert_post([
        'post_title' => 'Nosotros',
        'post_name' => 'nosotros',
        'post_content' => $contenido,
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_author' => 1,
    ]);
    
    if ($pagina_id) {
        echo '<h1>¡Página "Nosotros" creada exitosamente!</h1>';
        echo '<p><a href="' . get_permalink($pagina_id) . '">Ver la página</a></p>';
    } else {
        echo '<h1>Error al crear la página</h1>';
    }
} else {
    echo '<h1>La página "Nosotros" ya existe</h1>';
    echo '<p><a href="' . get_permalink($pagina_nosotros->ID) . '">Ver la página</a></p>';
}
?>
<p><small>Este archivo se puede eliminar después de usar.</small></p>