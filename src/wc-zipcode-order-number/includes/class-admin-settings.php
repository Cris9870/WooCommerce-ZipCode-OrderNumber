<?php
/**
 * Admin Settings Class
 *
 * Handles the admin interface and settings page
 */

if (!defined('ABSPATH')) {
    exit;
}

class WC_ZipCode_Admin_Settings {

    private $settings;

    /**
     * Constructor
     */
    public function __construct($settings) {
        $this->settings = $settings;
    }

    /**
     * Render admin page
     */
    public function render() {
        // Handle form submission
        if (isset($_POST['wc_zipcode_save_settings']) && check_admin_referer('wc_zipcode_settings_nonce')) {
            $this->save_settings();
            echo '<div class="notice notice-success"><p>Configuración guardada correctamente.</p></div>';
        }

        // Get statistics
        $manager = new WC_ZipCode_Order_Number_Manager($this->settings);
        $stats = $manager->get_statistics();
        $log_stats = WC_ZipCode_Logger::get_log_statistics();

        ?>
        <div class="wrap wc-zipcode-settings">
            <h1><?php esc_html_e('WooCommerce ZipCode Order Number', 'wc-zipcode-order-number'); ?></h1>

            <div class="wc-zipcode-tabs">
                <nav class="nav-tab-wrapper woo-nav-tab-wrapper">
                    <a href="#settings" class="nav-tab nav-tab-active"><?php esc_html_e('Configuración', 'wc-zipcode-order-number'); ?></a>
                    <a href="#statistics" class="nav-tab"><?php esc_html_e('Estadísticas', 'wc-zipcode-order-number'); ?></a>
                    <a href="#logs" class="nav-tab"><?php esc_html_e('Registros', 'wc-zipcode-order-number'); ?></a>
                    <a href="#help" class="nav-tab"><?php esc_html_e('Ayuda', 'wc-zipcode-order-number'); ?></a>
                </nav>

                <!-- Settings Tab -->
                <div id="settings" class="tab-content active">
                    <form method="post" action="">
                        <?php wp_nonce_field('wc_zipcode_settings_nonce'); ?>

                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label><?php esc_html_e('Activar Plugin', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="enabled" value="yes" <?php checked($this->settings['enabled'], 'yes'); ?>>
                                        <?php esc_html_e('Usar código postal como número de pedido', 'wc-zipcode-order-number'); ?>
                                    </label>
                                    <p class="description"><?php esc_html_e('Activa o desactiva la funcionalidad principal del plugin.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="prefix"><?php esc_html_e('Prefijo', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="prefix" name="prefix" value="<?php echo esc_attr($this->settings['prefix']); ?>" class="regular-text">
                                    <p class="description"><?php esc_html_e('Texto que se añade antes del código postal (opcional).', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="suffix"><?php esc_html_e('Sufijo', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="suffix" name="suffix" value="<?php echo esc_attr($this->settings['suffix']); ?>" class="regular-text">
                                    <p class="description"><?php esc_html_e('Texto que se añade después del código postal (opcional).', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="min_length"><?php esc_html_e('Longitud Mínima', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <input type="number" id="min_length" name="min_length" value="<?php echo esc_attr($this->settings['min_length']); ?>" min="1" max="20">
                                    <p class="description"><?php esc_html_e('Número mínimo de caracteres para un código postal válido.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="max_length"><?php esc_html_e('Longitud Máxima', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <input type="number" id="max_length" name="max_length" value="<?php echo esc_attr($this->settings['max_length']); ?>" min="1" max="20">
                                    <p class="description"><?php esc_html_e('Número máximo de caracteres para un código postal.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label><?php esc_html_e('Permitir Alfanuméricos', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="allow_alphanumeric" value="yes" <?php checked($this->settings['allow_alphanumeric'], 'yes'); ?>>
                                        <?php esc_html_e('Permitir letras y números en códigos postales', 'wc-zipcode-order-number'); ?>
                                    </label>
                                    <p class="description"><?php esc_html_e('Útil para códigos postales de países como Canadá o Reino Unido.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="collision_handling"><?php esc_html_e('Manejo de Colisiones', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <select id="collision_handling" name="collision_handling">
                                        <option value="suffix" <?php selected($this->settings['collision_handling'], 'suffix'); ?>><?php esc_html_e('Añadir sufijo numérico', 'wc-zipcode-order-number'); ?></option>
                                        <option value="skip" <?php selected($this->settings['collision_handling'], 'skip'); ?>><?php esc_html_e('Usar número alternativo', 'wc-zipcode-order-number'); ?></option>
                                        <option value="reject" <?php selected($this->settings['collision_handling'], 'reject'); ?>><?php esc_html_e('Rechazar pedido (no recomendado)', 'wc-zipcode-order-number'); ?></option>
                                    </select>
                                    <p class="description"><?php esc_html_e('Qué hacer cuando dos pedidos tienen el mismo código postal.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label for="fallback_mode"><?php esc_html_e('Modo de Respaldo', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <select id="fallback_mode" name="fallback_mode">
                                        <option value="sequential" <?php selected($this->settings['fallback_mode'], 'sequential'); ?>><?php esc_html_e('Secuencial (FB000001, FB000002...)', 'wc-zipcode-order-number'); ?></option>
                                        <option value="timestamp" <?php selected($this->settings['fallback_mode'], 'timestamp'); ?>><?php esc_html_e('Timestamp (TS1234567890)', 'wc-zipcode-order-number'); ?></option>
                                        <option value="hash" <?php selected($this->settings['fallback_mode'], 'hash'); ?>><?php esc_html_e('Hash (HS1A2B3C4D)', 'wc-zipcode-order-number'); ?></option>
                                    </select>
                                    <p class="description"><?php esc_html_e('Sistema de numeración cuando el código postal es inválido.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>

                            <tr>
                                <th scope="row">
                                    <label><?php esc_html_e('Registros y Debug', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="log_events" value="yes" <?php checked($this->settings['log_events'], 'yes'); ?>>
                                        <?php esc_html_e('Activar registro de eventos', 'wc-zipcode-order-number'); ?>
                                    </label>
                                    <br>
                                    <label>
                                        <input type="checkbox" name="debug_mode" value="yes" <?php checked($this->settings['debug_mode'], 'yes'); ?>>
                                        <?php esc_html_e('Modo debug (incluye logs en PHP error log)', 'wc-zipcode-order-number'); ?>
                                    </label>
                                    <p class="description"><?php esc_html_e('Útil para diagnóstico de problemas.', 'wc-zipcode-order-number'); ?></p>
                                </td>
                            </tr>
                        </table>

                        <h2><?php esc_html_e('Prueba de Validación', 'wc-zipcode-order-number'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="test_zipcode"><?php esc_html_e('Código Postal de Prueba', 'wc-zipcode-order-number'); ?></label>
                                </th>
                                <td>
                                    <input type="text" id="test_zipcode" class="regular-text" placeholder="28001">
                                    <button type="button" id="test_validate_btn" class="button"><?php esc_html_e('Validar', 'wc-zipcode-order-number'); ?></button>
                                    <div id="test_result" style="margin-top: 10px;"></div>
                                </td>
                            </tr>
                        </table>

                        <p class="submit">
                            <input type="submit" name="wc_zipcode_save_settings" class="button-primary" value="<?php esc_attr_e('Guardar Cambios', 'wc-zipcode-order-number'); ?>">
                        </p>
                    </form>
                </div>

                <!-- Statistics Tab -->
                <div id="statistics" class="tab-content">
                    <h2><?php esc_html_e('Estadísticas de Uso', 'wc-zipcode-order-number'); ?></h2>

                    <div class="wc-zipcode-stats-grid">
                        <div class="stat-box">
                            <h3><?php echo esc_html(number_format($stats['total_orders'])); ?></h3>
                            <p><?php esc_html_e('Pedidos Totales', 'wc-zipcode-order-number'); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3><?php echo esc_html(number_format($stats['fallback_used'])); ?></h3>
                            <p><?php esc_html_e('Números de Respaldo', 'wc-zipcode-order-number'); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3><?php echo esc_html(number_format($stats['collisions_handled'])); ?></h3>
                            <p><?php esc_html_e('Colisiones Manejadas', 'wc-zipcode-order-number'); ?></p>
                        </div>
                        <div class="stat-box">
                            <h3><?php echo esc_html(number_format($log_stats['errors'])); ?></h3>
                            <p><?php esc_html_e('Errores Registrados', 'wc-zipcode-order-number'); ?></p>
                        </div>
                    </div>

                    <?php if (!empty($stats['top_zipcodes'])): ?>
                        <h3><?php esc_html_e('Top 10 Códigos Postales', 'wc-zipcode-order-number'); ?></h3>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e('Código Postal', 'wc-zipcode-order-number'); ?></th>
                                    <th><?php esc_html_e('Cantidad de Pedidos', 'wc-zipcode-order-number'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($stats['top_zipcodes'] as $zip): ?>
                                    <tr>
                                        <td><?php echo esc_html($zip['zipcode']); ?></td>
                                        <td><?php echo esc_html($zip['count']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <!-- Logs Tab -->
                <div id="logs" class="tab-content">
                    <h2><?php esc_html_e('Registros del Sistema', 'wc-zipcode-order-number'); ?></h2>

                    <div class="wc-zipcode-log-actions">
                        <button type="button" id="refresh_logs_btn" class="button"><?php esc_html_e('Actualizar', 'wc-zipcode-order-number'); ?></button>
                        <button type="button" id="clear_logs_btn" class="button button-secondary"><?php esc_html_e('Limpiar Logs', 'wc-zipcode-order-number'); ?></button>
                    </div>

                    <div class="wc-zipcode-log-viewer">
                        <pre id="log_content"><?php
                            $recent_logs = WC_ZipCode_Logger::get_recent_logs(50);
                            echo esc_html(implode("\n", $recent_logs));
                        ?></pre>
                    </div>
                </div>

                <!-- Help Tab -->
                <div id="help" class="tab-content">
                    <h2><?php esc_html_e('Ayuda y Documentación', 'wc-zipcode-order-number'); ?></h2>

                    <div class="wc-zipcode-help-section">
                        <h3><?php esc_html_e('¿Cómo funciona?', 'wc-zipcode-order-number'); ?></h3>
                        <p><?php esc_html_e('Este plugin establece el número de pedido de WooCommerce usando el código postal del cliente en lugar de un número secuencial.', 'wc-zipcode-order-number'); ?></p>

                        <h3><?php esc_html_e('Escenarios Manejados', 'wc-zipcode-order-number'); ?></h3>
                        <ul>
                            <li><?php esc_html_e('Códigos postales duplicados (múltiples pedidos desde el mismo código postal)', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Códigos postales inválidos o mal formateados', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Códigos postales vacíos', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Formatos internacionales (España, USA, UK, Canadá, etc.)', 'wc-zipcode-order-number'); ?></li>
                        </ul>

                        <h3><?php esc_html_e('Formatos Soportados', 'wc-zipcode-order-number'); ?></h3>
                        <ul>
                            <li><strong>España:</strong> 28001, 08001</li>
                            <li><strong>USA:</strong> 90210, 90210-1234</li>
                            <li><strong>Reino Unido:</strong> SW1A 1AA</li>
                            <li><strong>Canadá:</strong> K1A 0B1</li>
                            <li><strong>México:</strong> 01000</li>
                            <li><strong>Argentina:</strong> C1001, 1001</li>
                        </ul>

                        <h3><?php esc_html_e('Solución de Problemas', 'wc-zipcode-order-number'); ?></h3>
                        <p><?php esc_html_e('Si tienes problemas:', 'wc-zipcode-order-number'); ?></p>
                        <ol>
                            <li><?php esc_html_e('Activa el modo debug y revisa los logs', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Verifica que WooCommerce esté correctamente configurado', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Prueba diferentes códigos postales en la sección de validación', 'wc-zipcode-order-number'); ?></li>
                            <li><?php esc_html_e('Revisa las estadísticas para detectar patrones de error', 'wc-zipcode-order-number'); ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Save settings
     */
    private function save_settings() {
        $settings = array(
            'enabled' => isset($_POST['enabled']) ? 'yes' : 'no',
            'prefix' => sanitize_text_field($_POST['prefix'] ?? ''),
            'suffix' => sanitize_text_field($_POST['suffix'] ?? ''),
            'min_length' => intval($_POST['min_length'] ?? 3),
            'max_length' => intval($_POST['max_length'] ?? 10),
            'allow_alphanumeric' => isset($_POST['allow_alphanumeric']) ? 'yes' : 'no',
            'collision_handling' => sanitize_text_field($_POST['collision_handling'] ?? 'suffix'),
            'fallback_mode' => sanitize_text_field($_POST['fallback_mode'] ?? 'sequential'),
            'log_events' => isset($_POST['log_events']) ? 'yes' : 'no',
            'debug_mode' => isset($_POST['debug_mode']) ? 'yes' : 'no'
        );

        update_option('wc_zipcode_order_settings', $settings);

        WC_ZipCode_Logger::log('Settings updated by user: ' . wp_get_current_user()->user_login);
    }
}
