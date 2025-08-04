<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Create_Wishlist_Table_Helper_Trait {

    public static function create_wishlist_table() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'wishlist';
        $charset_collate = $wpdb->get_charset_collate();

        // Only create if it doesn't exist
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name) {
            return;
        }

        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id mediumint(9) NOT NULL,
            product_id mediumint(9) NOT NULL,
            quantity mediumint(9) NOT NULL,
            date_added datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }
}
