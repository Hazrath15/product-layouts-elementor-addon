<?php
class Style_Renderer {
    /**
     * Render the layout style.
     *
     * @param string $layout The layout name.
     * @param string $style The style name.
     * @param array $settings The settings for the layout.
     * @param object $product The product object.
     */
    public static function render( $layout, $style, $settings, $product ) {
        $layout     = sanitize_title( $layout );
        $style      = sanitize_title( $style );
        $style_id   = str_replace( 'style-', '', $style );

        $class_name = 'Layout_' . ucfirst( $layout ) . '_Style_' . $style_id;
        $file_name = 'class-' . $layout . '-style-' . $style_id;
        $file_path  = NTPLA_PLUGIN_PATH . 'includes/styles/' . $layout . '-styles/' . $file_name . '.php';

        if ( file_exists( $file_path ) ) {
            require_once $file_path;

            if ( class_exists( $class_name ) ) {
                $style_instance = new $class_name( $settings, $product );
                $style_instance->render();
            } else {
                echo '<p>' . sprintf( esc_html( 'Style class "%s" not found.' ), esc_html( $class_name ) ) . '</p>';
            }
        } else {
            echo '<p>' . sprintf( esc_html( 'Style file not found for "%s".'), esc_html( $class_name ) ) . '</p>';
        }
    }
}
