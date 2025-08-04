<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Category_Options_Helper_Trait {

    public function get_category_options() {
        $category_options = [];

        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ]);

        if ( ! is_wp_error( $categories ) ) {
            foreach ( $categories as $category ) {
                $category_options[ $category->term_id ] = $category->name;
            }
        }

        return $category_options;
    }

}
