<?php
if ( ! defined( 'ABSPATH' ) ) exit;

trait Brand_Options_Helper_Trait {
    public function get_brands() {
        $brands = [];

        $terms = get_terms([
            'taxonomy' => 'product_brand',
            'orderby' => 'name',
            'order' => 'ASC',
        ]);

        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $brands[ $term->term_id ] = $term->name;
            }
        }

        return $brands;
    }

}
