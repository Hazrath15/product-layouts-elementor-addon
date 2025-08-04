<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_Carrousel {
    private $settings;
    public $query;
    private $args;

    public function __construct( $settings, $query, $args ) {
        $this->settings = $settings;
        $this->query = $query;
        $this->args = $args;
    }
    public function render() {
        $slides_to_show = isset($this->settings['slides_to_show']) ? $this->settings['slides_to_show'] : 3; 
        $slides_to_show_tablet = isset($this->settings['slides_to_show_tablet']) ? $this->settings['slides_to_show_tablet'] : 2;  
        $slides_to_show_mobile = isset($this->settings['slides_to_show_mobile']) ? $this->settings['slides_to_show_mobile'] : 1; 
        
        $slides_to_scroll = isset($this->settings['slides_to_scroll']) ? $this->settings['slides_to_scroll'] : 3; 
        $slides_to_scroll_tablet = isset($this->settings['slides_to_scroll_tablet']) ? $this->settings['slides_to_scroll_tablet'] : 2;  
        $slides_to_scroll_mobile = isset($this->settings['slides_to_scroll_mobile']) ? $this->settings['slides_to_scroll_mobile'] : 1; 
        ?>
        <div class="pla-products pla-layout-carrousel">
            <div class="container-fluid">
                <div class="carrousel-view swiper plaProductCarrousel" 
                data-loop="<?php echo esc_attr( $this->settings['loop'] ); ?>" 
                data-autoplay="<?php echo esc_attr( $this->settings['autoplay'] ); ?>"
                data-autoplay-speed="<?php echo esc_attr( $this->settings['autoplay_speed'] ); ?>"
                data-autoplay-duration="<?php echo esc_attr( $this->settings['autoplay_duration'] ); ?>"
                data-slides-to-show="<?php echo esc_attr( $slides_to_show); ?>"
                data-slides-to-show-tablet="<?php echo esc_attr( $slides_to_show_tablet); ?>"
                data-slides-to-show-mobile="<?php echo esc_attr( $slides_to_show_mobile); ?>"
                data-slides-to-scroll="<?php echo esc_attr( $slides_to_scroll); ?>"
                data-slides-to-scroll-tablet="<?php echo esc_attr( $slides_to_scroll_tablet); ?>"
                data-slides-to-scroll-mobile="<?php echo esc_attr( $slides_to_scroll_tablet); ?>">
                    <div class="swiper-wrapper">
                    <?php while ($this->query->have_posts()) : $this->query->the_post(); global $product; ?>
                        <?php 
                            $average_rating = $product->get_average_rating();
                            // Convert average rating to number of full stars, half stars, and empty stars
                            $full_stars = floor($average_rating);
                            $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - $full_stars - $half_star;
                        ?>
                        <div class="carrousel-view-single-item swiper-slide">
                            <div class="pla-product">
                                <div class="product-image-area">
                                    <div class="flash-sale-area">
                                        <?php if ($product->is_on_sale() && $this->settings['show_flash_sale_label'] ) { ?>
                                            <span class="flash-sale-tag">Sale!</span>
                                        <?php } ?>
                                        <?php 
                                            if( $this->settings['show_offer_label'] ) {
                                                $regular_price = (float) $product->get_regular_price();
                                                $sale_price = (float) $product->get_sale_price();
                                                
                                                if ($regular_price > 0 && $sale_price > 0) {
                                                    $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                                    echo '<span class="product__discount">-' . esc_html($discount) . '%</span>';
                                                }
                                            }
                                        ?>
                                    </div>
                                    <a href="<?php echo esc_url(get_permalink()); ?>">
                                        <?php echo get_the_post_thumbnail(get_the_ID(), 'medium'); ?>
                                    </a>
                                    <?php if( $this->settings['enable_add_to_cart_overlay'] ) { ?>
                                    <div class="overlay">
                                        <div class="add-to-cart-button">
                                            <?php
                                            // For Simple Products
                                            if ($product->is_type('simple')) {
                                                woocommerce_template_loop_add_to_cart();
                                            }
                                            // For Variable Products
                                            elseif ($product->is_type('variable')) {
                                                woocommerce_template_loop_add_to_cart();
                                            }
                                            // For Grouped Products
                                            elseif ($product->is_type('grouped')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">View Product</a>';
                                            }
                                            // For External Products (Affiliate Products)
                                            elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                                $external_url = $product->get_product_url(); 
                                                $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';
                                                
                                                if ($external_url) {
                                                    echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">' . esc_html($button_text) . '</a>';
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="product-content-area">
                                    <?php
                                    if( $this->settings['show_category'] ) {
                                        $categories = wp_get_post_terms(get_the_ID(), 'product_cat');
                                        if (!empty($categories) && !is_wp_error($categories)) {
                                            echo '<p class="product-categories">Category: ';
                                            
                                            // Track if a parent category is found
                                            $parent_category_found = false;
                                            
                                            foreach ($categories as $category) {
                                                // If the category has no parent, it is a top-level parent category
                                                if ($category->parent == 0) {
                                                    echo '<span class="category-name">' . esc_html($category->name) . '</span>';
                                                    $parent_category_found = true; // Set flag that we have a parent category
                                                }
                                            }

                                            // If no parent category is found, show the selected child category
                                            if (!$parent_category_found) {
                                                foreach ($categories as $category) {
                                                    // If the category has a parent, it is a child category
                                                    if ($category->parent != 0) {
                                                        $parent_category = get_term($category->parent, 'product_cat'); // Get the parent term
                                                        echo '<span class="category-name">' . esc_html($category->name) . '</span>';
                                                    }
                                                }
                                            }

                                            echo '</p>';
                                        }
                                    }
                                    if( $this->settings['show_brands'] ) {
                                        $brands = wp_get_post_terms(get_the_ID(), 'product_brand');

                                        if (!empty($brands) && !is_wp_error($brands)) {
                                            echo '<p class="product-brands">Brands: ';
                                            foreach ($brands as $brand) {
                                                echo '<span class="brand-name">' . esc_html($brand->name) . '</span>';
                                            }
                                            echo '</p>';
                                        }
                                    }
                                    ?>
                                    <?php if( $this->settings['show_title'] ) {?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>"><h4><?php echo esc_html(wp_trim_words(get_the_title(), intval($this->settings['title_length']))); ?></h4></a>
                                    <?php } ?>
                                    <?php if( $this->settings['show_rating'] ) {?>
                                    <div class="product-review">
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
                                    <?php } ?>
                                    <?php if( $this->settings['show_price'] ) {?>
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
                                    <?php } ?>
                                    <?php if( $this->settings['show_short_description'] ) {?>
                                    <p class="short-description"><?php echo wp_kses_post(wp_trim_words($product->get_short_description(), intval($this->settings['short_description_length']))); ?></p>
                                    <?php } ?>
                                    <?php if( $this->settings['show_description'] ) {?>
                                    <p class="full-description"><?php echo wp_kses_post(wp_trim_words($product->get_description(), intval($this->settings['description_length']))); ?></p>
                                    <?php } ?>
                                </div>
                                <div class="button-area">
                                    <?php if( !$this->settings['enable_add_to_cart_overlay'] ) { ?>
                                    <div class="button-area-wrapper">
                                        <div class="add-to-cart-button">
                                            <?php
                                            // For Simple Products
                                            if ($product->is_type('simple')) {
                                                woocommerce_template_loop_add_to_cart();
                                            }
                                            // For Variable Products
                                            elseif ($product->is_type('variable')) {
                                                woocommerce_template_loop_add_to_cart();
                                            }
                                            // For Grouped Products
                                            elseif ($product->is_type('grouped')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">View Product</a>';
                                            }
                                            // For External Products (Affiliate Products)
                                            elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                                $external_url = $product->get_product_url(); 
                                                $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';
                                                
                                                if ($external_url) {
                                                    echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">' . esc_html($button_text) . '</a>';
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    </div>
                    

                    
                </div>
                <?php if ( $this->settings['show_arrows'] === 'yes' ) : ?>
                    <div class="swiper-button-next"><i class="fa-solid <?php echo esc_attr($this->settings['next_arrow_icon']['value']); ?>"></i></div>
                    <div class="swiper-button-prev"><i class="fa-solid <?php echo esc_attr($this->settings['prev_arrow_icon']['value']); ?>"></i></div>
                <?php endif; ?>
                <?php if ( $this->settings['show_dots'] === 'yes' ) : ?>
                    <div class="swiper-pagination"></div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
}