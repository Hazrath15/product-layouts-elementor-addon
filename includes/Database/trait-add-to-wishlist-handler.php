<?php 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Trait Add_To_Wishlist_Handler
 *
 * Handles the addition of products to the wishlist in database table.
 */
trait Add_To_Wishlist_Handler {
    public function npla_add_to_wishlist($user_id, $product_id, $quantity) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wishlist';

        // Insert the product into the wishlist table
        $inserted = $wpdb->insert(
            $table_name,
            array(
                'user_id'    => $user_id,
                'product_id' => $product_id,
                'quantity'   => $quantity,
                'date_added' => current_time('mysql')
            )
        );

        // Clear cache for this user-product combination to reflect the new state
        $cache_key = "wishlist_{$user_id}_{$product_id}";
        wp_cache_delete($cache_key, 'wishlist');

        return $inserted !== false; // Return true if inserted successfully
    }
}