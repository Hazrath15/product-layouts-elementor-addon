<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Wishlist_Button_Render_Helper_Trait {

    function render_wishlist_button_icon($icon_class, $text, $settings) {
        $icon_html = ! empty( $icon_class ) ? '<i class="' . esc_attr( $icon_class ) . '"></i>' : '';
        $show_icons = $settings['wishlist_show_icons'] === 'yes';
        $content_type = $settings['wishlist_button_content_type'];

        if ( $content_type === 'icon_only' ) {
            return  $icon_html;
        }

        if ( $content_type === 'text_only' ) {
            return esc_html( $text );
        }

        // icon + text
        if ( $show_icons ) {
            if ( $settings['wishlist_icon_position'] === 'after' ) {
                return esc_html( $text ) . ' ' . $icon_html;
            } else {
                return $icon_html . ' ' . esc_html( $text );
            }
        }

        return esc_html( $text );
    }
}
