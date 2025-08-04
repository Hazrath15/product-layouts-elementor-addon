<?php 
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Add_To_Compare
 *
 * This class handles the compare button functionality.
 * It includes methods for rendering the button, handling AJAX requests,
 */
class NPLA_Add_To_Compare {

    public function __construct() {
        add_action('wp_ajax_npla_compare_product', array($this, 'npla_ajax_compare_product'));
        add_action('wp_ajax_nopriv_npla_compare_product', array($this, 'npla_ajax_compare_product'));
    }
    function npla_ajax_compare_product() {
        if (!empty($_POST['product_id'])) {
            $product_id = intval($_POST['product_id']);
        }

        $compare_list = isset($_COOKIE['npla_compare_list']) 
            ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['npla_compare_list'])), true) 
            : array();

        if (in_array($product_id, $compare_list)) {
            wp_send_json_error(array('message' => 'This product is already in your compare list.'));
        } else {
            $compare_list[] = $product_id;
            if (count($compare_list) > 3) {
                array_shift($compare_list);
            }
            
            setcookie('npla_compare_list', wp_json_encode($compare_list), time() + (86400 * 30), '/');

            $remaining_count = 3 - count($compare_list);

            wp_send_json_success(array(
                'compare_list' => $compare_list,
                'product_name' => get_the_title($product_id),
                'compare_count' => count($compare_list),
                'remaining_slots' => $remaining_count
            ));
        }
    }

}