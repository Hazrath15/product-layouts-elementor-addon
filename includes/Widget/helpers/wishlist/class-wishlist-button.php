<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Wishlist_Button
 *
 * This class handles the display of the wishlist button.
 */
class NPLA_Wishlist_Button {
    use Check_Wishlist_Table_Helper_Trait;
    use Wishlist_Button_Render_Helper_Trait;

    public function __construct() {
        add_action('npla_wishlist_button', [$this, 'display_wishlist_button'], 10, 1);
    }

    public function display_wishlist_button( $parameters ) {
        // Extract parameters
        $product_id = $parameters[0];
        $settings = $parameters[1];
        
        if (!$product_id) {
            return;
        }

        $user_id = get_current_user_id();
        $product_id = intval($product_id);

        $icon_html = ! empty( $settings['wishlist_button_icon']['value'] ) ? esc_attr( $settings['wishlist_button_icon']['value'] )  : '';
        // Output directly instead of returning
        if ($user_id) {
            if ($this->npla_is_product_in_wishlist($user_id, $product_id)) {
                echo '<a href="'.esc_url(get_site_url()).'/my-wishlist"><button class="wishlist-view-link wpc-tooltip-cart" data-tooltip="Already Added" data-site-url="' . esc_url(get_site_url()) . '" data-product-id="' . esc_attr($product_id) . '" data-logged-in="true">'.wp_kses_post( $this->render_wishlist_button_icon( $icon_html, 'View Wishlist', $settings )).'</button></a>';
            } else {
                echo '<button class="add-to-wishlist wpc-tooltip-cart" data-site-url="' . esc_url(get_site_url()) . '" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Wishlist" data-logged-in="true">'.wp_kses_post( $this->render_wishlist_button_icon( $icon_html, 'Add to Wishlist', $settings )).'</button>';
            }
        } else {
            echo '<button class="add-to-wishlist wpc-tooltip-cart" data-site-url="' . esc_url(get_site_url()) . '" data-product-id="' . esc_attr($product_id) . '" data-tooltip="Add to Wishlist" data-logged-in="false">'.wp_kses_post( $this->render_wishlist_button_icon( $icon_html, 'Add to Wishlist', $settings )).'</button>';
        }
    }

}