<?php
if (!defined('ABSPATH')) exit;

class Admin_Controller {

    public static function init() {
        add_action('admin_menu', [__CLASS__, 'add_menu']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin_scripts']);
        add_action('wp_ajax_get_performance_metrics', [__CLASS__, 'get_metrics']);
        add_action('wp_ajax_generate_metrics', [__CLASS__, 'generate_metrics']);
    }

    public static function add_menu() {
        add_menu_page('Performance Monitor', 'Performance Monitor', 'manage_options', 'wp-performance-monitor', [__CLASS__, 'render_dashboard'], 'dashicons-performance', 80);
    }

    public static function enqueue_admin_scripts($hook) {
        if ($hook !== 'toplevel_page_wp-performance-monitor') return;

        wp_enqueue_script('chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', [], null, true);
        wp_enqueue_script('wp-perf-dashboard', WPPM_URL . 'assets/js/wp-perf-dashboard.js', ['jquery', 'chart-js'], null, true);
        wp_localize_script('wp-perf-dashboard', 'WPPerfDashboard', [
            'ajax_url' => admin_url('admin-ajax.php')
        ]);

        wp_enqueue_style('wp-perf-css', WPPM_URL . 'assets/css/wp-performance-monitor.css');
    }

    public static function render_dashboard() {
        $pages = Performance_Model::get_pages();
        include WPPM_PATH . 'includes/views/admin-dashboard.php';
    }

    public static function get_metrics() {
        $page_url = esc_url_raw($_POST['page_url']);
        $metrics = Performance_Model::get_metrics($page_url);
        wp_send_json_success($metrics);
    }
    
    public static function generate_metrics() {
        $page_url = esc_url_raw($_POST['page_url']);

        // Simulate metrics generation (replace with real logic if needed)
        $data = [
            'page_url' => $page_url,
            'device' => 'desktop',
            'lcp' => rand(1000, 4000) / 1000, // 1-4 seconds
            'cls' => rand(5, 50) / 100,       // 0.05 - 0.5
            'fcp' => rand(500, 2000) / 1000,  // 0.5-2 seconds
            'ttfb' => rand(100, 500) / 1000,  // 0.1-0.5 seconds
            'timestamp' => current_time('mysql')
        ];

        Performance_Model::insert_metrics($data);
        wp_send_json_success('Metrics generated');
    }
}
