<?php
if (!defined('ABSPATH')) exit;

class Performance_Model {

    public static $table;

    public static function init() {
        global $wpdb;
        self::$table = $wpdb->prefix . 'site_performance';
    }

    public static function create_table() {
        global $wpdb;
        self::init();

        $charset_collate = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE " . self::$table . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            page_url VARCHAR(255) NOT NULL,
            device VARCHAR(20) DEFAULT 'desktop',
            lcp FLOAT DEFAULT 0,
            cls FLOAT DEFAULT 0,
            fcp FLOAT DEFAULT 0,
            ttfb FLOAT DEFAULT 0,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY(id)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    public static function insert_metrics($data) {
        global $wpdb;
        self::init();
        $wpdb->insert(self::$table, $data);
    }

    public static function get_metrics($page_url) {
        global $wpdb;
        self::init();
        return $wpdb->get_results($wpdb->prepare("SELECT * FROM " . self::$table . " WHERE page_url=%s ORDER BY timestamp ASC", $page_url));
    }

    public static function get_pages() {
        global $wpdb;
        self::init();

        // Get URLs that already have metrics
        $metrics_pages = $wpdb->get_results("SELECT DISTINCT page_url FROM " . self::$table, ARRAY_A);
        $metrics_urls = wp_list_pluck($metrics_pages, 'page_url');

        // Get all published pages/posts
        $all_posts = get_posts([
            'post_type' => ['post', 'page'],
            'post_status' => 'publish',
            'numberposts' => -1
        ]);

        $urls = [];
        foreach($all_posts as $p) {
            $url = get_permalink($p->ID);
            if(!in_array($url, $urls)) $urls[] = $url;
        }

        // Merge metrics URLs with site URLs
        $urls = array_unique(array_merge($urls, $metrics_urls));
        sort($urls);

        // Return as objects to keep old code compatible
        $result = [];
        foreach($urls as $u) $result[] = (object)['page_url' => $u];

        return $result;
    }

}
