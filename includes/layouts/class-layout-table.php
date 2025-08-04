<?php

if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_Table {

    use Cart_Button_Render_Helper_Trait;
    private $settings;
    public $query;
    private $enable_search;
    private $enable_pagination;
    private $products_table_page;

    public function __construct( $settings, $query ) {
        $this->settings = $settings;
        $this->query = $query;

        $this->enable_search = $settings['enable_search'] === 'yes' ? 'true' : 'false';
        $this->enable_pagination = $settings['enable_pagination'] === 'yes' ? 'true' : 'false';
        $this->products_table_page = isset($settings['products_per_page_table']) ? intval($settings['products_per_page_table']) : 5;
    }

    public function render() {
        ?>
        <div class="pla-products pla-layout-table">
            <div class="container-fluid">
                <div class="products-table-wrapper product-content-area">
                    <table id="productTable" class="product-table"
                           data-enable-search="<?php echo esc_attr($this->enable_search); ?>"
                           data-enable-pagination="<?php echo esc_attr($this->enable_pagination); ?>"
                           data-page-length="<?php echo esc_attr($this->products_table_page); ?>">
                        <thead>
                            <tr>
                                <th><?php echo esc_html__('Image', 'product-layouts-elementor-addon'); ?></th>
                                <?php if( $this->settings['show_title'] ) { echo '<th>' . esc_html__('Title', 'product-layouts-elementor-addon') . '</th>'; } ?>
                                <?php if( $this->settings['show_category'] ) { echo '<th>' . esc_html__('Category', 'product-layouts-elementor-addon') . '</th>'; } ?>
                                <?php if( $this->settings['show_brands'] ) { echo '<th>' . esc_html__('Brand', 'product-layouts-elementor-addon') . '</th>'; } ?>
                                <?php if( $this->settings['show_price'] ) { echo '<th>' . esc_html__('Price', 'product-layouts-elementor-addon') . '</th>'; } ?>
                                <?php if( $this->settings['show_rating'] ) { echo '<th>' . esc_html__('Rating', 'product-layouts-elementor-addon') . '</th>'; } ?>
                                <th><?php echo esc_html__('Stock Status', 'product-layouts-elementor-addon'); ?></th>
                                <th><?php echo esc_html__('Action', 'product-layouts-elementor-addon'); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($this->query->have_posts()) : $this->query->the_post(); global $product; ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo esc_url(get_permalink()); ?>">
                                            <?php echo get_the_post_thumbnail(get_the_ID(), 'thumbnail'); ?>
                                        </a>
                                    </td>
                                    <?php if( $this->settings['show_title'] ) {?>
                                    <td>
                                        <a href="<?php echo esc_url(get_permalink()); ?>">
                                            <h6><?php echo esc_html(wp_trim_words(get_the_title(), intval($this->settings['title_length']))); ?></h6>
                                        </a>
                                    </td>
                                    <?php } ?>
                                    <?php if( $this->settings['show_category'] ) {?>
                                    <td>
                                        <span class="category">
                                        <?php
                                        $categories = wp_get_post_terms(get_the_ID(), 'product_cat');
                                        if (!empty($categories) && !is_wp_error($categories)) {
                                            $category_names = array_map(function($cat) {
                                                return $cat->name;
                                            }, $categories);
                                            echo esc_html(implode(', ', $category_names));
                                        }
                                        ?>
                                        </span>
                                    </td>
                                    <?php } ?>
                                    <?php if( $this->settings['show_brands'] ) {?>
                                    <td>
                                        <span class="brands">
                                        <?php
                                        $brands = wp_get_post_terms(get_the_ID(), 'product_brand');
                                        if (!empty($brands) && !is_wp_error($brands)) {
                                            $brand_names = array_map(function($b) {
                                                return $b->name;
                                            }, $brands);
                                            echo esc_html(implode(', ', $brand_names));
                                        }
                                        ?>
                                        </span>
                                    </td>
                                    <?php } ?>
                                    <?php if( $this->settings['show_price'] ) {?>
                                    <td>
                                        <div class="product-price">
                                            <?php if ( esc_attr($product->is_type( 'variable' )) ) : ?>
                                            <?php
                                            // Get variations and prices
                                            $available_variations = $product->get_available_variations();
                                            $min_price = $product->get_variation_price('min', true);
                                            $max_price = $product->get_variation_price('max', true);
                                            ?>
                                            <?php if ( $min_price !== $max_price ) : ?>
                                                <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?> - <?php echo wp_kses_post(wc_price( $max_price )); ?></p>
                                            <?php else : ?>
                                                <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?></p>
                                            <?php endif; ?>
                                            <?php elseif ( esc_attr($product->is_type( 'grouped' )) ) : ?>
                                                <?php
                                                // Get child products (associated products of the grouped product)
                                                $child_products = $product->get_children();
                                                
                                                if ( !empty($child_products) ) {
                                                    $min_price = $max_price = null;

                                                    // Loop through child products to get their prices
                                                    foreach ( $child_products as $child_id ) {
                                                        $child_product = wc_get_product( $child_id );
                                                        if ( $child_product ) {
                                                            $child_price = $child_product->get_price();
                                                            if ( is_null($min_price) || $child_price < $min_price ) {
                                                                $min_price = $child_price;
                                                            }
                                                            if ( is_null($max_price) || $child_price > $max_price ) {
                                                                $max_price = $child_price;
                                                            }
                                                        }
                                                    }
                                                }

                                                if ( isset($min_price) && isset($max_price) && $min_price !== $max_price ) : ?>
                                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?> - <?php echo wp_kses_post(wc_price( $max_price )); ?></p>
                                                <?php elseif ( isset($min_price) ) : ?>
                                                    <p class="current__price"><?php echo wp_kses_post(wc_price( $min_price )); ?></p>
                                                <?php else : ?>
                                                    <p class="current__price">Price not available</p>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <?php if ( $product->is_on_sale() ) : ?>
                                                    <span class="old__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></span>
                                                    <span class="current__price"><?php echo wp_kses_post(wc_price( $product->get_sale_price() )); ?></span>
                                                <?php else : ?>
                                                    <span class="current__price"><?php echo wp_kses_post(wc_price( $product->get_regular_price() )); ?></span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <?php } ?>
                                    <?php if( $this->settings['show_rating'] ) {?>
                                    <td>
                                        <?php
                                        $average_rating = $product->get_average_rating();
                                        $full_stars = floor($average_rating);
                                        $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                                        $empty_stars = 5 - $full_stars - $half_star;

                                        ?>
                                        <div class="product-review d-flex">
                                            <?php 
                                            for ($i = 0; $i < $full_stars; $i++) {
                                                echo '<i class="fa-solid fa-star"></i>';
                                            }
                                            if ($half_star) {
                                                echo '<i class="fa-regular fa-star-half-stroke"></i>';
                                            }
                                            for ($i = 0; $i < $empty_stars; $i++) {
                                                echo '<i class="fa-regular fa-star"></i>'; 
                                            }
                                            ?>                                                                            
                                        </div>
                                    </td>
                                    <?php } ?>
                                    <td>
                                        <span class="stock-status">
                                        <?php
                                        if ( $product->is_in_stock() ) {
                                            echo '<span class="stock in-stock">' . esc_html__('In Stock', 'product-layouts-elementor-addon') . '</span>';
                                        } else {
                                            echo '<span class="stock out-of-stock">' . esc_html__('Out of Stock', 'product-layouts-elementor-addon') . '</span>';
                                        }
                                        ?>
                                        </span>
                                    </td>
                                    <td class="action">
                                        <?php
                                            // For Simple and Variable Products
                                            if ($product->is_type('simple')) {
                                                echo '<a href="' . esc_url( $product->add_to_cart_url() ) . '" 
                                                        class="button add_to_cart_button ajax_add_to_cart" 
                                                        data-product_id="' . esc_attr( $product->get_id() ) . '" 
                                                        rel="nofollow">
                                                        '.wp_kses_post( $this->render_button_icon( $this->settings['cart_button_icon']['value'], $product->add_to_cart_text(), $this->settings )) . '
                                                    </a>';
                                            }
                                            // For Variable Products
                                            elseif ($product->is_type('variable')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $this->settings['variable_button_icon']['value'], 'Select Options', $this->settings )) . '
                                                    </a>';
                                            }

                                            // For Grouped Products
                                            elseif ($product->is_type('grouped')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $this->settings['group_button_icon']['value'], 'View Product', $this->settings )) . '
                                                </a>';
                                            }

                                            // For External / Affiliate Products
                                            elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                                $external_url = $product->get_product_url(); 
                                                $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';

                                                if ($external_url) {
                                                    echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">
                                                    '.wp_kses_post( $this->render_button_icon( $this->settings['external_button_icon']['value'], $button_text, $this->settings )) . '
                                                        </a>';
                                                }
                                            }
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
        wp_reset_postdata();
    }
}
