<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Trait Compare_Page_Remove_Helper_Trait
 *
 * This trait provides helper methods to remove a compare page.
 */
trait Compare_Page_Remove_Helper_Trait {

    public static function delete_compare_page() {
        $page_id = get_option('npla_compare_page_id');
        if ($page_id && get_post($page_id)) {
            wp_delete_post($page_id, true);
            delete_option('npla_compare_page_id');
        }
    }
}