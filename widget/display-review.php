<?php
if (!defined('ABSPATH')) exit;

class Custom_Products_Review_Display_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cpr_reviews_display';
    }

    public function get_title() {
        return esc_html__('Reviews(CPR)', 'cpr_plugin');
    }

    public function get_icon() {
        return 'eicon-review';
    }

    public function get_categories() {
        return ['cpr_plugin'];
    }

    protected function register_controls() {}

    protected function render() {
        if (!defined('ABSPATH')) exit;

        global $wpdb;
        $table = $wpdb->prefix . 'custom_reviews';
        $product_id = get_the_ID();

        // ===== Base Query ===== //
        $query = "SELECT * FROM {$table} WHERE product_id = %d AND status='approved'";
        $params = [$product_id];

        // Rating filter
        if (!empty($_GET['cpr_rating'])) {
            $query .= " AND rating = %d";
            $params[] = intval($_GET['cpr_rating']);
        }

        // Age filter
        if (!empty($_GET['cpr_age'])) {
            $query .= " AND age_range = %s";
            $params[] = sanitize_text_field($_GET['cpr_age']);
        }

        // Search filter
        if (!empty($_GET['cpr_search'])) {
            $search = '%' . $wpdb->esc_like($_GET['cpr_search']) . '%';
            $query .= " AND (review_title LIKE %s OR review_text LIKE %s)";
            $params[] = $search;
            $params[] = $search;
        }

        // Final query
        $results = $wpdb->get_results($wpdb->prepare($query . " ORDER BY date DESC", $params));

        // Load layout
        include CPR_PLUGIN_DIR . 'templates/review-template.php';
    }
}
