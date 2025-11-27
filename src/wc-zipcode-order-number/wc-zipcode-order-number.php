<?php
/**
 * Plugin Name: WooCommerce ZipCode Order Number
 * Plugin URI: https://littlebigpro.com/
 * Description: Establece el número de pedido de WooCommerce como el código postal del cliente con manejo robusto de errores y escenarios especiales.
 * Version: 1.0.0
 * Author: Cristhian Murillo
 * Author URI: https://littlebigpro.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wc-zipcode-order-number
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 8.5
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define('WC_ZIPCODE_ORDER_VERSION', '1.0.0');
define('WC_ZIPCODE_ORDER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WC_ZIPCODE_ORDER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WC_ZIPCODE_ORDER_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Check if WooCommerce is active
 */
if (!function_exists('is_plugin_active')) {
    include_once(ABSPATH . 'wp-admin/includes/plugin.php');
}

if (!is_plugin_active('woocommerce/woocommerce.php') && !function_exists('WC')) {
    add_action('admin_notices', 'wc_zipcode_order_woocommerce_missing_notice');
    return;
}

/**
 * Admin notice if WooCommerce is not active
 */
function wc_zipcode_order_woocommerce_missing_notice() {
    ?>
    <div class="error">
        <p><?php esc_html_e('WooCommerce ZipCode Order Number requiere que WooCommerce esté instalado y activado.', 'wc-zipcode-order-number'); ?></p>
    </div>
    <?php
}

/**
 * Main plugin class
 */
class WC_ZipCode_Order_Number {

    /**
     * Single instance of the class
     */
    private static $instance = null;

    /**
     * Plugin settings
     */
    private $settings = array();

    /**
     * Get instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->load_settings();
        $this->init_hooks();
    }

    /**
     * Load dependencies
     */
    private function load_dependencies() {
        require_once WC_ZIPCODE_ORDER_PLUGIN_DIR . 'includes/class-zipcode-validator.php';
        require_once WC_ZIPCODE_ORDER_PLUGIN_DIR . 'includes/class-order-number-manager.php';
        require_once WC_ZIPCODE_ORDER_PLUGIN_DIR . 'includes/class-admin-settings.php';
        require_once WC_ZIPCODE_ORDER_PLUGIN_DIR . 'includes/class-logger.php';
    }

    /**
     * Load settings
     */
    private function load_settings() {
        $default_settings = array(
            'enabled' => 'yes',
            'fallback_mode' => 'sequential', // sequential, timestamp, hash
            'prefix' => '',
            'suffix' => '',
            'min_length' => 3,
            'max_length' => 10,
            'allow_alphanumeric' => 'yes',
            'collision_handling' => 'suffix', // suffix, reject, skip
            'debug_mode' => 'no',
            'log_events' => 'yes'
        );

        $saved_settings = get_option('wc_zipcode_order_settings', array());
        $this->settings = wp_parse_args($saved_settings, $default_settings);
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Core functionality
        add_filter('woocommerce_order_number', array($this, 'set_custom_order_number'), 10, 2);
        add_action('woocommerce_checkout_order_processed', array($this, 'process_order_number'), 10, 3);

        // Sequential order numbers integration
        add_filter('wc_seq_order_number_for_new_order', array($this, 'override_sequential_order_number'), 20, 2);

        // Admin
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // AJAX handlers
        add_action('wp_ajax_wc_zipcode_test_validation', array($this, 'ajax_test_validation'));
        add_action('wp_ajax_wc_zipcode_clear_logs', array($this, 'ajax_clear_logs'));

        // Activation/Deactivation
        register_activation_hook(__FILE__, array($this, 'activate'));
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }

    /**
     * Set custom order number based on zipcode
     */
    public function set_custom_order_number($order_number, $order) {
        if ($this->settings['enabled'] !== 'yes') {
            return $order_number;
        }

        $order_id = $order->get_id();
        $custom_number = get_post_meta($order_id, '_zipcode_order_number', true);

        if ($custom_number) {
            return $custom_number;
        }

        return $order_number;
    }

    /**
     * Process order number after checkout
     */
    public function process_order_number($order_id, $posted_data, $order) {
        if ($this->settings['enabled'] !== 'yes') {
            return;
        }

        try {
            $zipcode = $order->get_billing_postcode();

            // Log event
            WC_ZipCode_Logger::log("Processing order #{$order_id} with zipcode: {$zipcode}");

            // Validate zipcode
            $validator = new WC_ZipCode_Validator($this->settings);
            $validated_zipcode = $validator->validate_and_sanitize($zipcode);

            if (!$validated_zipcode) {
                throw new Exception("Código postal inválido: {$zipcode}");
            }

            // Generate order number
            $manager = new WC_ZipCode_Order_Number_Manager($this->settings);
            $order_number = $manager->generate_order_number($validated_zipcode, $order_id);

            // Check for collisions
            if ($manager->check_collision($order_number, $order_id)) {
                $order_number = $manager->handle_collision($order_number, $order_id, $validated_zipcode);
            }

            // Save custom order number
            update_post_meta($order_id, '_zipcode_order_number', $order_number);
            update_post_meta($order_id, '_zipcode_original', $zipcode);
            update_post_meta($order_id, '_zipcode_validated', $validated_zipcode);

            WC_ZipCode_Logger::log("Order #{$order_id} assigned number: {$order_number}");

        } catch (Exception $e) {
            WC_ZipCode_Logger::log("Error processing order #{$order_id}: " . $e->getMessage(), 'error');

            // Apply fallback
            $this->apply_fallback($order_id, $order);
        }
    }

