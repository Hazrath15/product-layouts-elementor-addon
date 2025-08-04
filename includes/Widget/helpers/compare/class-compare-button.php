<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Compare_Button
 *
 * This class handles the display of the compare button.
 */
class NPLA_Compare_Button {
    use Check_Compare_Table_Helper_Trait;
    use Compare_Button_Render_Helper_Trait;

    public function __construct() {
        add_action('npla_compare_button', [ $this,'display_compare_button']);
    }

    function display_compare_button($parameters) {

        $product_id = $parameters[0];
        $settings = $parameters[1];
        
        if (!$product_id) {
            return ''; 
        }

        $user_id = get_current_user_id();
        $product_id = intval($product_id);

        $icon_html = ! empty( $settings['compare_button_icon']['value'] ) ? esc_attr( $settings['compare_button_icon']['value'] )  : '';
        if ($this->npla_is_product_in_compare_list($user_id, $product_id)) {
            echo '<a href="'.esc_url(get_site_url()).'/products-compare"><button class="wishlist-view-link wpc-tooltip-cart" data-tooltip="Already Added">'.wp_kses_post( $this->render_compare_button_icon( $icon_html, 'View Compare', $settings )).'</button></a>';
        } else {
            echo '<button class="wpc-compare-button wpc-tooltip-cart" data-site-url="'. esc_url(get_site_url()) .'" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Compare">'.wp_kses_post( $this->render_compare_button_icon( $icon_html, 'Add to Compare', $settings )).'</button>';
        }
        
    }
    
}