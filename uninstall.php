<?php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;

global $wpdb;
$table = $wpdb->prefix . 'site_performance';
$wpdb->query("DROP TABLE IF EXISTS $table");
