<?php
if (!defined('ABSPATH')) exit;

function cpr_activate(){
    global $wpdb;
    $table = $wpdb->prefix . 'custom_reviews';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE {$table} (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        product_id bigint(20) NOT NULL,
        name varchar(191) DEFAULT '' NOT NULL,
        email varchar(191) DEFAULT '' NOT NULL,
        age_range varchar(50) DEFAULT '' NOT NULL,
        review_title varchar(255) DEFAULT '' NOT NULL,
        review_text text NOT NULL,
        rating tinyint(1) DEFAULT 0 NOT NULL,
        file varchar(255) DEFAULT '' NOT NULL,
        verified tinyint(1) DEFAULT 0 NOT NULL,
        status varchar(20) DEFAULT 'pending' NOT NULL,
        date datetime DEFAULT '0000-00-00 00:00:00' NOT NULL,
        PRIMARY KEY  (id)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}
