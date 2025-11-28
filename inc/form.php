<?php
   if(!isset($_POST['_cpr_nonce']) || !wp_verify_nonce($_POST['_cpr_nonce'], 'cpr_submit')) {
        wp_die('Invalid submission');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'custom_reviews';

    $product_id = isset($_POST['cpr_product_id']) ? intval($_POST['cpr_product_id']) : 0;
    $name = isset($_POST['cpr_name']) ? sanitize_text_field($_POST['cpr_name']) : '';
    $email = isset($_POST['cpr_email']) ? sanitize_email($_POST['cpr_email']) : '';
    $age = isset($_POST['cpr_age']) ? sanitize_text_field($_POST['cpr_age']) : '';
    $title = isset($_POST['cpr_title']) ? sanitize_text_field($_POST['cpr_title']) : '';
    $text = isset($_POST['cpr_text']) ? sanitize_textarea_field($_POST['cpr_text']) : '';
    $rating = isset($_POST['cpr_rating']) ? intval($_POST['cpr_rating']) : 0;

    // basic validation
    if(empty($name) || empty($email) || empty($text) || $rating < 1){
        wp_safe_redirect(wp_get_referer() . '#cpr-error');
        exit;
    }

    // handle file upload
    $file_path = '';
    if(!empty($_FILES['cpr_file']['name'])){
        require_once ABSPATH . 'wp-admin/includes/file.php';
        $uploaded = wp_handle_upload($_FILES['cpr_file'], array('test_form'=>false));
        if(isset($uploaded['file'])){
            $file_path = $uploaded['url'];
        }
    }

    $wpdb->insert($table, array(
        'product_id' => $product_id,
        'name' => $name,
        'email' => $email,
        'age_range' => $age,
        'review_title' => $title,
        'review_text' => $text,
        'rating' => $rating,
        'file' => $file_path,
        'verified' => 0,
        'status' => 'pending',
        'date' => current_time('mysql')
    ), array(
        '%d','%s','%s','%s','%s','%s','%d','%s','%d','%s','%s'
    ));

    wp_safe_redirect(wp_get_referer() );
    exit;