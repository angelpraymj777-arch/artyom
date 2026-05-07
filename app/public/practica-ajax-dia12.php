<?php
/**
 * Día 12 - JavaScript + jQuery + AJAX en WordPress
 * Tienda de Ropa "Artyom"
 * 
 * Este archivo demuestra:
 * 1. JavaScript Vanilla basics
 * 2. jQuery basics
 * 3. AJAX en WordPress (admin-ajax.php)
 */
require_once __DIR__ . '/wp-load.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Día 12 - JavaScript + jQuery + AJAX</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; margin-bottom: 20px; }
        h1 { color: #333; }
        h2 { color: #667eea; border-bottom: 2px solid #667eea; padding-bottom: 10px; }
        .code-block { background: #2d2d2d; color: #f8f8f2; padding: 20px; border-radius: 8px; overflow-x: auto; margin: 15px 0; font-family: 'Courier New', monospace; white-space: pre; }
        .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn:hover { background: #764ba2; }
        .btn-ajax { background: #28a745; }
        .resultado { background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #28a745; }
        .error { background: #ffebee; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #dc3545; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin: 5px; }
        .product-card { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 8px; display: flex; align-items: center; gap: 15px; }
        .product-card img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        #loading { display: none; text-align: center; padding: 20px; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #667eea; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="container">
        <h1>📚 Día 12 - JavaScript + jQuery + AJAX en WordPress</h1>
        <p>Esta práctica cubre los fundamentos de JavaScript, jQuery y AJAX en el contexto de WordPress.</p>
    </div>

    <!-- JavaScript Vanilla -->
    <div class="container">
        <h2>1. JavaScript Vanilla</h2>
        
        <h3>Variables y Tipos</h3>
        <div class="code-block">// Variables
let nombre = 'Artyom';
const PI = 3.14159;
var edad = 25; // No usar var (legacy)

// Tipos de datos
typeof nombre; // "string"
typeof PI;    // "number"
typeof true;  // "boolean"

// Arrays
const productos = ['Camisa', 'Vestido', 'Bolso'];

// Objetos
const producto = {
    nombre: 'Camisa Formal',
    precio: 59.99,
    stock: 50
};</div>
        
        <h3>Funciones</h3>
        <div class="code-block">// Función tradicional
function saludar(nombre) {
    return 'Hola ' + nombre + '!';
}

// Arrow function
const calcularDescuento = (precio, descuento) => {
    return precio - (precio * descuento / 100);
};

// Función autoinvocada (IIFE)
(function() {
    console.log('Página cargada');
})();</div>
        
        <h3>DOM Manipulation</h3>
        <div class="code-block">// Seleccionar elementos
document.getElementById('mi-id');
document.querySelector('.mi-clase');
document.querySelectorAll('div.producto');

// Modificar contenido
elemento.textContent = 'Nuevo texto';
elemento.innerHTML = '<strong>HTML</strong>';

// Eventos
elemento.addEventListener('click', function(e) {
    console.log('Clicked!', e.target);
});</div>

        <button class="btn" onclick="ejecutarJSVanilla()">Probar JavaScript Vanilla</button>
        <div id="resultado-js" class="resultado" style="display:none;"></div>
    </div>

    <!-- jQuery -->
    <div class="container">
        <h2>2. jQuery Basics</h2>
        
        <h3>Selector jQuery</h3>
        <div class="code-block">// Seleccionar con jQuery
$('#mi-id');
$('.mi-clase');
$('div.producto');

// Encadenar métodos
$('#producto')
    .addClass('destacado')
    .css('color', 'red')
    .fadeIn();</div>
        
        <h3>Eventos con jQuery</h3>
        <div class="code-block">// Click handler
$('.btn-comprar').on('click', function() {
    const id = $(this).data('product-id');
    console.log('Producto ID:', id);
});

// Submit form
$('#mi-formulario').on('submit', function(e) {
    e.preventDefault();
    // Procesar formulario
});</div>
        
        <h3>Animaciones</h3>
        <div class="code-block">// Fade in/out
$('#elemento').fadeOut();
$('#elemento').fadeIn(300);

// Slide
$('#elemento').slideUp();
$('#elemento').slideDown();

// Animate
$('#elemento').animate({
    opacity: 0.5,
    marginLeft: '100px'
}, 400);</div>

        <button class="btn" onclick="ejecutarJQuery()">Probar jQuery</button>
        <div id="resultado-jquery" class="resultado" style="display:none;"></div>
    </div>

    <!-- AJAX en WordPress -->
    <div class="container">
        <h2>3. AJAX en WordPress</h2>
        
        <h3>Concepto</h3>
        <p>AJAX permite enviar y recibir datos del servidor SIN recargar la página. WordPress usa <code>admin-ajax.php</code> para procesar peticiones AJAX.</p>
        
        <h3>Flujo AJAX</h3>
        <div class="code-block">┌─────────────┐         ┌─────────────┐         ┌─────────────┐
│  Navegador  │ ─ AJAX → │ admin-ajax  │ ─ PHP → │   Base de   │
│  (JavaScript)│ ← JSON ─ │   .php       │ ← PDO ─ │   Datos      │
└─────────────┘         └─────────────┘         └─────────────┘</div>
        
        <h3>Ejemplo: Obtener productos</h3>
        <button class="btn btn-ajax" onclick="cargarProductosAJAX()">Cargar Productos vía AJAX</button>
        <div id="loading"><div class="spinner"></div></div>
        <div id="resultado-ajax"></div>
        
        <h3>Búsqueda en tiempo real</h3>
        <input type="text" id="busqueda-producto" placeholder="Buscar producto..." style="width: 300px;">
        <div id="resultado-busqueda"></div>
    </div>

    <!-- Formulario AJAX -->
    <div class="container">
        <h2>4. Formulario con AJAX</h2>
        
        <form id="formulario-contacto">
            <div>
                <label>Nombre:</label><br>
                <input type="text" name="nombre" id="nombre" required style="width: 100%;">
            </div>
            <div>
                <label>Email:</label><br>
                <input type="email" name="email" id="email" required style="width: 100%;">
            </div>
            <div>
                <label>Mensaje:</label><br>
                <textarea name="mensaje" id="mensaje" rows="4" style="width: 100%;"></textarea>
            </div>
            <button type="submit" class="btn btn-ajax">Enviar Mensaje</button>
        </form>
        <div id="resultado-formulario"></div>
    </div>

    <?php wp_footer(); ?>
    
    <script>
    // ============================================
    // 1. JavaScript Vanilla
    // ============================================
    function ejecutarJSVanilla() {
        // Variables
        let nombreTienda = 'Artyom';
        const anioActual = new Date().getFullYear();
        
        // Array de productos
        const productos = [
            { nombre: 'Camisa Formal', precio: 59.99, stock: 50 },
            { nombre: 'Vestido Elegante', precio: 129.99, stock: 15 },
            { nombre: 'Bolso Premium', precio: 89.50, stock: 5 }
        ];
        
        // Función flecha para calcular precio con descuento
        const calcularDescuento = (precio, descuento) => precio - (precio * descuento / 100);
        
        // DOM manipulation
        const resultado = document.getElementById('resultado-js');
        let html = '<h4>✅ JavaScript Vanilla funciona!</h4>';
        html += '<p>Tienda: <strong>' + nombreTienda + '</strong></p>';
        html += '<p>Año: <strong>' + anioActual + '</strong></p>';
        html += '<h5>Productos:</h5><ul>';
        
        productos.forEach(p => {
            const precioDesc = calcularDescuento(p.precio, 20).toFixed(2);
            html += '<li>' + p.nombre + ' - $' + p.precio + ' (Con 20% descuento: $' + precioDesc + ')</li>';
        });
        
        html += '</ul>';
        resultado.innerHTML = html;
        resultado.style.display = 'block';
    }

    // ============================================
    // 2. jQuery
    // ============================================
    function ejecutarJQuery() {
        const resultado = jQuery('#resultado-jquery');
        
        let html = '<h4>✅ jQuery funciona!</h4>';
        html += '<p>jQuery version: <strong>' + jQuery.fn.jquery + '</strong></p>';
        html += '<p>Contador de clicks: <strong id="click-count">0</strong></p>';
        html += '<button class="btn" id="btn-test-jquery">Haz clic aquí</button>';
        
        resultado.html(html);
        resultado.show();
        
        // Event handler con jQuery
        jQuery('#btn-test-jquery').on('click', function() {
            const count = parseInt(jQuery('#click-count').text()) + 1;
            jQuery('#click-count').text(count);
            jQuery(this).text('¡Click ' + count + '!');
        });
    }

    // ============================================
    // 3. AJAX en WordPress
    // ============================================
    
    // Variable global para AJAX URL
    var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
    
    function cargarProductosAJAX() {
        const container = jQuery('#resultado-ajax');
        const loading = jQuery('#loading');
        
        container.html('');
        loading.show();
        
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_cargar_productos',
                nonce: '<?php echo wp_create_nonce('artyom_ajax_nonce'); ?>'
            },
            success: function(response) {
                loading.hide();
                if (response.success) {
                    let html = '<h4>✅ Productos cargados via AJAX:</h4>';
                    jQuery.each(response.data, function(index, producto) {
                        html += '<div class="product-card">';
                        html += '<div><strong>' + producto.nombre + '</strong><br>';
                        html += 'Precio: $' + producto.precio + '<br>';
                        html += 'Stock: ' + producto.stock + '</div>';
                        html += '</div>';
                    });
                    container.html(html);
                } else {
                    container.html('<div class="error">Error: ' + response.data + '</div>');
                }
            },
            error: function(xhr, status, error) {
                loading.hide();
                container.html('<div class="error">Error AJAX: ' + error + '</div>');
            }
        });
    }
    
    // Búsqueda en tiempo real (debounce)
    let timeoutBusqueda = null;
    jQuery('#busqueda-producto').on('input', function() {
        const texto = jQuery(this).val();
        const container = jQuery('#resultado-busqueda');
        
        clearTimeout(timeoutBusqueda);
        
        if (texto.length < 3) {
            container.html('');
            return;
        }
        
        container.html('<p>Buscando...</p>');
        
        timeoutBusqueda = setTimeout(function() {
            jQuery.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'artyom_buscar_productos',
                    nonce: '<?php echo wp_create_nonce('artyom_ajax_nonce'); ?>',
                    busqueda: texto
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<h5>Resultados (' + response.data.length + '):</h5>';
                        if (response.data.length === 0) {
                            html += '<p>No se encontraron productos</p>';
                        } else {
                            jQuery.each(response.data, function(index, p) {
                                html += '<div class="product-card">' + p.nombre + ' - $' + p.precio + '</div>';
                            });
                        }
                        container.html(html);
                    }
                }
            });
        }, 500);
    });

    // ============================================
    // 4. Formulario con AJAX
    // ============================================
    jQuery('#formulario-contacto').on('submit', function(e) {
        e.preventDefault();
        
        const nombre = jQuery('#nombre').val();
        const email = jQuery('#email').val();
        const mensaje = jQuery('#mensaje').val();
        const resultado = jQuery('#resultado-formulario');
        
        resultado.html('<p>Enviando mensaje...</p>');
        
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_enviar_contacto',
                nonce: '<?php echo wp_create_nonce('artyom_ajax_nonce'); ?>',
                nombre: nombre,
                email: email,
                mensaje: mensaje
            },
            success: function(response) {
                if (response.success) {
                    resultado.html('<div class="resultado"><h4>✅ ' + response.data + '</h4></div>');
                    jQuery('#formulario-contacto')[0].reset();
                } else {
                    resultado.html('<div class="error">Error: ' + response.data + '</div>');
                }
            },
            error: function() {
                resultado.html('<div class="error">Error de conexión</div>');
            }
        });
    });
    </script>
</body>
</html>