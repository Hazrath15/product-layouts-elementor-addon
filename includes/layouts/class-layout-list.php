<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_List {

    use Cart_Button_Render_Helper_Trait;
    private $settings;
    private $query;
    private $enable_search;
    private $enable_pagination;
    private $products_table_page;
    private $args;

    public function __construct( $settings, $query, $args ) {
        $this->settings = $settings;
        $this->query = $query;
        $this->args = $args;

        $this->enable_search = $settings['enable_search'] === 'yes' ? 'true' : 'false';
        $this->enable_pagination = $settings['enable_pagination'] === 'yes' ? 'true' : 'false';
        $this->products_table_page = isset($settings['products_per_page_table']) ? intval($settings['products_per_page_table']) : 5;
    }

    public function render() {
        $number_column = isset($this->settings['number_of_column']) ? $this->settings['number_of_column'] : 3; 
        $number_column_tablet = isset($this->settings['number_of_column_tablet']) ? $this->settings['number_of_column_tablet'] : 2;  
        $number_column_mobile = isset($this->settings['number_of_column_mobile']) ? $this->settings['number_of_column_mobile'] : 1;  
        $ajax_args = [
            'number_of_column' => $number_column,
            'number_of_column_tablet' => $number_column_tablet,
            'number_of_column_mobile' => $number_column_mobile,
            'layout'  => 'list',
            'settings' => $this->settings,
        ];
        ?>
        <div class="pla-products pla-layout-list">
            <div class="container-fluid">
                <div class="row list-view">
                    <?php while ($this->query->have_posts()) : $this->query->the_post(); global $product; ?>
                        <?php 
                            $average_rating = $product->get_average_rating();
                            // Convert average rating to number of full stars, half stars, and empty stars
                            $full_stars = floor($average_rating);
                            $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - $full_stars - $half_star;
                        ?>
                        <div class="col-xl-<?php echo esc_attr(ceil(12/$number_column)); ?> col-lg-<?php echo esc_attr(ceil(12/$number_column)); ?> col-md-<?php echo esc_attr(ceil(12/$number_column_tablet)); ?> col-sm-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> col-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> list-view-single-item">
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
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="right-area">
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
                                            </div>
                                        </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php if( $this->settings['show_products_pagination'] ) { ?>
                    <?php if ($this->settings['pagination_type'] === 'load_more' || $this->settings['pagination_type'] === 'infinite_scroll') : ?>
                        <?php if ($this->query->max_num_pages > 1) : ?>
                        <div class="load-more-container">
                            <?php
                                $icon_html = '';
                                if ($this->settings['load_more_button_type'] !== 'text' && !empty($this->settings['load_more_button_icon']['value'])) {
                                    $icon_html = '<i class="' . esc_attr($this->settings['load_more_button_icon']['value']) . '"></i>';
                                }
                            ?>
                            <button class="load-more-button product-layout-content-load-button"
                                data-page="1"
                                data-max-pages="<?php echo esc_attr($this->query->max_num_pages); ?>"
                                data-html="<?php echo esc_attr($icon_html); ?>"
                                data-args='<?php echo json_encode($this->args); ?>'
                                data-ajaxargs='<?php echo wp_json_encode($ajax_args); ?>'
                                data-nonce="<?php echo esc_attr(wp_create_nonce('load_more_products')); ?>"
                                data-infinite="<?php echo $this->ettings['pagination_type'] === 'infinite_scroll' ? 'true' : 'false'; ?>">
                                <?php
                                    if ($this->settings['load_more_button_type'] === 'icon') {
                                        echo wp_kses_post($icon_html);
                                    } elseif ($this->settings['load_more_button_type'] === 'icon_text') {
                                        echo ' <span class="load-more-text">' . esc_html($this->settings['load_more_button_text']) . '</span>' . wp_kses_post($icon_html);
                                    } else {
                                        echo '<span class="load-more-text">' . esc_html($this->settings['load_more_button_text']) . '</span>';
                                    }
                                ?>
                                <span class="spinner" style="display:none;"></span>
                            </button>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php } ?>
            </div>
        </div>
        <?php
    }
}
?>