<?php
/*
Plugin Name: Custom Product Review System
Description: Simple custom product review system Widgets: Review Form (CPR), Review (CPR) Basic admin approve/reject..
Version: 1.4
Author: Md Farhan Sadik
Text Domain: cpr
*/

if (!defined('ABSPATH')) exit;

define('CPR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CPR_PLUGIN_URL', plugin_dir_url(__FILE__));



// includes
require_once CPR_PLUGIN_DIR . 'inc/admin.php';
require_once CPR_PLUGIN_DIR . 'inc/db.php';
require_once CPR_PLUGIN_DIR . 'inc/display.php';
require_once CPR_PLUGIN_DIR . 'inc/admin.php';
require_once CPR_PLUGIN_DIR . 'inc/helper.php';

function register_custom_product_review_widget($widgets_manager){
    


require_once CPR_PLUGIN_DIR . 'widget/review-form.php';
require_once CPR_PLUGIN_DIR . 'widget/display-review.php';



$widgets_manager->register(new \Custom_Products_Review_Widget());
$widgets_manager->register(new \Custom_Products_Review_Display_Widget());

}


add_action('elementor/widgets/register', 'register_custom_product_review_widget');



function cpr_category_elementor_init()
{
    \Elementor\Plugin::instance()->elements_manager->add_category(
        'cpr_plugin',
        [
            'title'  => 'Custom Product Review',
            'icon' => 'font'
        ],
        5
    );
}
add_action('elementor/init', 'cpr_category_elementor_init');




add_action('admin_post_nopriv_cpr_submit_review', 'cpr_handle_submit');
add_action('admin_post_cpr_submit_review', 'cpr_handle_submit');

function cpr_handle_submit(){
    
    require_once CPR_PLUGIN_DIR . 'inc/form.php';
}




// enqueue assets
function cpr_enqueue_assets(){
    wp_enqueue_style('cpr-style', CPR_PLUGIN_URL . 'assets/styles.css');
    wp_enqueue_script('cpr-script', CPR_PLUGIN_URL . 'assets/scripts.js', array('jquery'), null, true);
    wp_localize_script('cpr-script', 'cpr_vars', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('cpr_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'cpr_enqueue_assets');

// Activation hook (create table)
register_activation_hook(__FILE__, 'cpr_activate');
register_uninstall_hook(__FILE__, 'cpr_uninstall');