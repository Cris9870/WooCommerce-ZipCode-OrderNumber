<?php
/**
 * Logger Class
 *
 * Handles logging for debugging and monitoring
 */

if (!defined('ABSPATH')) {
    exit;
}

class WC_ZipCode_Logger {

    private static $log_file = null;

    /**
     * Initialize logger
     */
    private static function init() {
        if (self::$log_file === null) {
            $upload_dir = wp_upload_dir();
            $log_dir = $upload_dir['basedir'] . '/wc-zipcode-logs';

            if (!file_exists($log_dir)) {
                wp_mkdir_p($log_dir);
            }

            self::$log_file = $log_dir . '/zipcode-orders-' . date('Y-m-d') . '.log';
        }
    }

    /**
     * Log a message
     */
    public static function log($message, $level = 'info') {
        $settings = get_option('wc_zipcode_order_settings', array());

        // Check if logging is enabled
        if (!isset($settings['log_events']) || $settings['log_events'] !== 'yes') {
            return;
        }

        self::init();

        $timestamp = date('Y-m-d H:i:s');
        $log_entry = "[{$timestamp}] [{$level}] {$message}" . PHP_EOL;

        // Write to file
        error_log($log_entry, 3, self::$log_file);

        // Also log to WooCommerce logger if available
        if (function_exists('wc_get_logger')) {
            $logger = wc_get_logger();
            $context = array('source' => 'wc-zipcode-order-number');

            switch ($level) {
                case 'error':
                    $logger->error($message, $context);
                    break;
                case 'warning':
                    $logger->warning($message, $context);
                    break;
                case 'debug':
                    $logger->debug($message, $context);
                    break;
                default:
                    $logger->info($message, $context);
            }
        }

        // Debug mode: also log to PHP error log
        if (isset($settings['debug_mode']) && $settings['debug_mode'] === 'yes') {
            error_log("WC ZipCode Order: [{$level}] {$message}");
        }
    }

    /**
     * Get recent log entries
     */
    public static function get_recent_logs($lines = 100) {
        self::init();

        if (!file_exists(self::$log_file)) {
            return array();
        }

        $file = new SplFileObject(self::$log_file, 'r');
        $file->seek(PHP_INT_MAX);
        $total_lines = $file->key() + 1;

        $start_line = max(0, $total_lines - $lines);

        $logs = array();
        $file->seek($start_line);

        while (!$file->eof()) {
            $line = trim($file->fgets());
            if (!empty($line)) {
                $logs[] = $line;
            }
        }

        return array_reverse($logs);
    }

    /**
     * Clear all logs
     */
    public static function clear_logs() {
        $upload_dir = wp_upload_dir();
        $log_dir = $upload_dir['basedir'] . '/wc-zipcode-logs';

        if (!file_exists($log_dir)) {
            return;
        }

        $files = glob($log_dir . '/*.log');

        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        self::log('All logs cleared');
    }

    /**
     * Get log file path
     */
    public static function get_log_file_path() {
        self::init();
        return self::$log_file;
    }

    /**
     * Get all log files
     */
    public static function get_log_files() {
        $upload_dir = wp_upload_dir();
        $log_dir = $upload_dir['basedir'] . '/wc-zipcode-logs';

        if (!file_exists($log_dir)) {
            return array();
        }

        $files = glob($log_dir . '/*.log');
        $log_files = array();

        foreach ($files as $file) {
            $log_files[] = array(
                'filename' => basename($file),
                'path' => $file,
                'size' => filesize($file),
                'modified' => filemtime($file)
            );
        }

        // Sort by modification time, newest first
        usort($log_files, function($a, $b) {
            return $b['modified'] - $a['modified'];
        });

        return $log_files;
    }

    /**
     * Download log file
     */
    public static function download_log_file($filename) {
        $upload_dir = wp_upload_dir();
        $log_dir = $upload_dir['basedir'] . '/wc-zipcode-logs';
        $file_path = $log_dir . '/' . sanitize_file_name($filename);

        if (!file_exists($file_path)) {
            return false;
        }

        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . basename($file_path) . '"');
        header('Content-Length: ' . filesize($file_path));

        readfile($file_path);
        exit;
    }

    /**
     * Get log statistics
     */
    public static function get_log_statistics() {
        self::init();

        if (!file_exists(self::$log_file)) {
            return array(
                'total_entries' => 0,
                'errors' => 0,
                'warnings' => 0,
                'info' => 0
            );
        }

        $content = file_get_contents(self::$log_file);
        $lines = explode(PHP_EOL, $content);

        $stats = array(
            'total_entries' => 0,
            'errors' => 0,
            'warnings' => 0,
            'info' => 0,
            'debug' => 0
        );

        foreach ($lines as $line) {
            if (empty($line)) {
                continue;
            }

            $stats['total_entries']++;

            if (strpos($line, '[error]') !== false) {
                $stats['errors']++;
            } elseif (strpos($line, '[warning]') !== false) {
                $stats['warnings']++;
            } elseif (strpos($line, '[debug]') !== false) {
                $stats['debug']++;
            } else {
                $stats['info']++;
            }
        }

        return $stats;
    }
}
