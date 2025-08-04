<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Trait Check_Compare_Table_Helper_Trait
 *
 * This trait provides helper methods to check if a product is in the compare table.
 */

trait Check_Compare_Table_Helper_Trait {
    
    function npla_is_product_in_compare_list($user_id, $product_id) {

        $compare_list = isset($_COOKIE['npla_compare_list']) 
        ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['npla_compare_list'])), true) 
        : array();
        
        return in_array($product_id, $compare_list);
    }
}