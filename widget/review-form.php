<?php

class Custom_Products_Review_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'cpr_plugin';
    }

    public function get_title() {
        return esc_html__('Reviews Form (CPR)', 'cpr_plugin');
    }

    public function get_icon() {
        return 'eicon-ehp-forms';
    }

    public function get_categories() {
        return ['cpr_plugin'];
    }

    protected function register_controls() {
        // no options yet
    }

    protected function render() {

        if (!defined('ABSPATH')) exit;

        if(!is_singular()) {
            echo '<p>Please open a single product page to leave a review.</p>';
            return;
        }

        // Load the form template
        require CPR_PLUGIN_DIR . 'templates/form-template.php';
    }
}
