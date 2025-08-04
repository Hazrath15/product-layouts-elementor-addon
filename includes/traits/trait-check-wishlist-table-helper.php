<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Check_Wishlist_Table_Helper_Trait {

    // function to check product is wishlist or not
    function npla_is_product_in_wishlist($user_id, $product_id) {
        // Define a unique cache key based on user and product IDs
        $cache_key = "wishlist_{$user_id}_{$product_id}";

        // Try to get the result from cache
        $exists = wp_cache_get($cache_key, 'wishlist');

        // If no cached result is found, perform the database query
        if (false === $exists) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'wishlist';
            // Execute the database query to check if the product is in the wishlist
            $exists = (bool) $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}wishlist WHERE user_id = %d AND product_id = %d",
                $user_id,
                $product_id
            ));

            // Store the result in cache for 1 hour
            wp_cache_set($cache_key, $exists, 'wishlist', 30 * DAY_IN_SECONDS);
        }

        return $exists;
    }
}
