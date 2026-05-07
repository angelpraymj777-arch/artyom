<?php
/**
 * Día 12 - Bloque 2: jQuery Basics
 * Tienda de Ropa "Artyom"
 * 
 * jQuery es una biblioteca JavaScript que simplifica la manipulación del DOM
 */
require_once __DIR__ . '/wp-load.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Día 12 - jQuery Basics</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; margin-bottom: 20px; }
        h1 { color: #333; text-align: center; }
        h2 { color: #e94560; border-bottom: 2px solid #e94560; padding-bottom: 10px; }
        h3 { color: #667eea; }
        .demo-box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 15px 0; border: 2px dashed #667eea; }
        .code-block { background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 8px; font-family: 'Courier New', monospace; overflow-x: auto; }
        .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn:hover { background: #764ba2; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .caja-color { width: 100px; height: 100px; background: #667eea; border-radius: 10px; margin: 10px; display: inline-block; }
        .product-item { padding: 15px; border-bottom: 1px solid #eee; cursor: pointer; transition: background 0.3s; }
        .product-item:hover { background: #f0f0f0; }
        .product-item.selected { background: #e8f5e9; border-left: 4px solid #28a745; }
        .output { background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #28a745; font-family: 'Courier New', monospace; }
        .input-demo { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 5px; margin: 5px; }
        #mi-elemento { padding: 20px; background: #667eea; color: white; text-align: center; border-radius: 10px; margin: 10px 0; }
        .animacion-box { width: 100px; height: 100px; background: #e94560; border-radius: 10px; margin: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Día 12 - Bloque 2: jQuery Basics</h1>
        <p style="text-align:center;">jQuery simplifies HTML DOM manipulation with easy syntax</p>
    </div>

    <!-- Selectores -->
    <div class="container">
        <h2>1. Selectores (Selectors)</h2>
        <p>jQuery usa selectores similares a CSS para encontrar elementos:</p>
        
        <div class="demo-box">
            <h3>Selector por ID</h3>
            <div class="code-block">// Seleccionar elemento con id="mi-id"
$('#mi-id')</div>
            <button class="btn" onclick="demoSelectorId()">Probar $('#mi-id')</button>
        </div>

        <div class="demo-box">
            <h3>Selector por clase</h3>
            <div class="code-block">// Seleccionar elementos con clase="mi-clase"
$('.mi-clase')</div>
            <div class="product-item" data-id="1">Producto 1 - Camisa ($59.99)</div>
            <div class="product-item" data-id="2">Producto 2 - Vestido ($129.99)</div>
            <div class="product-item" data-id="3">Producto 3 - Bolso ($89.50)</div>
            <button class="btn" onclick="demoSelectorClase()">Probar $('.product-item')</button>
            <button class="btn btn-success" onclick="demoSelectorClaseClick()">+ Click para seleccionar</button>
        </div>

        <div class="demo-box">
            <h3>Selector por etiqueta</h3>
            <div class="code-block">// Seleccionar todos los divs
$('div')</div>
            <button class="btn" onclick="demoSelectorTag()">Contar divs</button>
        </div>
    </div>

    <!-- Eventos -->
    <div class="container">
        <h2>2. Eventos (Events)</h2>
        <p>jQuery hace muy fácil attachar eventos a elementos:</p>

        <div class="demo-box">
            <h3>Click Event</h3>
            <div class="code-block">$('#mi-boton').on('click', function() {
    alert('¡Clickeaste!');
});</div>
            <button class="btn" id="btn-click-demo">Clickeame</button>
            <span id="click-counter">Clicks: 0</span>
        </div>

        <div class="demo-box">
            <h3>Hover Event</h3>
            <div class="code-block">$('.mi-elemento').hover(
    function() { $(this).css('background', 'red'); },
    function() { $(this).css('background', 'blue'); }
);</div>
            <div id="hover-demo" style="padding: 20px; background: #667eea; color: white; text-align: center; border-radius: 10px;">
                Pasa el mouse sobre mí
            </div>
        </div>

        <div class="demo-box">
            <h3>Submit Event (formularios)</h3>
            <div class="code-block">$('#mi-form').on('submit', function(e) {
    e.preventDefault(); // Prevenir envío normal
    // Procesar formulario
});</div>
            <form id="form-demo">
                <input type="text" class="input-demo" placeholder="Tu nombre" id="nombre-input">
                <button type="submit" class="btn">Enviar</button>
            </form>
            <div id="form-output"></div>
        </div>
    </div>

    <!-- Manipulación DOM -->
    <div class="container">
        <h2>3. Manipulación DOM</h2>

        <div class="demo-box">
            <h3>Modificar contenido</h3>
            <div class="code-block">// text() → texto plano
// html() → HTML
$('#mi-elemento').text('Nuevo texto');
$('#mi-elemento').html('<strong>HTML</strong>');</div>
            <div id="mi-elemento">Este texto cambiará</div>
            <button class="btn" onclick="demoText()">text()</button>
            <button class="btn" onclick="demoHtml()">html()</button>
        </div>

        <div class="demo-box">
            <h3>Modificar CSS</h3>
            <div class="code-block">$('#mi-elemento').css('color', 'red');
$('#mi-elemento').css({
    'background': '#667eea',
    'padding': '20px'
});</div>
            <div id="css-demo" style="padding: 20px; background: #ddd; border-radius: 10px;">
                Este elemento cambiará de color
            </div>
            <button class="btn" onclick="demoCss()">Cambiar CSS</button>
        </div>

        <div class="demo-box">
            <h3>Agregar/Remover clases</h3>
            <div class="code-block">$('#mi-elemento').addClass('mi-clase');
$('#mi-elemento').removeClass('mi-clase');
$('#mi-elemento').toggleClass('mi-clase');</div>
            <div id="class-demo" style="padding: 20px; border: 2px solid #ddd; border-radius: 10px;">
                Este elemento tiene/clase CSS
            </div>
            <style>
                .clase-activa { background: #28a745 !important; color: white !important; border-color: #28a745 !important; }
            </style>
            <button class="btn" onclick="demoAddClass()">addClass()</button>
            <button class="btn btn-danger" onclick="demoRemoveClass()">removeClass()</button>
            <button class="btn btn-success" onclick="demoToggleClass()">toggleClass()</button>
        </div>
    </div>

    <!-- Animaciones -->
    <div class="container">
        <h2>4. Animaciones</h2>

        <div class="demo-box">
            <h3>Fade In/Out</h3>
            <div class="code-block">$('#mi-elemento').fadeOut();
$('#mi-elemento').fadeIn(300);</div>
            <div id="fade-demo" class="animacion-box"></div>
            <button class="btn" onclick="demoFadeOut()">fadeOut()</button>
            <button class="btn btn-success" onclick="demoFadeIn()">fadeIn()</button>
        </div>

        <div class="demo-box">
            <h3>Slide Up/Down</h3>
            <div class="code-block">$('#mi-elemento').slideUp();
$('#mi-elemento').slideDown();</div>
            <div id="slide-demo" class="animacion-box"></div>
            <button class="btn" onclick="demoSlideUp()">slideUp()</button>
            <button class="btn btn-success" onclick="demoSlideDown()">slideDown()</button>
        </div>

        <div class="demo-box">
            <h3>Animate</h3>
            <div class="code-block">$('#mi-elemento').animate({
    width: '200px',
    opacity: 0.5,
    marginLeft: '50px'
}, 400);</div>
            <div id="animate-demo" class="animacion-box"></div>
            <button class="btn" onclick="demoAnimate()">animate()</button>
        </div>
    </div>

    <!-- AJAX con jQuery -->
    <div class="container">
        <h2>5. AJAX con jQuery</h2>
        <p>¡La función más importante! jQuery hace AJAX muy fácil:</p>

        <div class="demo-box">
            <h3>$.ajax() básico</h3>
            <div class="code-block">$.ajax({
    url: 'admin-ajax.php',
    type: 'POST',
    data: {
        action: 'mi_accion_ajax',
        nonce: 'mi-nonce'
    },
    success: function(response) {
        console.log(response);
    },
    error: function(xhr, status, error) {
        console.error(error);
    }
});</div>
            <button class="btn btn-success" onclick="demoAjax()">Probar AJAX con jQuery</button>
            <div id="ajax-output"></div>
        </div>
    </div>

    <?php wp_footer(); ?>
    
    <script>
    // ============================================
    // jQuery - Selectores
    // ============================================
    function demoSelectorId() {
        const output = jQuery('#mi-elemento').attr('id');
        alert('El elemento tiene ID: ' + output);
    }

    let selectedCount = 0;
    function demoSelectorClase() {
        const count = jQuery('.product-item').length;
        alert('Hay ' + count + ' elementos con clase .product-item');
    }

    function demoSelectorClaseClick() {
        jQuery('.product-item').on('click', function() {
            jQuery(this).toggleClass('selected');
        });
        alert('Ahora haz clic en los productos');
    }

    function demoSelectorTag() {
        const count = jQuery('div').length;
        alert('Hay ' + count + ' elementos div');
    }

    // ============================================
    // jQuery - Eventos
    // ============================================
    let clickCount = 0;
    jQuery('#btn-click-demo').on('click', function() {
        clickCount++;
        jQuery('#click-counter').text('Clicks: ' + clickCount);
    });

    jQuery('#hover-demo').hover(
        function() { jQuery(this).css('background', '#e94560'); },
        function() { jQuery(this).css('background', '#667eea'); }
    );

    jQuery('#form-demo').on('submit', function(e) {
        e.preventDefault();
        const nombre = jQuery('#nombre-input').val();
        jQuery('#form-output').html('<div class="output">¡Hola <strong>' + nombre + '</strong>! Formulario recibido.</div>');
    });

    // ============================================
    // jQuery - Manipulación DOM
    // ============================================
    function demoText() {
        jQuery('#mi-elemento').text('¡Texto cambiado con jQuery!');
    }

    function demoHtml() {
        jQuery('#mi-elemento').html('<strong>¡HTML</strong> modificado!');
    }

    function demoCss() {
        jQuery('#css-demo').css({
            'background': '#e94560',
            'color': 'white',
            'padding': '30px'
        });
    }

    function demoAddClass() {
        jQuery('#class-demo').addClass('clase-activa');
    }

    function demoRemoveClass() {
        jQuery('#class-demo').removeClass('clase-activa');
    }

    function demoToggleClass() {
        jQuery('#class-demo').toggleClass('clase-activa');
    }

    // ============================================
    // jQuery - Animaciones
    // ============================================
    function demoFadeOut() {
        jQuery('#fade-demo').fadeOut();
    }

    function demoFadeIn() {
        jQuery('#fade-demo').fadeIn();
    }

    function demoSlideUp() {
        jQuery('#slide-demo').slideUp();
    }

    function demoSlideDown() {
        jQuery('#slide-demo').slideDown();
    }

    function demoAnimate() {
        jQuery('#animate-demo').animate({
            width: '200px',
            opacity: 0.5,
            marginLeft: '50px'
        }, 400);
    }

    // ============================================
    // jQuery - AJAX
    // ============================================
    function demoAjax() {
        const output = jQuery('#ajax-output');
        output.html('<p> Cargando...</p>');

        jQuery.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'artyom_cargar_productos',
                nonce: '<?php echo wp_create_nonce('artyom_ajax_nonce'); ?>'
            },
            success: function(response) {
                if (response.success) {
                    let html = '<div class="output"><strong>¡AJAX exitoso!</strong><br>Productos cargados: ' + response.data.length + '</div>';
                    jQuery.each(response.data, function(index, producto) {
                        html += '<div class="product-item">' + producto.nombre + ' - $' + producto.precio + '</div>';
                    });
                    output.html(html);
                } else {
                    output.html('<div style="color:red;">Error: ' + response.data + '</div>');
                }
            },
            error: function(xhr, status, error) {
                output.html('<div style="color:red;">Error AJAX: ' + error + '</div>');
            }
        });
    }

    // Mensaje en consola
    console.log('%c📚 jQuery cargado: v' + jQuery.fn.jquery, 'color: #e94560; font-weight: bold;');
    </script>
</body>
</html>