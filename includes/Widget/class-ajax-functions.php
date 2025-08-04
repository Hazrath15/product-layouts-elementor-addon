<?php
if (!defined('ABSPATH')) {
    exit;
}

class NTPLA_Ajax_Action {
    use Cart_Button_Render_Helper_Trait;
    public function __construct() {
        add_action('wp_ajax_ntpla_load_more_products', [$this, 'load_more_products']);
        add_action('wp_ajax_nopriv_ntpla_load_more_products', [$this, 'load_more_products']);
        //Product Tab Layout Ajax
        add_action('wp_ajax_ntpla_load_product_tab_content', [$this, 'load_product_tab_content']);
        add_action('wp_ajax_nopriv_ntpla_load_product_tab_content', [$this, 'load_product_tab_content']);
    }

    function load_more_products() {
        check_ajax_referer('load_more_products', 'nonce');

        $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
        $args = isset($_POST['args']) ? json_decode(stripslashes($_POST['args']), true) : [];
        $ajax_args = isset($_POST['ajax_args']) ? json_decode(stripslashes($_POST['ajax_args']), true) : [];
        $number_column = $ajax_args['number_of_column'];
        $number_column_tablet = $ajax_args['number_of_column_tablet'];
        $number_column_mobile = $ajax_args['number_of_column_mobile'];
        $layout = $ajax_args['layout'];
        $settings = $ajax_args['settings'];

        $args['paged'] = $paged + 1;

        $query = new WP_Query($args);
        ob_start();
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                global $product;
                // wc_get_template_part('content', 'product'); // or custom layout
                ?>
                <div class="col-xl-<?php echo esc_attr(ceil(12/$number_column)); ?> col-lg-<?php echo esc_attr(ceil(12/$number_column)); ?> col-md-<?php echo esc_attr(ceil(12/$number_column_tablet)); ?> col-sm-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> col-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> <?php echo esc_attr($layout); ?>-view-single-item">
                    <div class="pla-product">
                        <div class="product-image-area">
                            <div class="flash-sale-area">
                                <?php if ($product->is_on_sale() && $settings['show_flash_sale_label'] ) { ?>
                                    <span class="flash-sale-tag">Sale!</span>
                                <?php } ?>
                                <?php 
                                    if( $settings['show_offer_label'] ) {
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
                            <?php if( $settings['enable_add_to_cart_overlay'] ) { ?>
                            <div class="overlay">
                                <div class="add-to-cart-button">
                                    <?php
                                    // For Simple and Variable Products
                                    if ($product->is_type('simple')) {
                                        echo '<a href="' . esc_url( $product->add_to_cart_url() ) . '" 
                                                class="button add_to_cart_button ajax_add_to_cart" 
                                                data-product_id="' . esc_attr( $product->get_id() ) . '" 
                                                rel="nofollow">
                                                '.wp_kses_post( $this->render_button_icon( $settings['cart_button_icon']['value'], $product->add_to_cart_text(), $settings )) . '
                                            </a>';
                                    }
                                    // For Variable Products
                                    elseif ($product->is_type('variable')) {
                                        echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                        '.wp_kses_post( $this->render_button_icon( $settings['variable_button_icon']['value'], 'Select Options', $settings )) . '
                                            </a>';
                                    }

                                    // For Grouped Products
                                    elseif ($product->is_type('grouped')) {
                                        echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                        '.wp_kses_post( $this->render_button_icon( $settings['group_button_icon']['value'], 'View Product', $settings )) . '
                                        </a>';
                                    }

                                    // For External / Affiliate Products
                                    elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                        $external_url = $product->get_product_url(); 
                                        $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';

                                        if ($external_url) {
                                            echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">
                                            '.wp_kses_post( $this->render_button_icon( $settings['external_button_icon']['value'], $button_text, $settings )) . '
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
                                if( $settings['show_category'] ) {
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
                                if( $settings['show_brands'] ) {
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
                                <?php if( $settings['show_title'] ) {?>
                                <a href="<?php echo esc_url(get_permalink()); ?>"><h4><?php echo esc_html(wp_trim_words(get_the_title(), intval($settings['title_length']))); ?></h4></a>
                                <?php } ?>
                                <?php if( $settings['show_rating'] ) {?>
                                <div class="product-review">
                                    <?php 
                                    $rating = $product->get_average_rating();
                                    $full_stars = floor($rating);
                                    $half_star = ($rating - $full_stars) >= 0.5 ? 1 : 0;
                                    $empty_stars = 5 - $full_stars - $half_star;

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
                                <?php if( $settings['show_price'] ) {?>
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
                                <?php if( $settings['show_short_description'] ) {?>
                                <p class="short-description"><?php echo wp_kses_post(wp_trim_words($product->get_short_description(), intval($settings['short_description_length']))); ?></p>
                                <?php } ?>
                                <?php if( $settings['show_description'] ) {?>
                                <p class="full-description"><?php echo wp_kses_post(wp_trim_words($product->get_description(), intval($settings['description_length']))); ?></p>
                                <?php } ?>
                            </div>
                            <div class="button-area">
                                <?php if( !$settings['enable_add_to_cart_overlay'] ) { ?>
                                <div class="button-area-wrapper">
                                    <div class="add-to-cart-button">
                                        <?php
                                        // For Simple and Variable Products
                                        if ($product->is_type('simple')) {
                                            echo '<a href="' . esc_url( $product->add_to_cart_url() ) . '" 
                                                    class="button add_to_cart_button ajax_add_to_cart" 
                                                    data-product_id="' . esc_attr( $product->get_id() ) . '" 
                                                    rel="nofollow">
                                                    '.wp_kses_post( $this->render_button_icon( $settings['cart_button_icon']['value'], $product->add_to_cart_text(), $settings )) . '
                                                </a>';
                                        }
                                        // For Variable Products
                                        elseif ($product->is_type('variable')) {
                                            echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                            '.wp_kses_post( $this->render_button_icon( $settings['variable_button_icon']['value'], 'Select Options', $settings )) . '
                                                </a>';
                                        }

                                        // For Grouped Products
                                        elseif ($product->is_type('grouped')) {
                                            echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                            '.wp_kses_post( $this->render_button_icon( $settings['group_button_icon']['value'], 'View Product', $settings )) . '
                                            </a>';
                                        }

                                        // For External / Affiliate Products
                                        elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                            $external_url = $product->get_product_url(); 
                                            $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';

                                            if ($external_url) {
                                                echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">
                                                '.wp_kses_post( $this->render_button_icon( $settings['external_button_icon']['value'], $button_text, $settings )) . '
                                                    </a>';
                                            }
                                        }
                                        ?>
                                    </div>
                                    <div class="wishlist-button npla-action-buttons">
                                        <?php
                                            do_action('npla_wishlist_button', [$product->get_id(), $settings]);
                                            do_action('npla_compare_button', [$product->get_id(), $settings]);
                                            do_action('npla_quick_view_button', [$product->get_id(), $settings]);
                                        ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            $content = ob_get_clean();

            wp_send_json_success([
                'html' => $content,
                'page' => $paged + 1,
            ]);
        }
        wp_reset_postdata();
        
    }

    // Function to Load tab content on products tab
    function load_product_tab_content() {
        $tabIndex = intval( $_POST['tab'] );
        $number_column = intval( $_POST['column'] );
        $tabType = json_decode( stripslashes( $_POST['tabType'] ), true );
        $ajaxArgs = json_decode( stripslashes( $_POST['ajaxArgs'] ), true );

        $number_column = $ajaxArgs['number_of_column'];
        $number_column_tablet = $ajaxArgs['number_of_column_tablet'];
        $number_column_mobile = $ajaxArgs['number_of_column_mobile'];
        $settings = $ajaxArgs['settings'];

        $product_type = $tabType[$tabIndex]['product_type'];
        $tab_type = $tabType[$tabIndex]['product_layout_type'];
        $category_id = $tabType[$tabIndex]['product_category'];
        $brand_id = $tabType[$tabIndex]['product_brands'];
        $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
        
        $args = [
            'post_type' => 'product',
            'posts_per_page' => $settings['products_per_tab'],
            'paged' => $paged,
            'tax_query' => [],
            'meta_query' => [],
        ];
        switch ( $tab_type ) {
            case 'product_type':
                switch ( $product_type ) {
                    case 'new_arrivals':
                        $args['orderby'] = 'date';
                        $args['order'] = 'DESC';
                        break;
                    case 'top_rated':
                        $args['meta_key'] = '_wc_average_rating';
                        $args['orderby'] = 'meta_value_num';
                        $args['order'] = 'DESC';
                        break;
                    case 'on_sale':
                        $args['meta_query'][] = [
                            'key'     => '_sale_price',
                            'value'   => 0,
                            'compare' => '>',
                            'type'    => 'NUMERIC',
                        ];
                        break;
                    case 'best_selling':
                        $args['meta_key'] = 'total_sales';
                        $args['orderby'] = 'meta_value_num';
                        $args['order'] = 'DESC';
                        break;
                }
                break;

            case 'product_cat':
                if ( ! empty( $category_id ) ) {
                    $args['tax_query'][] = [
                        'taxonomy' => 'product_cat',
                        'field'    => 'term_id',
                        'terms'    => $category_id,
                    ];
                }
                break;

            case 'product_brand':
                if ( ! empty( $brand_id ) ) {
                    $args['tax_query'][] = [
                        'taxonomy' => 'product_brand',
                        'field'    => 'term_id',
                        'terms'    => $brand_id,
                    ];
                }
                break;

            default:
                wp_send_json_error( 'Invalid tab type.' );
                break;
        }

        $query = new WP_Query( $args );
        ob_start();
        if ( $query->have_posts() ) {
            ?>
            <div class="tab-content-wrapper" data-paged="1">
                <div class="row tab-view">
                    <?php while ($query->have_posts()) : $query->the_post(); global $product; ?>
                        <?php 
                            $average_rating = $product->get_average_rating();
                            // Convert average rating to number of full stars, half stars, and empty stars
                            $full_stars = floor($average_rating);
                            $half_star = ($average_rating - $full_stars) >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - $full_stars - $half_star;
                        ?>
                        <div class="col-xl-<?php echo esc_attr(ceil(12/$number_column)); ?> col-lg-<?php echo esc_attr(ceil(12/$number_column)); ?> col-md-<?php echo esc_attr(ceil(12/$number_column_tablet)); ?> col-sm-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> col-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> tab-single-item">
                            <div class="pla-product">
                                <div class="product-image-area">
                                    <div class="flash-sale-area">
                                        <?php if ($product->is_on_sale() && $settings['show_flash_sale_label'] ) { ?>
                                            <span class="flash-sale-tag">Sale!</span>
                                        <?php } ?>
                                        <?php 
                                            if( $settings['show_offer_label'] ) {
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
                                    <?php if( $settings['enable_add_to_cart_overlay'] ) { ?>
                                    <div class="overlay">
                                        <div class="add-to-cart-button">
                                            <?php
                                            // For Simple and Variable Products
                                            if ($product->is_type('simple')) {
                                                echo '<a href="' . esc_url( $product->add_to_cart_url() ) . '" 
                                                        class="button add_to_cart_button ajax_add_to_cart" 
                                                        data-product_id="' . esc_attr( $product->get_id() ) . '" 
                                                        rel="nofollow">
                                                        '.wp_kses_post( $this->render_button_icon( $settings['cart_button_icon']['value'], $product->add_to_cart_text(), $settings )) . '
                                                    </a>';
                                            }
                                            // For Variable Products
                                            elseif ($product->is_type('variable')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $settings['variable_button_icon']['value'], 'Select Options', $settings )) . '
                                                    </a>';
                                            }

                                            // For Grouped Products
                                            elseif ($product->is_type('grouped')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $settings['group_button_icon']['value'], 'View Product', $settings )) . '
                                                </a>';
                                            }

                                            // For External / Affiliate Products
                                            elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                                $external_url = $product->get_product_url(); 
                                                $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';

                                                if ($external_url) {
                                                    echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">
                                                    '.wp_kses_post( $this->render_button_icon( $settings['external_button_icon']['value'], $button_text, $settings )) . '
                                                        </a>';
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                <div class="product-content-area">
                                    <?php
                                    if( $settings['show_category'] ) {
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
                                    if( $settings['show_brands'] ) {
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
                                    <?php if( $settings['show_title'] ) {?>
                                    <a href="<?php echo esc_url(get_permalink()); ?>"><h4><?php echo esc_html(wp_trim_words(get_the_title(), intval($settings['title_length']))); ?></h4></a>
                                    <?php } ?>
                                    <?php if( $settings['show_rating'] ) {?>
                                    <div class="product-review ">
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
                                    <?php if( $settings['show_price'] ) {?>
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
                                    <?php if( $settings['show_short_description'] ) {?>
                                    <p class="short-description"><?php echo wp_kses_post(wp_trim_words($product->get_short_description(), intval($settings['short_description_length']))); ?></p>
                                    <?php } ?>
                                    <?php if( $settings['show_description'] ) {?>
                                    <p class="full-description"><?php echo wp_kses_post(wp_trim_words($product->get_description(), intval($settings['description_length']))); ?></p>
                                    <?php } ?>
                                </div>
                                <div class="button-area">
                                    <?php if( !$settings['enable_add_to_cart_overlay'] ) { ?>
                                    <div class="button-area-wrapper">
                                        <div class="add-to-cart-button">
                                            <?php
                                            // For Simple and Variable Products
                                            if ($product->is_type('simple')) {
                                                echo '<a href="' . esc_url( $product->add_to_cart_url() ) . '" 
                                                        class="button add_to_cart_button ajax_add_to_cart" 
                                                        data-product_id="' . esc_attr( $product->get_id() ) . '" 
                                                        rel="nofollow">
                                                        '.wp_kses_post( $this->render_button_icon( $settings['cart_button_icon']['value'], $product->add_to_cart_text(), $settings )) . '
                                                    </a>';
                                            }
                                            // For Variable Products
                                            elseif ($product->is_type('variable')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $settings['variable_button_icon']['value'], 'Select Options', $settings )) . '
                                                    </a>';
                                            }

                                            // For Grouped Products
                                            elseif ($product->is_type('grouped')) {
                                                echo '<a href="' . esc_url(get_permalink()) . '" class="button add_to_cart_button">
                                                '.wp_kses_post( $this->render_button_icon( $settings['group_button_icon']['value'], 'View Product', $settings )) . '
                                                </a>';
                                            }

                                            // For External / Affiliate Products
                                            elseif ($product->is_type('external') || $product->is_type('affiliate')) {
                                                $external_url = $product->get_product_url(); 
                                                $button_text = $product->get_button_text() ? $product->get_button_text() : 'Buy Now';

                                                if ($external_url) {
                                                    echo '<a href="' . esc_url($external_url) . '" class="button add_to_cart_button" target="_blank">
                                                    '.wp_kses_post( $this->render_button_icon( $settings['external_button_icon']['value'], $button_text, $settings )) . '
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
                    <?php endwhile; ?>
                </div>
            </div>
            <div class="npla-load-more-wrapper load-more-container">
            <?php
                $icon_html = '';
                $icon = $settings['load_more_button_icon'];
                if ($settings['load_more_button_type'] !== 'text' && !empty($settings['load_more_button_icon']['value'])) {
                    $icon_html = '<i class="' . esc_attr( $icon['value'] ) . '"></i>';
                }
                if ( $query->max_num_pages > 1 ) {
                    if ($settings['load_more_button_type'] === 'icon') {
                        echo '<button class="npla-load-more-btn product-layout-content-load-button" data-tab="' . esc_attr($tabIndex) . '">'.($icon_html). '</button>';
                    } elseif ($settings['load_more_button_type'] === 'icon_text') {
                        echo '<button class="npla-load-more-btn product-layout-content-load-button" data-tab="' . esc_attr($tabIndex) . '">' . esc_html( $settings['load_more_button_text'] ) .$icon_html. '</button>';
                    } else {
                        echo '<button class="npla-load-more-btn product-layout-content-load-button" data-tab="' . esc_attr($tabIndex) . '">' . esc_html( $settings['load_more_button_text'] ) . '</button>';
                    }
                }
            ?>
            </div>
            <?php
            $content = ob_get_clean();
            $total_pages = $query->max_num_pages;
            wp_send_json_success([
                'html' => $content,
                'has_more' => ($total_pages > 1),
            ]);
        } else {
            echo esc_html__('No More products found', 'product-layouts-elementor-addon');
        }
        wp_die(); // Ensure no extra output is sent
    }
}
?>