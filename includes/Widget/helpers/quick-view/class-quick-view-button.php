<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Quick_view_Button
 *
 * This class handles the display of the quick view button.
 */
class NPLA_Quick_View_Button {

    use Quick_View_Button_Render_Helper_Trait;
    public function __construct() {
        add_action('npla_quick_view_button', [ $this,'display_quick_view_button']);
    }

    function display_quick_view_button($parameters) {

        $product_id = $parameters[0];
        $settings = $parameters[1];
        
        if (!$product_id) {
            return ''; 
        }

        $user_id = get_current_user_id();
        $product_id = intval($product_id);

        $icon_html = ! empty( $settings['quick_view_button_icon']['value'] ) ? esc_attr( $settings['quick_view_button_icon']['value'] )  : '';
        echo '<button class="benariz__quickview-button wpc-tooltip-cart" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Quick View">'.wp_kses_post( $this->render_quick_view_button_icon( $icon_html, 'Quick View', $settings )).'</button>';
        
    }
}