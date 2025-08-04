<?php 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Class Remove_To_Wishlist_Handler
 *
 * Handles the removal of products to the wishlist.
 */
class NPLA_Remove_From_Wishlist_Handler {

    function __construct() {
        add_action('wp_ajax_remove_from_wishlist', [$this,'npla_handle_remove_from_wishlist']);
        add_action('wp_ajax_nopriv_remove_from_wishlist', [$this,'npla_handle_remove_from_wishlist']);
    }
    function npla_handle_remove_from_wishlist() {

        if(!empty($_POST['wishlist_id'])) {
            $wishlist_id = intval($_POST['wishlist_id']);
        }
        $user_id = get_current_user_id();

        if ($user_id && $wishlist_id) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'wishlist';

            // Check cache for the wishlist item first
            $cache_key = "wishlist_item_{$user_id}_{$wishlist_id}";
            $wishlist_item = wp_cache_get($cache_key, 'wishlist');

            // If the item is in the cache, use the cached value
            if ($wishlist_item === false) {
                // Item not found in cache, fetch from database
                $wishlist_item = $wpdb->get_row($wpdb->prepare(
                    "SELECT * FROM {$wpdb->prefix}wishlist WHERE id = %d AND user_id = %d",
                    $wishlist_id,
                    $user_id
                ));
                if ($wishlist_item) {
                    // Cache the item for future reference
                    wp_cache_set($cache_key, $wishlist_item, 'wishlist', 30 * DAY_IN_SECONDS); // Cache for 1 hour
                }
            }

            // If the item exists, proceed with removal
            if ($wishlist_item) {
                // Perform the delete operation
                $deleted = $wpdb->delete($table_name, array('id' => $wishlist_id, 'user_id' => $user_id));

                if ($deleted) {
                    // Clear cache for this user's wishlist item
                    wp_cache_delete($cache_key, 'wishlist'); // Delete cached item

                    // Optionally clear other related caches like the user's full wishlist (if cached)
                    $user_cache_key = "wishlist_{$user_id}";
                    wp_cache_delete($user_cache_key, 'wishlist');

                    wp_send_json_success(array('message' => 'Product removed from wishlist', 'product_name' => get_the_title($product_id)));
                } else {
                    wp_send_json_error(array('message' => 'Failed to remove product from wishlist'));
                }
            } else {
                wp_send_json_error(array('message' => 'Product not found in wishlist'));
            }
        } else {
            wp_send_json_error(array('message' => 'Invalid request'));
        }
    }

}