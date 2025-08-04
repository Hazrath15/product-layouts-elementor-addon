<?php 
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Add_To_Wishlist
 *
 * This class handles the wishlist button functionality.
 * It includes methods for rendering the button, handling AJAX requests,
 */
class NPLA_Add_To_Wishlist {

    use Add_To_Wishlist_Handler;
    use Check_Wishlist_Table_Helper_Trait;
    
    public function __construct() {
        add_action('wp_ajax_add_to_wishlist', [$this, 'npla_handle_add_to_wishlist']);
        add_action('wp_ajax_nopriv_add_to_wishlist', [$this, 'npla_handle_add_to_wishlist']);
    }

    public function npla_handle_add_to_wishlist() {
        if(!empty($_POST['product_id'])) {
            $product_id = intval($_POST['product_id']);
        }
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        $user_id = get_current_user_id();

        if ($product_id) {
            // Check if the user is logged in
            if ($user_id) {
                global $wpdb;
                $table_name = $wpdb->prefix . 'wishlist';

                // Check if the product is already in the wishlist
                $exists = $this->npla_is_product_in_wishlist($user_id, $product_id);

                if ($exists) {
                    wp_send_json_error(array('message' => 'Product is already in the wishlist'));
                } else {
                    if ($this->npla_add_to_wishlist($user_id, $product_id, $quantity)) {
                        wp_send_json_success(array('message' => 'Product added to wishlist', 'product_name' => get_the_title($product_id)));
                    } else {
                        wp_send_json_error(array('message' => 'Failed to add to wishlist'));
                    }
                }
            } else {
                // Non-logged-in user: handle with localStorage (JS-side storage)
                wp_send_json_success(array('message' => 'Product added to guest wishlist', 'is_guest' => true, 'product_name' => get_the_title($product_id)));
            }
        } else {
            wp_send_json_error(array('message' => 'Failed to add to wishlist'));
        }
    }
}