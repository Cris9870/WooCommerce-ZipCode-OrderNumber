<?php
/**
 * ZipCode Validator Class
 *
 * Handles validation and sanitization of postal codes
 */

if (!defined('ABSPATH')) {
    exit;
}

class WC_ZipCode_Validator {

    private $settings;
    private $errors = array();

    /**
     * Constructor
     */
    public function __construct($settings) {
        $this->settings = $settings;
    }

    /**
     * Validate and sanitize zipcode
     */
    public function validate_and_sanitize($zipcode) {
        $this->errors = array();

        if (empty($zipcode)) {
            $this->errors[] = 'Código postal vacío';
            return false;
        }

        // Remove whitespace and common separators
        $zipcode = trim($zipcode);
        $zipcode = str_replace(array(' ', '-', '_'), '', $zipcode);

        // Check if alphanumeric is allowed
        if ($this->settings['allow_alphanumeric'] === 'yes') {
            $zipcode = preg_replace('/[^a-zA-Z0-9]/', '', $zipcode);
        } else {
            $zipcode = preg_replace('/[^0-9]/', '', $zipcode);
        }

        // Check length constraints
        $min_length = intval($this->settings['min_length']);
        $max_length = intval($this->settings['max_length']);

        if (strlen($zipcode) < $min_length) {
            $this->errors[] = sprintf('Código postal muy corto (mínimo %d caracteres)', $min_length);
            return false;
        }

        if (strlen($zipcode) > $max_length) {
            // Truncate if too long
            $zipcode = substr($zipcode, 0, $max_length);
        }

        // Validate by country format if needed
        $validated = $this->validate_by_country_format($zipcode);

        if (!$validated) {
            // If country validation fails but basic validation passed, use basic validation
            $validated = $zipcode;
        }

        return $validated;
    }

    /**
     * Validate by country-specific format
     */
    private function validate_by_country_format($zipcode) {
        // Get WooCommerce default country
        $default_country = get_option('woocommerce_default_country');
        $country_code = substr($default_country, 0, 2);

        // Country-specific patterns
        $patterns = array(
            'ES' => '/^(?:0[1-9]|[1-4]\d|5[0-2])\d{3}$/', // España: 5 dígitos
            'US' => '/^\d{5}(-\d{4})?$/', // USA: 5 o 9 dígitos
            'GB' => '/^[A-Z]{1,2}\d{1,2}[A-Z]?\s?\d[A-Z]{2}$/i', // UK
            'FR' => '/^\d{5}$/', // Francia: 5 dígitos
            'DE' => '/^\d{5}$/', // Alemania: 5 dígitos
            'IT' => '/^\d{5}$/', // Italia: 5 dígitos
            'CA' => '/^[A-Z]\d[A-Z]\s?\d[A-Z]\d$/i', // Canadá
            'MX' => '/^\d{5}$/', // México: 5 dígitos
            'AR' => '/^[A-Z]?\d{4}$/', // Argentina: 4 dígitos, opcional letra
            'BR' => '/^\d{5}-?\d{3}$/', // Brasil: 8 dígitos
            'CL' => '/^\d{7}$/', // Chile: 7 dígitos
            'CO' => '/^\d{6}$/', // Colombia: 6 dígitos
            'PE' => '/^\d{5}$/', // Perú: 5 dígitos
        );

        if (isset($patterns[$country_code])) {
            if (preg_match($patterns[$country_code], $zipcode)) {
                return $zipcode;
            } else {
                // Try to normalize common formats
                return $this->normalize_zipcode($zipcode, $country_code);
            }
        }

        // Default: accept if passes basic validation
        return $zipcode;
    }

    /**
     * Normalize zipcode based on country
     */
    private function normalize_zipcode($zipcode, $country_code) {
        switch ($country_code) {
            case 'ES':
                // Ensure 5 digits, pad with zeros if needed
                return str_pad($zipcode, 5, '0', STR_PAD_LEFT);

            case 'US':
                // Remove dash from ZIP+4
                return str_replace('-', '', $zipcode);

            case 'GB':
                // Remove spaces from UK postcodes
                return strtoupper(str_replace(' ', '', $zipcode));

            case 'CA':
                // Normalize Canadian postal codes
                $zipcode = strtoupper(str_replace(' ', '', $zipcode));
                if (strlen($zipcode) === 6) {
                    return substr($zipcode, 0, 3) . substr($zipcode, 3, 3);
                }
                return $zipcode;

            case 'BR':
                // Remove dash from Brazilian CEP
                return str_replace('-', '', $zipcode);

            default:
                return $zipcode;
        }
    }

    /**
     * Check if zipcode is numeric only
     */
    public function is_numeric_only($zipcode) {
        return ctype_digit($zipcode);
    }

    /**
     * Get validation errors
     */
    public function get_errors() {
        return $this->errors;
    }

    /**
     * Sanitize for use as order number
     */
    public function sanitize_for_order_number($zipcode) {
        // Convert to uppercase for consistency
        $zipcode = strtoupper($zipcode);

        // Remove any remaining special characters
        $zipcode = preg_replace('/[^A-Z0-9]/', '', $zipcode);

        return $zipcode;
    }

    /**
     * Validate order number format
     */
    public function validate_order_number($order_number) {
        // Check if it's a valid order number format
        if (empty($order_number)) {
            return false;
        }

        // Check length
        if (strlen($order_number) < 3 || strlen($order_number) > 20) {
            return false;
        }

        // Check for valid characters
        if (!preg_match('/^[A-Z0-9-_]+$/i', $order_number)) {
            return false;
        }

        return true;
    }
}
