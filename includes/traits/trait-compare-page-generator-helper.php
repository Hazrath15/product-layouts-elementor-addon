<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Trait Compare_Page_Generator_Helper_Trait
 *
 * This trait provides helper methods to create a compare page.
 */
trait Compare_Page_Generator_Helper_Trait {

    public static function create_compare_page() {
        $compare_page_title = 'Products Compare';

        // Check if the page already exists
        $existing_page = get_page_by_title($compare_page_title);

        if (!$existing_page) {

            $page_id = wp_insert_post(array(
                'post_title'   => $compare_page_title,
                'post_content' => '[npla_addon_products_compare]', 
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ));

            // Optional: Save the page ID in an option for later reference
            if ($page_id && !is_wp_error($page_id)) {
                update_option('npla_compare_page_id', $page_id);
            }
        }
    }
}
