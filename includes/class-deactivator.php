<?php

if (!defined('ABSPATH')) {
    exit;
}

class NTPLA_Deactivator {

    use Wishlist_Page_Remove_Helper_Trait;
    use Delete_Wishlist_Table_Helper_Trait;
    use Compare_Page_Remove_Helper_Trait;
    public static function deactivate() {
        flush_rewrite_rules();
        // Drop the wishlist table
        self::drop_wishlist_table();
        // Remove the wishlist page
        self::delete_wishlist_page();
        // Remove the compare page
        self::delete_compare_page();
    }
}
