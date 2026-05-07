<?php
/**
 * Día 12 - Bloque 4: Formulario AJAX de Leads
 * Tienda de Ropa "Artyom"
 * 
 * Este archivo contiene el formulario HTML y JS para capturar leads
 */
require_once __DIR__ . '/wp-load.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Día 12 - Formulario de Leads AJAX</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); margin-bottom: 20px; }
        h1 { color: #333; text-align: center; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #666; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        input { width: 100%; padding: 15px; border: 2px solid #e0e0e0; border-radius: 10px; font-size: 16px; transition: border-color 0.3s; box-sizing: border-box; }
        input:focus { outline: none; border-color: #667eea; }
        input.error { border-color: #dc3545; }
        .btn { width: 100%; padding: 18px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; font-size: 18px; font-weight: 600; cursor: pointer; transition: transform 0.3s, box-shadow 0.3s; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4); }
        .btn:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }
        .result { padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center; display: none; }
        .result.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .result.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .loading { display: none; text-align: center; margin-top: 20px; }
        .spinner { border: 4px solid #f3f3f3; border-top: 4px solid #667eea; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 0 auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        .info-box { background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 30px; border-left: 4px solid #667eea; }
        .info-box h3 { margin-top: 0; color: #667eea; }
        .info-box code { background: #e9ecef; padding: 2px 6px; border-radius: 4px; }
        .error-msg { color: #dc3545; font-size: 12px; margin-top: 5px; display: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📋 Formulario de Contacto</h1>
        <p class="subtitle">¿Interesado en nuestros productos? ¡Déjanos tu datos!</p>
        
        <form id="lead-form">
            <div class="form-group">
                <label for="nombre">Nombre completo *</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej: María García" required>
                <div class="error-msg" id="nombre-error">Por favor ingresa tu nombre</div>
            </div>
            
            <div class="form-group">
                <label for="email">Correo electrónico *</label>
                <input type="email" id="email" name="email" placeholder="Ej: maria@email.com" required>
                <div class="error-msg" id="email-error">Por favor ingresa un email válido</div>
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono (opcional)</label>
                <input type="tel" id="telefono" name="telefono" placeholder="Ej: +54 11 1234-5678">
            </div>
            
            <button type="submit" class="btn" id="submit-btn">Enviar</button>
        </form>
        
        <div class="loading" id="loading">
            <div class="spinner"></div>
            <p>Enviando...</p>
        </div>
        
        <div class="result" id="result"></div>
    </div>

    <div class="container">
        <h2>📚 Cómo funciona</h2>
        <div class="info-box">
            <h3>Flujo AJAX:</h3>
            <ol style="line-height: 2;">
                <li>Usuario llena el formulario y hace clic en "Enviar"</li>
                <li>JavaScript valida los campos y envía datos por AJAX</li>
                <li>El nonce se incluye para seguridad</li>
                <li>WordPress recibe en <code>admin-ajax.php</code></li>
                <li>El handler PHP verifica nonce, sanitiza y guarda</li>
                <li>Response JSON se devuelve al navegador</li>
                <li>JS actualiza la UI sin recargar la página</li>
            </ol>
        </div>
        
        <div class="info-box">
            <h3>Código clave:</h3>
            <pre style="background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 8px; overflow-x: auto;">
// JS: Enviar con fetch
fetch(ajaxurl, {
    method: 'POST',
    body: new URLSearchParams({
        action: 'artyom_guardar_lead',
        nonce: leadData.nonce,
        nombre: nombre,
        email: email,
        telefono: telefono
    })
});

// PHP: Handler en functions.php
add_action('wp_ajax_nopriv_artyom_guardar_lead', 'guardar_lead_ajax');
add_action('wp_ajax_artyom_guardar_lead', 'guardar_lead_ajax');

function guardar_lead_ajax() {
    check_ajax_referer('artyom_lead_nonce', 'seguridad');
    $nombre = sanitize_text_field($_POST['nombre'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    // ... guardar en BD ...
    wp_send_json_success(['mensaje' => '¡Gracias!']);
}</pre>
        </div>
    </div>

    <?php wp_footer(); ?>
    
    <script>
    (function() {
        'use strict';
        
        const form = document.getElementById('lead-form');
        const submitBtn = document.getElementById('submit-btn');
        const loading = document.getElementById('loading');
        const result = document.getElementById('result');
        const nombreInput = document.getElementById('nombre');
        const emailInput = document.getElementById('email');
        
        // Validación en tiempo real
        nombreInput.addEventListener('blur', validateNombre);
        emailInput.addEventListener('blur', validateEmail);
        
        function validateNombre() {
            const value = nombreInput.value.trim();
            const errorEl = document.getElementById('nombre-error');
            if (value.length < 2) {
                nombreInput.classList.add('error');
                errorEl.style.display = 'block';
                return false;
            }
            nombreInput.classList.remove('error');
            errorEl.style.display = 'none';
            return true;
        }
        
        function validateEmail() {
            const value = emailInput.value.trim();
            const errorEl = document.getElementById('email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                emailInput.classList.add('error');
                errorEl.style.display = 'block';
                return false;
            }
            emailInput.classList.remove('error');
            errorEl.style.display = 'none';
            return true;
        }
        
        // Submit del formulario
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validar todos los campos
            const isNombreValid = validateNombre();
            const isEmailValid = validateEmail();
            
            if (!isNombreValid || !isEmailValid) {
                return;
            }
            
            const nombre = nombreInput.value.trim();
            const email = emailInput.value.trim();
            const telefono = document.getElementById('telefono').value.trim();
            
            // Mostrar loading
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';
            loading.style.display = 'block';
            result.style.display = 'none';
            
            try {
                const response = await fetch(leadData.ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'artyom_guardar_lead',
                        nonce: leadData.nonce,
                        nombre: nombre,
                        email: email,
                        telefono: telefono
                    })
                });
                
                const data = await response.json();
                
                loading.style.display = 'none';
                
                if (data.success) {
                    result.className = 'result success';
                    result.innerHTML = '<strong>¡Éxito!</strong><br>' + data.data.mensaje;
                    result.style.display = 'block';
                    form.reset();
                } else {
                    result.className = 'result error';
                    result.innerHTML = '<strong>Error:</strong> ' + data.data;
                    result.style.display = 'block';
                }
            } catch (error) {
                loading.style.display = 'none';
                result.className = 'result error';
                result.innerHTML = '<strong>Error de conexión:</strong> ' + error.message;
                result.style.display = 'block';
            }
            
            submitBtn.disabled = false;
            submitBtn.textContent = 'Enviar';
        });
        
        console.log('%c📋 Formulario de Leads AJAX', 'color: #667eea; font-weight: bold; font-size: 14px;');
        console.log('URL AJAX:', leadData.ajaxurl);
    })();
    </script>
</body>
</html>