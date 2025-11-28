<?php
if (!defined('ABSPATH')) exit;

function cpr_reviews_shortcode($atts){
    if(!is_singular()) return '<p>No reviews available.</p>';
    
    global $wpdb;
    $product_id = get_the_ID();
    $table = $wpdb->prefix . 'custom_reviews';

    // Base where
    $where = "WHERE product_id = %d AND status = 'approved'";
    $params = array($product_id);

    // Search Filter
    if(isset($_GET['cpr_search']) && !empty($_GET['cpr_search'])){
        $search = '%' . $wpdb->esc_like($_GET['cpr_search']) . '%';
        $where .= " AND (review_title LIKE %s OR review_text LIKE %s)";
        $params[] = $search;
        $params[] = $search;
    }

    // Rating Filter
    if(isset($_GET['cpr_rating']) && !empty($_GET['cpr_rating'])){
        $where .= " AND rating = %d";
        $params[] = intval($_GET['cpr_rating']);
    }

    // Age Filter
    if(isset($_GET['cpr_age']) && !empty($_GET['cpr_age'])){
        $where .= " AND age_range = %s";
        $params[] = sanitize_text_field($_GET['cpr_age']);
    }

    // Prepare final query
    $query = $wpdb->prepare("SELECT * FROM {$table} {$where} ORDER BY date DESC", $params);
    $results = $wpdb->get_results($query);

    ob_start();
    require CPR_PLUGIN_DIR . 'templates/review-template.php';
    return ob_get_clean();
    
}
add_shortcode('cpr_reviews', 'cpr_reviews_shortcode');
