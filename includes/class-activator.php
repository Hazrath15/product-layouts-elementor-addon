<?php

if (!defined('ABSPATH')) {
    exit;
}

class NTPLA_Activator {

    use Wishlist_Page_Generator_Helper_Trait;
    use Compare_Page_Generator_Helper_Trait;
    use Create_Wishlist_Table_Helper_Trait;
    public static function activate() {
        // Perform actions on activation
        flush_rewrite_rules();
        // Create the wishlist table
        self::create_wishlist_table();
        // Create the wishlist page
        self::create_wishlist_page(); 
        // Create the compare page
        self::create_compare_page();

    }
}
