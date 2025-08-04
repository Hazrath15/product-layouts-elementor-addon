<?php
if (!defined('ABSPATH')) {
    exit;
}

class NPLA_Wishlist_Page_Content {

    public function __construct() {
        add_shortcode('npla_addon_wishlist', [$this, 'npla_display_user_wishlist']);
    }
    public function npla_display_user_wishlist() {
        ob_start();
        if ( is_user_logged_in() ) {
            // Logged-in user wishlist handling
            global $wpdb;
            $user_id = get_current_user_id();
            $table_name = $wpdb->prefix . 'wishlist';
        
            // Check if the wishlist items are cached
            $cache_key = "wishlist_items_{$user_id}";
            $wishlist_items = wp_cache_get($cache_key, 'wishlist');
        
            // If not cached, fetch from the database and cache the result
            if (false === $wishlist_items) {
                $wishlist_items = $wpdb->get_results($wpdb->prepare(
                    "SELECT * FROM {$wpdb->prefix}wishlist WHERE user_id = %d",
                    $user_id
                ));
        
                // Cache the result for 30 days
                wp_cache_set($cache_key, $wishlist_items, 'wishlist', 30 * DAY_IN_SECONDS);
            }
            
            if ($wishlist_items) {
                ?>
                <section class="wishlist__table">
                    <div class="container">

                        <div class="table__wrapper">
                            <table>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th class="out__of-stock">Stock Status</th>
                                    <th>Remove</th>
                                    <th></th>
                                </tr>
                                <?php

                                foreach ($wishlist_items as $item) {
                                    $product = wc_get_product($item->product_id);
                                    $stock_quantity = $product->get_stock_quantity();
                                    if ($product) {
                                        
                                        ?>
                                        <tr class="table__content">
                                            <td>
                                                <div class="product__content">
                                                    <img src="<?php echo esc_url(wp_get_attachment_url($product->get_image_id())); ?>"
                                                        alt="<?php echo esc_url($product->get_name()); ?>">
                                                    <h5><a href="<?php echo esc_attr($product->get_permalink()); ?>"><?php echo esc_attr($product->get_name()); ?></a>
                                                    </h5>
                                                </div>

                                            </td>
                                            <td><?php echo wp_kses_post($product->get_price_html()); ?></td>
                                            <td class="out__of-stock">
                                                <?php
                                                if ($stock_quantity > 0 || $product->get_stock_status() == 'instock') {
                                                    ?>
                                                    <div class="product-stock">
                                                        <span> In Stock</span>
                                                    </div>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <span> Out of Stock</span>
                                                    <?php
                                                }
                                                ?>
                                            </td>
                                            <td>
                                            <i class="fa-solid fa-xmark remove-from-wishlist" data-product-name="<?php echo esc_html($product->get_name()); ?>" data-wishlist-id="<?php echo esc_html($item->id); ?>"></i>
                                            </td>
                                            <td>
                                                <?php
                                                if($product->get_type() === "grouped" || $product->get_type() === "variable" ){
                                                    ?>
                                                    <div class="main__btn coupon__btn" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                    <a href="<?php echo esc_url($product->get_permalink()); ?>">
                                                            Select Options
                                                    </a>
                                                    </div>
                                                    <?php
                                                }else{
                                                    if($stock_quantity>0 || $product->get_stock_status() == 'instock') {
                                                        ?>
                                                        <div class="main__btn coupon__btn add-to-cart product-quantity" data-site-url="<?php echo esc_url(get_site_url());?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>" data-product-name="<?php echo esc_attr($product->get_name()); ?>">
                                                        <button>Add To Cart</button>
                                                        </div>
                                                    
                                                        <?php
                                                    }
                                                    else {
                                                        ?>
                                                        <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                                        <button disabled>Add To Cart </button>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            
                                            </td>
                                        </tr>
                                        <?php
                                    } else {
                                        echo '<div class="col-lg-4 col-md-4 col-sm-6 col-12">';
                                        echo '<p>Product not found</p>';
                                        echo '</div>';
                                    }
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </section>
                <?php
            } else {
                echo '<div class = "wc-empty-cart-message">';
                echo '<div class = "woocommerce-info">';
                echo '<p>Your wishlist is empty.</p>';
                echo '</div>';
                echo '</div>';
                echo '<p class="return-to-shop">';
                echo '<a class="button empty-cart-btn explore__btn wc-backward<'. esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ).'" href="'. esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ).'">Return to shop</a>';
                echo '</p>';
            }
        } else {
            // Non-logged-in users: fetch wishlist items from localStorage (handled by JavaScript)
            ?>
            <section class="wishlist__table">
                <div class="npla__wishlist-message"></div>
                <div class="container">
                    <div class="table__wrapper">
                        <table>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th class="out__of-stock">Stock Status</th>
                                <th>Remove</th>
                                <th></th>
                            </tr>
                            <tbody id="guest-wishlist-items">
                                <!-- Wishlist items for guests will be injected here by JS -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <section class="wishlist__table-small">
                    <div class="npla__wishlist-message"></div>
                    <div class="container-fluid">
                        <ul id="guest__wishlist-items-mobile" class="wishlist__table-content">

                        </ul>
                    </div>
            </section>
            <?php
        }
        return ob_get_clean();
    }

}