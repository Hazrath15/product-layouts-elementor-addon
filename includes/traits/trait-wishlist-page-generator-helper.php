<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Wishlist_Page_Generator_Helper_Trait {

    public static function create_wishlist_page() {
        $wishlist_page_title = 'My Wishlist';

        // Check if the page already exists
        $existing_page = get_page_by_title($wishlist_page_title);

        if (!$existing_page) {
            // Create new page
            $page_id = wp_insert_post(array(
                'post_title'   => $wishlist_page_title,
                'post_content' => '[npla_addon_wishlist]', // <-- your wishlist shortcode here
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ));

            // Optional: Save the page ID in an option for later reference
            if ($page_id && !is_wp_error($page_id)) {
                update_option('npla_wishlist_page_id', $page_id);
            }
        }
    }
}
