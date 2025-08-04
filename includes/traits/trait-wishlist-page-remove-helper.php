<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Wishlist_Page_Remove_Helper_Trait {

    public static function delete_wishlist_page() {
        $page_id = get_option('npla_wishlist_page_id');
        if ($page_id && get_post($page_id)) {
            wp_delete_post($page_id, true); // true = force delete
            delete_option('npla_wishlist_page_id');
        }
    }
}
