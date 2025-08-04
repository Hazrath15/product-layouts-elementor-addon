<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class NPLA_Wishlist_Sidebar_Content
 *
 * This class handles the wishlist sidebar content.
 */
class NPLA_Wishlist_Sidebar_Content {
    
    public function __construct() {
        add_action('wp_ajax_get_wishlist_sidebar', [$this, 'ajax_get_wishlist_sidebar']);
        add_action('wp_ajax_nopriv_get_wishlist_sidebar', [$this, 'ajax_get_wishlist_sidebar']);
    }

    public function ajax_get_wishlist_sidebar() {
        // Instantiate the other class
        $wishlist_page = new NPLA_Wishlist_Page_Content();

        // Call its method
        echo $wishlist_page->npla_display_user_wishlist();
        wp_die();
    }
}