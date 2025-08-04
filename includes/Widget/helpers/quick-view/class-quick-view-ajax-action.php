<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NTPLA_Quick_View_Ajax_Action
 *
 * This class is responsible for generating the quick view modal content via AJAX.
 */
class NTPLA_Quick_View_Ajax_Action extends NTPLA_Quick_View_Modal_Content {
    public function __construct() {
        add_action( 'wp_ajax_nopriv_quick_view', [$this, 'load_quick_view_content'] );
        add_action( 'wp_ajax_quick_view', [$this, 'load_quick_view_content'] );
    }
    function load_quick_view_content() {
        if (isset($_POST['product_id'])) {
            $product_id = intval($_POST['product_id']);
            $product = wc_get_product($product_id);
            
            if ($product) {
                ob_start();
                // $this->load_content($product);
                wc_get_template('quick-view-content.php', array('product' => $product), '', plugin_dir_path(__FILE__) . 'templates/');
                $content = ob_get_clean();
                if (empty($content)) {
                    echo 'Error: No content generated.';
                } else {
                    echo $content;
                }
            } else {
                echo 'Error: Product not found. Product ID: ' . esc_attr($product_id);
            }
        } else {
            echo 'Error: Invalid product ID.';
        }
        wp_die();
    }
}