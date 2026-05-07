/**
 * Día 12 - artyom-leads.js
 * Script para el formulario de captura de leads
 */
(function($) {
    'use strict';
    
    $(document).ready(function() {
        const $form = $('#lead-form');
        const $submitBtn = $('#submit-btn');
        const $loading = $('#loading');
        const $result = $('#result');
        const $nombreInput = $('#nombre');
        const $emailInput = $('#email');
        
        // Validación en tiempo real
        $nombreInput.on('blur', validateNombre);
        $emailInput.on('blur', validateEmail);
        
        function validateNombre() {
            const value = $nombreInput.val().trim();
            const $errorEl = $('#nombre-error');
            
            if (value.length < 2) {
                $nombreInput.addClass('error');
                $errorEl.show();
                return false;
            }
            
            $nombreInput.removeClass('error');
            $errorEl.hide();
            return true;
        }
        
        function validateEmail() {
            const value = $emailInput.val().trim();
            const $errorEl = $('#email-error');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailRegex.test(value)) {
                $emailInput.addClass('error');
                $errorEl.show();
                return false;
            }
            
            $emailInput.removeClass('error');
            $errorEl.hide();
            return true;
        }
        
        // Submit del formulario
        $form.on('submit', async function(e) {
            e.preventDefault();
            
            // Validar todos los campos
            const isNombreValid = validateNombre();
            const isEmailValid = validateEmail();
            
            if (!isNombreValid || !isEmailValid) {
                return;
            }
            
            const nombre = $nombreInput.val().trim();
            const email = $emailInput.val().trim();
            const telefono = $('#telefono').val().trim();
            
            // Mostrar loading
            $submitBtn.prop('disabled', true).text('Enviando...');
            $loading.show();
            $result.hide();
            
            try {
                const response = await fetch(leadData.ajaxurl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({
                        action: 'artyom_guardar_lead',
                        seguridad: leadData.nonce, // Usando 'seguridad' como nonce key
                        nombre: nombre,
                        email: email,
                        telefono: telefono
                    })
                });
                
                const data = await response.json();
                
                $loading.hide();
                
                if (data.success) {
                    $result.removeClass('error').addClass('success');
                    $result.html('<strong>¡Éxito!</strong><br>' + data.data.mensaje);
                    $result.show();
                    $form[0].reset();
                } else {
                    $result.removeClass('success').addClass('error');
                    $result.html('<strong>Error:</strong> ' + data.data);
                    $result.show();
                }
            } catch (error) {
                $loading.hide();
                $result.removeClass('success').addClass('error');
                $result.html('<strong>Error de conexión:</strong> ' + error.message);
                $result.show();
            }
            
            $submitBtn.prop('disabled', false).text('Enviar');
        });
        
        console.log('artyom-leads.js cargado');
    });
    
})(jQuery);