<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Delete_Wishlist_Table_Helper_Trait {

    public static function drop_wishlist_table() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'wishlist';

        $wpdb->query("DROP TABLE IF EXISTS $table_name");
    }
}
