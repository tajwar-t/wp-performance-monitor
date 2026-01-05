<?php
if (!defined('ABSPATH')) exit;

class Frontend_Controller {

    public static function init() {
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_scripts']);
        add_action('wp_ajax_save_performance_metrics', [__CLASS__, 'save_metrics']);
        add_action('wp_ajax_nopriv_save_performance_metrics', [__CLASS__, 'save_metrics']);
    }

    public static function enqueue_scripts() {
        // Normal frontend metrics JS for users (optional)
        wp_enqueue_script('wp-performance-monitor', WPPM_URL . 'assets/js/wp-performance-monitor.js', ['jquery'], null, true);

        // --- Only enqueue Web Vitals JS when iframe is loading page ---
        if (isset($_GET['wp_perf_monitor'])) {
            wp_enqueue_script('web-vitals', 'https://unpkg.com/web-vitals@3/dist/web-vitals.iife.js', [], null, true);
            wp_enqueue_script('wp-performance-monitor-iframe', WPPM_URL . 'assets/js/wp-perf-iframe.js', ['web-vitals'], null, true);
        }

        // Localize script for AJAX if needed
        wp_localize_script('wp-performance-monitor', 'WPPerfMonitor', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'device' => wp_is_mobile() ? 'mobile' : 'desktop'
        ]);
    }


    public static function save_metrics() {
        $data = [
            'page_url' => esc_url_raw($_POST['page_url']),
            'device' => sanitize_text_field($_POST['device']),
            'lcp' => floatval($_POST['lcp']),
            'cls' => floatval($_POST['cls']),
            'fcp' => floatval($_POST['fcp']),
            'ttfb' => floatval($_POST['ttfb']),
            'timestamp' => current_time('mysql')
        ];

        Performance_Model::insert_metrics($data);
        wp_send_json_success('Metrics saved');
    }
}
