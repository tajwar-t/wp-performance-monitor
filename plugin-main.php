<?php
/*
Plugin Name: WP Performance Monitor
Description: Monitors website Core Web Vitals like LCP, CLS, FCP, and TTFB.
Version: 1.0
Author: Tajwar
*/

if (!defined('ABSPATH')) exit;

// Define plugin paths
define('WPPM_PATH', plugin_dir_path(__FILE__));
define('WPPM_URL', plugin_dir_url(__FILE__));

// Include necessary files
require_once WPPM_PATH . 'includes/models/class-performance-model.php';
require_once WPPM_PATH . 'includes/controllers/class-frontend-controller.php';
require_once WPPM_PATH . 'includes/controllers/class-admin-controller.php';
//require_once WPPM_PATH . 'includes/controllers/class-performance-controller.php';
require_once plugin_dir_path(__FILE__) . 'includes/controllers/class-performance-controller.php';
// --- AJAX Handler for saving metrics ---
add_action('wp_ajax_save_performance_metrics', function(){
    global $wpdb;
    $table = $wpdb->prefix . 'wp_perf_metrics';

    $page_url = sanitize_text_field($_POST['page_url']);
    $fcp      = floatval($_POST['fcp']);
    $lcp      = floatval($_POST['lcp']);
    $cls      = floatval($_POST['cls']);
    $ttfb     = floatval($_POST['ttfb']);

    $wpdb->insert($table, [
        'page_url'   => $page_url,
        'fcp'        => $fcp,
        'lcp'        => $lcp,
        'cls'        => $cls,
        'ttfb'       => $ttfb,
        'created_at' => current_time('mysql')
    ]);

    wp_send_json_success();
});

// Activation hook
register_activation_hook(__FILE__, ['Performance_Model', 'create_table']);

// Initialize controllers
Frontend_Controller::init();
Admin_Controller::init();
//Performance_Controller::init();