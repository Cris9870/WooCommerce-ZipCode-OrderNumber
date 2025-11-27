/**
 * Admin JavaScript for WC ZipCode Order Number
 */

(function($) {
    'use strict';

    $(document).ready(function() {
        // Tab navigation
        $('.nav-tab').on('click', function(e) {
            e.preventDefault();

            const target = $(this).attr('href');

            // Update active tab
            $('.nav-tab').removeClass('nav-tab-active');
            $(this).addClass('nav-tab-active');

            // Show corresponding content
            $('.tab-content').removeClass('active');
            $(target).addClass('active');
        });

        // Test zipcode validation
        $('#test_validate_btn').on('click', function() {
            const zipcode = $('#test_zipcode').val();
            const $result = $('#test_result');
            const $button = $(this);

            if (!zipcode) {
                showResult('error', 'Por favor ingresa un código postal');
                return;
            }

            // Disable button and show loading
            $button.prop('disabled', true).text('Validando...');
            $result.removeClass('success error').html('<span class="wc-zipcode-loading"></span> Validando...');

            $.ajax({
                url: wcZipcodeOrder.ajax_url,
                type: 'POST',
                data: {
                    action: 'wc_zipcode_test_validation',
                    nonce: wcZipcodeOrder.nonce,
                    zipcode: zipcode
                },
                success: function(response) {
                    if (response.success) {
                        showResult('success', response.data.message + '<br><strong>Código sanitizado:</strong> ' + response.data.sanitized);
                    } else {
                        let errorMsg = response.data.message;
                        if (response.data.errors && response.data.errors.length > 0) {
                            errorMsg += '<br><small>' + response.data.errors.join('<br>') + '</small>';
                        }
                        showResult('error', errorMsg);
                    }
                },
                error: function() {
                    showResult('error', 'Error al comunicarse con el servidor');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Validar');
                }
            });
        });

        // Test validation on Enter key
        $('#test_zipcode').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                $('#test_validate_btn').click();
            }
        });

        // Refresh logs
        $('#refresh_logs_btn').on('click', function() {
            const $button = $(this);
            const $logContent = $('#log_content');

            $button.prop('disabled', true).text('Actualizando...');
            $logContent.html('<span class="wc-zipcode-loading"></span> Cargando logs...');

            $.ajax({
                url: wcZipcodeOrder.ajax_url,
                type: 'POST',
                data: {
                    action: 'wc_zipcode_get_logs',
                    nonce: wcZipcodeOrder.nonce
                },
                success: function(response) {
                    if (response.success && response.data.logs) {
                        $logContent.text(response.data.logs);
                    } else {
                        $logContent.text('No hay logs disponibles');
                    }
                },
                error: function() {
                    $logContent.text('Error al cargar los logs');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Actualizar');
                }
            });
        });

        // Clear logs
        $('#clear_logs_btn').on('click', function() {
            if (!confirm('¿Estás seguro de que deseas eliminar todos los logs?')) {
                return;
            }

            const $button = $(this);
            const $logContent = $('#log_content');

            $button.prop('disabled', true).text('Limpiando...');

            $.ajax({
                url: wcZipcodeOrder.ajax_url,
                type: 'POST',
                data: {
                    action: 'wc_zipcode_clear_logs',
                    nonce: wcZipcodeOrder.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $logContent.text('Logs eliminados correctamente');
                        showNotice('success', response.data.message);
                    } else {
                        showNotice('error', 'Error al eliminar los logs');
                    }
                },
                error: function() {
                    showNotice('error', 'Error al comunicarse con el servidor');
                },
                complete: function() {
                    $button.prop('disabled', false).text('Limpiar Logs');
                }
            });
        });

        // Helper function to show validation result
        function showResult(type, message) {
            const $result = $('#test_result');
            $result.removeClass('success error')
                   .addClass(type)
                   .html(message)
                   .show();
        }

        // Helper function to show admin notice
        function showNotice(type, message) {
            const noticeClass = type === 'success' ? 'notice-success' : 'notice-error';
            const $notice = $('<div class="notice ' + noticeClass + ' is-dismissible"><p>' + message + '</p></div>');

            $('.wc-zipcode-settings h1').after($notice);

            // Auto-dismiss after 5 seconds
            setTimeout(function() {
                $notice.fadeOut(function() {
                    $(this).remove();
                });
            }, 5000);
        }

        // Auto-scroll log viewer to bottom
        $('.wc-zipcode-log-viewer').each(function() {
            this.scrollTop = this.scrollHeight;
        });

        // Form validation before submit
        $('form[method="post"]').on('submit', function(e) {
            const minLength = parseInt($('#min_length').val());
            const maxLength = parseInt($('#max_length').val());

            if (minLength > maxLength) {
                e.preventDefault();
                alert('La longitud mínima no puede ser mayor que la longitud máxima');
                return false;
            }

            if (minLength < 1 || maxLength > 20) {
                e.preventDefault();
                alert('La longitud debe estar entre 1 y 20 caracteres');
                return false;
            }
        });

        // Real-time preview of order number format
        function updateOrderNumberPreview() {
            const prefix = $('#prefix').val();
            const suffix = $('#suffix').val();
            const testZipcode = '28001';

            const preview = prefix + testZipcode + suffix;

            if ($('#order_number_preview').length === 0) {
                $('#suffix').parent().append('<p id="order_number_preview" class="description"></p>');
            }

            $('#order_number_preview').html('<strong>Ejemplo:</strong> ' + preview);
        }

        $('#prefix, #suffix').on('input', updateOrderNumberPreview);
        updateOrderNumberPreview();
    });

})(jQuery);
