<?php
class Performance_Controller {

    public function __construct(){
        add_action('wp_ajax_save_performance_metrics', [$this,'save_metrics']);
        add_action('wp_ajax_get_performance_metrics', [$this,'get_metrics']);
    }

    public function save_metrics(){
        global $wpdb;
        $table = $wpdb->prefix.'wp_perf_metrics';

        $page_url = sanitize_text_field($_POST['page_url']);
        $fcp      = floatval($_POST['fcp']);
        $lcp      = floatval($_POST['lcp']);
        $cls      = floatval($_POST['cls']);
        $ttfb     = floatval($_POST['ttfb']);

        $wpdb->insert($table,[
            'page_url' => $page_url,
            'fcp' => $fcp,
            'lcp' => $lcp,
            'cls' => $cls,
            'ttfb' => $ttfb,
            'created_at' => current_time('mysql')
        ]);

        wp_send_json_success();
    }

    public function get_metrics(){
        global $wpdb;
        $table = $wpdb->prefix.'wp_perf_metrics';
        $page_url = sanitize_text_field($_POST['page_url']);

        $results = $wpdb->get_results($wpdb->prepare("SELECT * FROM $table WHERE page_url=%s ORDER BY id ASC",$page_url), ARRAY_A);
        wp_send_json_success($results);
    }
}
new Performance_Controller();
