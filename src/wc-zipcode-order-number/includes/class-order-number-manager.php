<?php
/**
 * Order Number Manager Class
 *
 * Handles generation and collision management of order numbers
 */

if (!defined('ABSPATH')) {
    exit;
}

class WC_ZipCode_Order_Number_Manager {

    private $settings;
    private $table_name;

    /**
     * Constructor
     */
    public function __construct($settings) {
        global $wpdb;
        $this->settings = $settings;
        $this->table_name = $wpdb->prefix . 'wc_zipcode_order_numbers';
    }

    /**
     * Generate order number from zipcode
     */
    public function generate_order_number($zipcode, $order_id = null) {
        $order_number = $zipcode;

        // Add prefix if configured
        if (!empty($this->settings['prefix'])) {
            $order_number = $this->settings['prefix'] . $order_number;
        }

        // Add suffix if configured
        if (!empty($this->settings['suffix'])) {
            $order_number .= $this->settings['suffix'];
        }

        // Ensure uniqueness for initial generation
        $order_number = $this->ensure_valid_format($order_number);

        return $order_number;
    }

    /**
     * Check if order number already exists (collision)
     */
    public function check_collision($order_number, $current_order_id) {
        global $wpdb;

        // Check in custom table
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT order_id FROM {$this->table_name} WHERE order_number = %s AND order_id != %d",
            $order_number,
            $current_order_id
        ));

        if ($existing) {
            return true;
        }

        // Also check in post meta as backup
        $existing_meta = $wpdb->get_var($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta}
            WHERE meta_key = '_zipcode_order_number'
            AND meta_value = %s
            AND post_id != %d
            LIMIT 1",
            $order_number,
            $current_order_id
        ));

        return !empty($existing_meta);
    }

    /**
     * Handle collision based on configured strategy
     */
    public function handle_collision($order_number, $order_id, $original_zipcode) {
        $strategy = $this->settings['collision_handling'];

        switch ($strategy) {
            case 'suffix':
                return $this->add_unique_suffix($order_number, $order_id);

            case 'reject':
                throw new Exception("Número de pedido duplicado: {$order_number}");

            case 'skip':
                // Use fallback mechanism
                return $this->generate_fallback_number($order_id);

            default:
                return $this->add_unique_suffix($order_number, $order_id);
        }
    }

    /**
     * Add unique suffix to avoid collision
     */
    private function add_unique_suffix($base_number, $order_id) {
        $counter = 1;
        $new_number = $base_number;

        // Try adding incremental suffix
        while ($this->check_collision($new_number, $order_id) && $counter < 1000) {
            $new_number = $base_number . '-' . str_pad($counter, 2, '0', STR_PAD_LEFT);
            $counter++;
        }

        if ($counter >= 1000) {
            // If we've tried 1000 times, use timestamp instead
            $new_number = $base_number . '-' . substr(time(), -6);
        }

        return $new_number;
    }

    /**
     * Generate fallback number when zipcode is invalid or collision can't be resolved
     */
    public function generate_fallback_number($order_id) {
        $mode = $this->settings['fallback_mode'];

        switch ($mode) {
            case 'sequential':
                return $this->generate_sequential_number($order_id);

            case 'timestamp':
                return $this->generate_timestamp_number($order_id);

            case 'hash':
                return $this->generate_hash_number($order_id);

            default:
                return $this->generate_sequential_number($order_id);
        }
    }

    /**
     * Generate sequential fallback number
     */
    private function generate_sequential_number($order_id) {
        global $wpdb;

        // Get the highest existing sequential number
        $last_number = $wpdb->get_var(
            "SELECT order_number FROM {$this->table_name}
            WHERE order_number REGEXP '^FB[0-9]+$'
            ORDER BY CAST(SUBSTRING(order_number, 3) AS UNSIGNED) DESC
            LIMIT 1"
        );

        if ($last_number) {
            $last_seq = intval(substr($last_number, 2));
            $new_seq = $last_seq + 1;
        } else {
            $new_seq = 1000; // Start from 1000
        }

        return 'FB' . str_pad($new_seq, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate timestamp-based fallback number
     */
    private function generate_timestamp_number($order_id) {
        $timestamp = time();
        $micro = substr(microtime(), 2, 6);
        return 'TS' . $timestamp . $micro;
    }

    /**
     * Generate hash-based fallback number
     */
    private function generate_hash_number($order_id) {
        $hash = substr(md5($order_id . time() . wp_rand()), 0, 8);
        return 'HS' . strtoupper($hash);
    }

    /**
     * Ensure order number has valid format
     */
    private function ensure_valid_format($order_number) {
        // Remove invalid characters
        $order_number = preg_replace('/[^A-Z0-9-_]/', '', strtoupper($order_number));

        // Ensure minimum length
        if (strlen($order_number) < 3) {
            $order_number = str_pad($order_number, 3, '0', STR_PAD_LEFT);
        }

        // Ensure maximum length
        if (strlen($order_number) > 20) {
            $order_number = substr($order_number, 0, 20);
        }

        return $order_number;
    }

    /**
     * Save order number to tracking table
     */
    public function save_order_number($order_id, $order_number, $zipcode) {
        global $wpdb;

        // Delete any existing entry for this order
        $wpdb->delete(
            $this->table_name,
            array('order_id' => $order_id),
            array('%d')
        );

        // Insert new entry
        $result = $wpdb->insert(
            $this->table_name,
            array(
                'order_id' => $order_id,
                'order_number' => $order_number,
                'zipcode' => $zipcode,
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s')
        );

        if ($result === false) {
            WC_ZipCode_Logger::log("Failed to save order number to database: " . $wpdb->last_error, 'error');
            return false;
        }

        return true;
    }

    /**
     * Get order by custom order number
     */
    public function get_order_by_number($order_number) {
        global $wpdb;

        $order_id = $wpdb->get_var($wpdb->prepare(
            "SELECT order_id FROM {$this->table_name} WHERE order_number = %s",
            $order_number
        ));

        if ($order_id) {
            return wc_get_order($order_id);
        }

        return null;
    }

    /**
     * Get statistics
     */
    public function get_statistics() {
        global $wpdb;

        $total = $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name}");

        $fallback_count = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$wpdb->postmeta}
            WHERE meta_key = '_zipcode_fallback_used' AND meta_value = 'yes'"
        );

        $collision_count = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$this->table_name}
            WHERE order_number LIKE '%-0%' OR order_number LIKE 'FB%'"
        );

        $zipcode_distribution = $wpdb->get_results(
            "SELECT zipcode, COUNT(*) as count
            FROM {$this->table_name}
            GROUP BY zipcode
            ORDER BY count DESC
            LIMIT 10",
            ARRAY_A
        );

        return array(
            'total_orders' => intval($total),
            'fallback_used' => intval($fallback_count),
            'collisions_handled' => intval($collision_count),
            'top_zipcodes' => $zipcode_distribution
        );
    }

    /**
     * Clean old entries (optional maintenance)
     */
    public function cleanup_old_entries($days = 90) {
        global $wpdb;

        $date_threshold = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        $deleted = $wpdb->query($wpdb->prepare(
            "DELETE FROM {$this->table_name} WHERE created_at < %s",
            $date_threshold
        ));

        WC_ZipCode_Logger::log("Cleaned up {$deleted} old entries older than {$days} days");

        return $deleted;
    }
}
