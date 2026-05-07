/**
 * Día 12 - artyom-ajax.js
 * Scripts AJAX para el tema Artyom
 */
(function($) {
    'use strict';
    
    /**
     * Cargar productos vía AJAX
     */
    window.cargarProductosAJAX = function() {
        const $container = $('#resultado-ajax');
        const $loading = $('#loading');
        
        $container.html('');
        $loading.show();
        
        $.ajax({
            url: artyom_ajax.ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_cargar_productos',
                nonce: artyom_ajax.nonce
            },
            success: function(response) {
                $loading.hide();
                
                if (response.success) {
                    let html = '<h4>Productos cargados via AJAX:</h4>';
                    $.each(response.data, function(index, producto) {
                        html += '<div class="product-card">';
                        html += '<div><strong>' + producto.nombre + '</strong><br>';
                        html += 'Precio: $' + producto.precio + '<br>';
                        html += 'Stock: ' + producto.stock + '</div>';
                        html += '</div>';
                    });
                    $container.html(html);
                } else {
                    $container.html('<div class="error">Error: ' + response.data + '</div>');
                }
            },
            error: function(xhr, status, error) {
                $loading.hide();
                $container.html('<div class="error">Error AJAX: ' + error + '</div>');
            }
        });
    };
    
    /**
     * Búsqueda en tiempo real con debounce
     */
    var searchTimeout = null;
    $(document).on('input', '#busqueda-producto', function() {
        const texto = $(this).val();
        const $container = $('#resultado-busqueda');
        
        clearTimeout(searchTimeout);
        
        if (texto.length < 3) {
            $container.html('');
            return;
        }
        
        $container.html('<p>Buscando...</p>');
        
        searchTimeout = setTimeout(function() {
            $.ajax({
                url: artyom_ajax.ajaxurl,
                type: 'POST',
                data: {
                    action: 'artyom_buscar_productos',
                    nonce: artyom_ajax.nonce,
                    busqueda: texto
                },
                success: function(response) {
                    if (response.success) {
                        let html = '<h5>Resultados (' + response.data.length + '):</h5>';
                        if (response.data.length === 0) {
                            html += '<p>No se encontraron productos</p>';
                        } else {
                            $.each(response.data, function(index, p) {
                                html += '<div class="product-card">' + p.nombre + ' - $' + p.precio + '</div>';
                            });
                        }
                        $container.html(html);
                    }
                }
            });
        }, 500);
    });
    
    /**
     * Enviar mensaje de contacto
     */
    $(document).on('submit', '#formulario-contacto', function(e) {
        e.preventDefault();
        
        const $form = $(this);
        const $resultado = $('#resultado-formulario');
        
        $resultado.html('<p>Enviando mensaje...</p>');
        
        $.ajax({
            url: artyom_ajax.ajaxurl,
            type: 'POST',
            data: {
                action: 'artyom_enviar_contacto',
                nonce: artyom_ajax.nonce,
                nombre: $('#nombre').val(),
                email: $('#email').val(),
                mensaje: $('#mensaje').val()
            },
            success: function(response) {
                if (response.success) {
                    $resultado.html('<div class="resultado"><h4>¡Gracias! ' + response.data + '</h4></div>');
                    $form[0].reset();
                } else {
                    $resultado.html('<div class="error">Error: ' + response.data + '</div>');
                }
            },
            error: function() {
                $resultado.html('<div class="error">Error de conexión</div>');
            }
        });
    });
    
    console.log('artyom-ajax.js cargado');
    
})(jQuery);