    /**
     * Override sequential order number plugins
     */
    public function override_sequential_order_number($order_number, $order) {
        if ($this->settings['enabled'] !== 'yes') {
            return $order_number;
        }

        $order_id = is_object($order) ? $order->get_id() : $order;
        $custom_number = get_post_meta($order_id, '_zipcode_order_number', true);

        return $custom_number ? $custom_number : $order_number;
    }

    /**
     * Apply fallback mechanism
     */
    private function apply_fallback($order_id, $order) {
        $manager = new WC_ZipCode_Order_Number_Manager($this->settings);
        $fallback_number = $manager->generate_fallback_number($order_id);

        update_post_meta($order_id, '_zipcode_order_number', $fallback_number);
        update_post_meta($order_id, '_zipcode_fallback_used', 'yes');

        WC_ZipCode_Logger::log("Fallback applied for order #{$order_id}: {$fallback_number}", 'warning');
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __('ZipCode Order Number', 'wc-zipcode-order-number'),
            __('ZipCode Orders', 'wc-zipcode-order-number'),
            'manage_woocommerce',
            'wc-zipcode-order-settings',
            array($this, 'render_admin_page')
        );
    }

    /**
     * Register settings
     */
    public function register_settings() {
        register_setting('wc_zipcode_order_settings_group', 'wc_zipcode_order_settings');
    }

    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if ('woocommerce_page_wc-zipcode-order-settings' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'wc-zipcode-order-admin',
            WC_ZIPCODE_ORDER_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            WC_ZIPCODE_ORDER_VERSION
        );

        wp_enqueue_script(
            'wc-zipcode-order-admin',
            WC_ZIPCODE_ORDER_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            WC_ZIPCODE_ORDER_VERSION,
            true
        );

        wp_localize_script('wc-zipcode-order-admin', 'wcZipcodeOrder', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wc_zipcode_order_nonce')
        ));
    }

    /**
     * Render admin page
     */
    public function render_admin_page() {
        $admin_page = new WC_ZipCode_Admin_Settings($this->settings);
        $admin_page->render();
    }

    /**
     * AJAX: Test validation
     */
    public function ajax_test_validation() {
        check_ajax_referer('wc_zipcode_order_nonce', 'nonce');

        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(array('message' => 'Unauthorized'));
        }

        $zipcode = isset($_POST['zipcode']) ? sanitize_text_field($_POST['zipcode']) : '';

        $validator = new WC_ZipCode_Validator($this->settings);
        $result = $validator->validate_and_sanitize($zipcode);

        if ($result) {
            wp_send_json_success(array(
                'message' => 'Código postal válido',
                'sanitized' => $result
            ));
        } else {
            wp_send_json_error(array(
                'message' => 'Código postal inválido',
                'errors' => $validator->get_errors()
            ));
        }
    }

    /**
     * AJAX: Clear logs
     */
    public function ajax_clear_logs() {
        check_ajax_referer('wc_zipcode_order_nonce', 'nonce');

        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error(array('message' => 'Unauthorized'));
        }

        WC_ZipCode_Logger::clear_logs();
        wp_send_json_success(array('message' => 'Logs eliminados correctamente'));
    }

    /**
     * Activation
     */
    public function activate() {
        // Create custom table for collision tracking
        global $wpdb;
        $table_name = $wpdb->prefix . 'wc_zipcode_order_numbers';

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            order_id bigint(20) NOT NULL,
            order_number varchar(50) NOT NULL,
            zipcode varchar(20) NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY order_number (order_number),
            KEY order_id (order_id),
            KEY zipcode (zipcode)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);

        // Set default options
        if (!get_option('wc_zipcode_order_settings')) {
            add_option('wc_zipcode_order_settings', array(
                'enabled' => 'yes',
                'fallback_mode' => 'sequential',
                'collision_handling' => 'suffix',
                'log_events' => 'yes'
            ));
        }

        WC_ZipCode_Logger::log('Plugin activated successfully');
    }

    /**
     * Deactivation
     */
    public function deactivate() {
        WC_ZipCode_Logger::log('Plugin deactivated');
    }

    /**
     * Get settings
     */
    public function get_settings() {
        return $this->settings;
    }
}

/**
 * Initialize plugin
 */
function wc_zipcode_order_number_init() {
    return WC_ZipCode_Order_Number::get_instance();
}

// Start the plugin
add_action('plugins_loaded', 'wc_zipcode_order_number_init');
