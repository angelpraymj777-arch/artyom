<?php
/**
 * Día 12 - Bloque 3: admin-ajax.php + Nonces
 * Tienda de Ropa "Artyom"
 * 
 * Este bloque explica cómo WordPress maneja peticiones AJAX
 * y por qué los nonces son obligatorios por seguridad.
 */
require_once __DIR__ . '/wp-load.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Día 12 - admin-ajax.php + Nonces</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 0 auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 15px; margin-bottom: 20px; }
        h1 { color: #333; text-align: center; }
        h2 { color: #e94560; border-bottom: 2px solid #e94560; padding-bottom: 10px; }
        h3 { color: #667eea; }
        .warning-box { background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .info-box { background: #e7f3ff; border-left: 4px solid #007bff; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .code-block { background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 8px; font-family: 'Courier New', monospace; overflow-x: auto; margin: 15px 0; }
        .code-comment { color: #6a9955; }
        .code-string { color: #ce9178; }
        .code-function { color: #dcdcaa; }
        .btn { background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        .btn:hover { background: #764ba2; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .output { background: #e8f5e9; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #28a745; font-family: 'Courier New', monospace; white-space: pre-wrap; }
        .error-output { background: #ffebee; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #dc3545; }
        .diagram { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; font-family: monospace; margin: 15px 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .verde { color: #28a745; font-weight: bold; }
        .rojo { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Día 12 - admin-ajax.php + Nonces</h1>
        <p style="text-align:center;">Cómo WordPress maneja peticiones AJAX de forma segura</p>
    </div>

    <!-- Concepto de admin-ajax.php -->
    <div class="container">
        <h2>1. ¿Qué es admin-ajax.php?</h2>
        <p>WordPress usa un único archivo para procesar TODAS las peticiones AJAX:</p>
        
        <div class="code-block">https://artyom.local/wp-admin/admin-ajax.php</div>

        <div class="diagram">
            ┌──────────────┐         ┌─────────────────┐         ┌─────────────┐<br>
            │  Navegador   │ ─AJAX→ │ admin-ajax.php  │ ─PHP→  │  WordPress   │<br>
            │  (JavaScript)│ ←JSON─ │ (punto único)   │ ←WP── │  Core/Plugins│<br>
            └──────────────┘         └─────────────────┘         └─────────────┘
        </div>

        <h3>¿Por qué un solo archivo?</h3>
        <ul>
            <li><strong>Centraliza</strong> la seguridad (nonces, autenticación)</li>
            <li><strong>Simplifica</strong> el código JavaScript</li>
            <li><strong>Estandariza</strong> cómo se procesan las peticiones</li>
        </ul>
    </div>

    <!-- Nonces -->
    <div class="container">
        <h2>2. ¿Qué es un Nonce?</h2>
        
        <div class="warning-box">
            <strong>⚠️ Seguridad CSRF:</strong> Sin nonces, un atacante podría hacer que un usuario autenticado ejecute acciones sin su consentimiento ( Cross-Site Request Forgery ).
        </div>

        <p><strong>Nonce = Number used once</strong> (Número usado una vez)</p>
        <p>Es un token de seguridad que:</p>
        <ul>
            <li>Se genera en el servidor (PHP)</li>
            <li>Se envía al navegador (JavaScript)</li>
            <li>Se verifica cuando llega la petición AJAX</li>
            <li>Expira después de usarse (o después de un tiempo)</li>
        </ul>

        <h3>Generar un nonce en PHP:</h3>
        <div class="code-block"><span class="code-comment">// wp_create_nonce genera un token único</span>
<span class="code-function">wp_create_nonce</span>(<span class="code-string">'mi_accion'</span>);

<span class="code-comment">// Ejemplo práctico:</span>
$nonce = <span class="code-function">wp_create_nonce</span>(<span class="code-string">'artyom_cargar_productos'</span>);
<span class="code-comment">// Resultado: algo como "a1b2c3d4e5f6g7h8i9"</span></div>

        <h3>Verificar un nonce en PHP:</h3>
        <div class="code-block"><span class="code-comment">// wp_verify_nonce verifica el token</span>
<span class="code-function">wp_verify_nonce</span>($_POST[<span class="code-string">'nonce'</span>], <span class="code-string">'mi_accion'</span>);

<span class="code-comment">// Retorna true si es válido, false si no</span>
<span class="code-function">if</span> (!<span class="code-function">wp_verify_nonce</span>($_POST[<span class="code-string">'nonce'</span>], <span class="code-string">'mi_accion'</span>)) {
    <span class="code-comment">// Token inválido → rechazar petición</span>
    <span class="code-function">wp_send_json_error</span>(<span class="code-string">'Nonce inválido'</span>);
}</div>
    </div>

    <!-- wp_ajax_ vs wp_ajax_nopriv_ -->
    <div class="container">
        <h2>3. wp_ajax_ vs wp_ajax_nopriv_</h2>
        <p>WordPress diferencia entre usuarios logueados y visitantes:</p>

        <table>
            <tr>
                <th>Hook</th>
                <th>¿Quién puede usar?</th>
                <th>Ejemplo</th>
            </tr>
            <tr>
                <td><code>wp_ajax_mi_accion</code></td>
                <td><span class="verde">Solo usuarios logueados</span></td>
                <td>Panel de administración, favoritos, carrito</td>
            </tr>
            <tr>
                <td><code>wp_ajax_nopriv_mi_accion</code></td>
                <td><span class="verde">Cualquier visitante</span></td>
                <td>Formulario de contacto, newsletter, comentarios</td>
            </tr>
        </table>

        <div class="info-box">
            <strong>💡 Consejo:</strong> Si necesitas que UNA acción funcione para ambos (logueados y visitantes), debes registrar AMBOS hooks:
            <div class="code-block"><span class="code-function">add_action</span>(<span class="code-string">'wp_ajax_mi_accion'</span>, <span class="code-string">'mi_accion_callback'</span>);
<span class="code-function">add_action</span>(<span class="code-string">'wp_ajax_nopriv_mi_accion'</span>, <span class="code-string">'mi_accion_callback'</span>);</div>
        </div>

        <h3>Ejemplo completo:</h3>
        <div class="code-block"><span class="code-comment">// 1. Registrar los AJAX hooks (en functions.php)</span>
<span class="code-function">add_action</span>(<span class="code-string">'wp_ajax_artyom_suscribir'</span>, <span class="code-string">'artyom_suscribir_callback'</span>);
<span class="code-function">add_action</span>(<span class="code-string">'wp_ajax_nopriv_artyom_suscribir'</span>, <span class="code-string">'artyom_suscribir_callback'</span>);

<span class="code-comment">// 2. El callback (verifica nonce y procesa)</span>
<span class="code-function">function artyom_suscribir_callback</span>() {
    <span class="code-comment">// Verificar nonce</span>
    <span class="code-function">if</span> (!<span class="code-function">wp_verify_nonce</span>($_POST[<span class="code-string">'nonce'</span>], <span class="code-string">'artyom_ajax'</span>)) {
        <span class="code-function">wp_send_json_error</span>(<span class="code-string">'No autorizado'</span>);
    }
    <span class="code-comment">// Procesar suscripción...</span>
    <span class="code-function">wp_send_json_success</span>(<span class="code-string">'¡Suscrito correctamente!'</span>);
}</div>
    </div>

    <!-- wp_enqueue_script -->
    <div class="container">
        <h2>4. wp_enqueue_script</h2>
        <p>La forma correcta de cargar JavaScript en WordPress:</p>

        <div class="code-block"><span class="code-comment">// En functions.php</span>
<span class="code-function">wp_enqueue_script</span>(
    <span class="code-string">'artyom-main-js'</span>,           <span class="code-comment">// handle (identificador único)</span>
    <span class="code-function">get_template_directory_uri</span>() . <span class="code-string">'/js/main.js'</span>,  <span class="code-comment">// src</span>
    [<span class="code-string">'jquery'</span>],                 <span class="code-comment">// dependencias (jQuery)</span>
    <span class="code-string">'1.0.0'</span>,                    <span class="code-comment">// versión</span>
    <span class="code-function">true</span>                         <span class="code-comment">// cargar en footer</span>
);</div>

        <h3>wp_localize_script (pasar datos de PHP a JS):</h3>
        <div class="code-block"><span class="code-comment">// Pasar variables PHP a JavaScript</span>
<span class="code-function">wp_localize_script</span>(
    <span class="code-string">'artyom-main-js'</span>,
    <span class="code-string">'artyomData'</span>,                <span class="code-comment">// namespace global en JS</span>
    [
        <span class="code-string">'ajaxurl'</span> => <span class="code-function">admin_url</span>(<span class="code-string">'admin-ajax.php'</span>),
        <span class="code-string">'nonce'</span> => <span class="code-function">wp_create_nonce</span>(<span class="code-string">'artyom_ajax'</span>),
        <span class="code-string">'homeUrl'</span> => <span class="code-function">home_url</span>(<span class="code-string">'/'</span>)
    ]
);</div>

        <div class="info-box">
            <strong>En JavaScript:</strong>
            <div class="code-block"><span class="code-comment">// Acceder a los datos en JS</span>
<span class="code-function">$.ajax</span>({
    url: artyomData.ajaxurl,
    data: {
        action: <span class="code-string">'artyom_mi_accion'</span>,
        nonce: artyomData.nonce
    }
});</div>
        </div>
    </div>

    <!-- Demostración interactiva -->
    <div class="container">
        <h2>5. Demostración Interactiva</h2>
        <p>Prueba los diferentes escenarios AJAX:</p>

        <h3>Nonce válido (debería funcionar):</h3>
        <button class="btn btn-success" onclick="probarAjaxConNonce()">Probar con Nonce</button>
        
        <h3>Nonce inválido (debería fallar):</h3>
        <button class="btn btn-danger" onclick="probarAjaxSinNonce()">Probar sin Nonce</button>

        <div id="ajax-resultado"></div>
    </div>

    <?php wp_footer(); ?>
    
    <script>
    // Nonce real creado por WordPress
    var nonceReal = '<?php echo wp_create_nonce('artyom_ajax'); ?>';
    var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
    
    function mostrarResultado(html, esError) {
        var div = document.getElementById('ajax-resultado');
        div.innerHTML = esError 
            ? '<div class="error-output">' + html + '</div>'
            : '<div class="output">' + html + '</div>';
    }

    function probarAjaxConNonce() {
        mostrarResultado('Enviando petición con nonce válido...', false);
        
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_cargar_productos',
                nonce: nonceReal
            },
            success: function(response) {
                if (response.success) {
                    mostrarResultado(
                        '✅ ¡ÉXITO! Nonce verificado correctamente\n\n' +
                        'Productos cargados: ' + response.data.length + '\n\n' +
                        'Primer producto: ' + response.data[0].nombre,
                        false
                    );
                } else {
                    mostrarResultado('❌ Error del servidor: ' + response.data, true);
                }
            },
            error: function(xhr, status, error) {
                mostrarResultado('❌ Error AJAX: ' + error, true);
            }
        });
    }

    function probarAjaxSinNonce() {
        mostrarResultado('Enviando petición SIN nonce (debería fallar)...', false);
        
        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_cargar_productos',
                nonce: 'nonce-invalido-123'
            },
            success: function(response) {
                if (response.success) {
                    mostrarResultado('⚠️ Imposible: el servidor debería haber rechazado esta petición', true);
                } else {
                    mostrarResultado(
                        '✅ ¡FUNCIONA CORRECTAMENTE!\n\n' +
                        'El servidor拒绝了 la petición porque:\n' +
                        '❌ Nonce inválido\n\n' +
                        'Mensaje: ' + response.data,
                        false
                    );
                }
            },
            error: function(xhr, status, error) {
                mostrarResultado('❌ Error de conexión: ' + error, true);
            }
        });
    }

    // Info en consola
    console.log('%c🔐 admin-ajax.php + Nonces', 'font-size: 16px; color: #e94560; font-weight: bold;');
    console.log('Nonce generado: ' + nonceReal);
    </script>
</body>
</html>