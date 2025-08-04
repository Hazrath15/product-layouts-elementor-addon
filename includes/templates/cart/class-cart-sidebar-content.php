<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Cart_Sidebar_Content
 *
 */
class NPLA_Cart_Sidebar_Content {

    public function __construct() {
        add_action('wp_ajax_wpc_get_cart_contents', [$this, 'npla_ajax_get_cart_contents']);
        add_action('wp_ajax_nopriv_wpc_get_cart_contents', [$this, 'npla_ajax_get_cart_contents']);
    }
    function npla_ajax_get_cart_contents() {
        ob_start();
        woocommerce_mini_cart();
        $mini_cart = ob_get_clean();
        wp_send_json_success($mini_cart);
        wp_die();
    }
    
}