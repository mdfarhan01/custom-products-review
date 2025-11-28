<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;
$table = $wpdb->prefix . 'custom_reviews';
$wpdb->query("DROP TABLE IF EXISTS {$table}");
