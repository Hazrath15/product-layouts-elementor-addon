<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_Renderer {
    public static function render( $layout, $settings, $query, $args ) {
        $layout_map = [
            'table' => 'Layout_Table',
            'grid' => 'Layout_Grid',
            'list' => 'Layout_List',
            'carrousel' => 'Layout_Carrousel',
            'tab' => 'Layout_Tab',
        ];
        // print_r($query);
        if ( ! isset( $layout_map[ $layout ] ) ) {
            echo esc_html__('Layout not found.', 'product-layouts-elementor-addon');
            return;
        }

        $class_name = $layout_map[ $layout ];
        $layout_file = NTPLA_PLUGIN_PATH  . 'includes/layouts/class-layout-' . strtolower($layout) . '.php';

        if ( file_exists( $layout_file ) ) {
            require_once $layout_file;

            if ( class_exists( $class_name ) ) {
                $layout_instance = new $class_name( $settings, $query, $args );
                $layout_instance->render();
            }
        } else {
            echo esc_html__('Layout file not found.', 'product-layouts-elementor-addon');
        }
    }
}


?>