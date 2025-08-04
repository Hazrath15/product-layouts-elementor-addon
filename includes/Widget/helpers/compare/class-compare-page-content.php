<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NTPLA_Compare_Page_Content
 *
 * This class is responsible for generating the content of the compare page.
 */
class NTPLA_Compare_Page_Content {

    use Check_Compare_Table_Helper_Trait;
    public function __construct() {
        add_shortcode('npla_addon_products_compare', [$this, 'npla_display_compare_page_content'], 50, 0);
    }

    // Shortcode to display compare page
    function npla_display_compare_page_content() {

        ob_start(); 
        $compare_list = isset($_COOKIE['npla_compare_list']) 
        ? json_decode(sanitize_text_field(wp_unslash($_COOKIE['npla_compare_list'])), true) 
        : array();

        $current_site_product_ids = array();
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'fields' => 'ids'
        );
        $query = new WP_Query($args);
        if ($query->have_posts()) {
            $current_site_product_ids = $query->posts;
        }
        wp_reset_postdata();

        $compare_list = array_intersect($compare_list, $current_site_product_ids);

        if (empty($compare_list)) {
            return '<div class = "wc-empty-cart-message"><div class = "woocommerce-info"><p>No products to compare.</p></div></div> <p class="return-to-shop"><a class="button empty-cart-btn explore__btn wc-backward<'. esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ).'" href="'. esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ).'">Return to shop</a></p>';
        }
        ?>
        <section class="compare__table">
            <div class="">

                <div class="compare__table-wrapper table-responsive">
                    <table>
                            <!-- Row for product images -->
                            <tr class="row">
                                <th class="col">Product</th>
                                <?php
                                    foreach($compare_list as $product_id) { 
                                        $product = wc_get_product($product_id);
                                        $category_ids = $product->get_category_ids();
                                        $categories = [];
                                        foreach ($category_ids as $id) {
                                            $categories[] = get_term($id)->name;
                                        }
                                ?>
                                <td class="col">
                                    <div class="product__top">
                                        <div class="product__remove">
                                            <button class="wpc-delete-button" data-product-id="<?php echo esc_html( $product_id ); ?>"><i class="ri-close-line"></i></button> 
                                        </div>
                                        <div><?php echo wp_kses_post(( $product->get_image('small') )) ; ?></div>
                                        <div class="f__p-content">
                                            <span><?php echo esc_attr(implode(', ', $categories)); ?></span>
                                            <h6><a href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h6>
                                        </div>
                                    </div>
                                </td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                <td class="col">
                                    <div  class="image__placeholder compare__product-btn"></div>
                                    <!-- Popup Modal for Compare Product  -->
                                    <div id="compareProductOverlay" class="compare__product-overlay"></div>
                                    <div id="compareProductPopup" class="compare__product-popup">
                                        <button id="closePopup" class="close-popup-btn">&times;</button>
                                        <div class="compare__popup-content">

                                        <input type="text" class="npla__compare-search" placeholder="Search for a product...">
                                        <?php
                                        $user_id = get_current_user_id();
                                        $args = array(
                                            'post_type'      => 'product',
                                            'posts_per_page' => -1 
                                        );
                                        $loop = new WP_Query($args);

                                        if ($loop->have_posts()) : ?>
                                            <div class="npla_product-table wishlist__table-style">
                                                <div class="table__wrapper">
                                                    <table class="compare__product-table">
                                                        <tr>
                                                            <th>Product</th>
                                                            <th>Price</th>
                                                            <th>Compare</th>
                                                        </tr>
                                                        <?php while ($loop->have_posts()) : $loop->the_post(); 
                                                            global $product;

                                                            // Get product data
                                                            $product_id = $product->get_id();
                                                            $product_name = get_the_title();
                                                            $product_price = $product->get_price_html();
                                                            $product_image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'thumbnail');

                                                            // Check if the product is already in the compare list
                                                            if (!$this->npla_is_product_in_compare_list($user_id, $product_id)) : ?>
                                                                <tr class="table__content">
                                                                    <td>
                                                                        <div class="product__content">
                                                                            <img src="<?php echo esc_url($product_image[0]); ?>" alt="<?php echo esc_attr($product_name); ?>">
                                                                            <h5><?php echo esc_attr($product_name); ?></h5>
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo $product_price; ?></td>
                                                                    <td>
                                                                    <button class="wpc-compare-button wpc-tooltip-cart" data-product-id="<?php echo esc_attr($product_id); ?>" data-tooltip="Add to Compare"><i class="ri-shuffle-line"></i></button>
                                                                    </td>
                                                                </tr>
                                                            <?php endif; ?>
                                                        <?php endwhile; ?>
                                                    </table>   
                                                </div>
                                            </div>

                                        <?php 
                                            wp_reset_postdata();
                                        else : 
                                            echo '<p>No products found.</p>';
                                        endif;
                                        ?>
                                        </div>

                                    </div>
                                </td>
                                <?php } ?>
                            </tr>

                            <!-- Row for price -->
                            <tr class="row">
                                <th class="col">Price</th>
                                <?php 
                                    foreach($compare_list as $product_id){
                                        $product = wc_get_product($product_id);
                                ?>
                                <td class="col"><span class="compare__price"><?php echo wp_kses_post($product->get_price_html()); ?></span></td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                    <td class="col"></td>
                                <?php } ?>
                            </tr>

                            <!-- Row for availability -->
                            <tr class="row">
                                <th class="col">Availability</th>
                                <?php 
                                    foreach($compare_list as $product_id){
                                        $product = wc_get_product($product_id);
                                        $stock_status = $product->get_stock_status();
                                        if ($stock_status === 'instock') {
                                            $availablity = 'In Stock';
                                        } elseif ($stock_status === 'outofstock') {
                                            $availablity = 'Out of Stock';
                                        } elseif ($stock_status === 'onbackorder') {
                                            $availablity = 'On Back Order';
                                        }
                                ?>
                                <td class="col"><?php echo esc_html($availablity); ?></td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                    <td class="col"></td>
                                <?php } ?>
                            </tr>

                            <!-- Row for rating -->
                            <tr class="row">
                                <th class="col">Rating</th>
                                <?php 
                                    foreach($compare_list as $product_id){
                                        $product = wc_get_product($product_id);
                                        $average_rating = number_format($product->get_average_rating(),1);
                                ?>
                                <td class="col">
                                    <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M8.09476 0.928611C8.45468 0.161808 9.54532 0.161809 9.90524 0.928613L11.8634 5.10055C12.0051 5.40243 12.288 5.61382 12.6177 5.66418L17.0762 6.34539C17.8808 6.46832 18.2093 7.44969 17.6409 8.03227L14.3525 11.4027C14.1308 11.6299 14.0302 11.9488 14.0813 12.262L14.8488 16.9676C14.9832 17.7914 14.1086 18.4076 13.3781 18.0037L9.48379 15.851C9.18273 15.6846 8.81727 15.6846 8.51621 15.851L4.62194 18.0037C3.89137 18.4076 3.0168 17.7914 3.15119 16.9676L3.91875 12.262C3.96985 11.9488 3.8692 11.6299 3.64755 11.4027L0.359076 8.03227C-0.209335 7.44969 0.119202 6.46832 0.923799 6.34539L5.38235 5.66418C5.71201 5.61382 5.99486 5.40243 6.13656 5.10055L8.09476 0.928611Z" fill="#FDB022"/>
                                    </svg>(<?php echo esc_html($average_rating); ?>)
                                </td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                    <td class="col"></td>
                                <?php } ?>
                            </tr>

                            <!-- Row for brand -->
                            <tr class="row">
                                <th class="col">Brand</th>
                                <?php 
                                    foreach($compare_list as $product_id){
                                        $brands = wp_get_post_terms($product_id, 'product_brand');
                                        $brand_attributes = [];
                                        foreach($brands as $brand){
                                            $brand_attributes[] = $brand->name;
                                        }
                                ?>
                                <td class="col"><?php echo esc_attr((!$brand_attributes)? '-' : implode(', ', $brand_attributes)); ?></td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                    <td class="col"></td>
                                <?php } ?>
                            </tr>

                            <!-- Row for actions -->
                            <tr class="row">
                                <th class="col"></th>
                                <?php 
                                    foreach($compare_list as $product_id){
                                        $product = wc_get_product($product_id);
                                        $stock_status = $product->get_stock_status();
                                        if ($stock_status === 'instock') {
                                            $availablity = 'In Stock';
                                        } elseif ($stock_status === 'outofstock') {
                                            $availablity = 'Out of Stock';
                                        } elseif ($stock_status === 'onbackorder') {
                                            $availablity = 'On Back Order';
                                        }
                                ?>
                                <td class="col">
                                    <?php if($product->get_type() === "grouped" || $product->get_type() === "variable" ){ ?>
                                        <div class="compare__btn" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                            <a href="<?php echo esc_url($product->get_permalink()); ?>">Select Option</a>
                                        </div>
                                    <?php } else { ?>
                                    <?php if($stock_status === 'instock' || $stock_status === 'onbackorder'){ ?>
                                        <div class="compare__btn add-to-cart product-quantity" data-site-url="<?php echo esc_url(get_site_url());?>" data-product-id="<?php echo esc_attr($product->get_id()); ?>" data-product-name="<?php echo esc_attr($product->get_name()); ?>">
                                            <button>Add To Cart</button>
                                        </div>
                                    <?php }else { ?>
                                        <div class="button__disabled" data-product-id="<?php echo esc_attr($product->get_id()); ?>">
                                            <button disabled>Add To Cart</button>
                                        </div>
                                    <?php } 
                                        }
                                    ?>
                                </td>
                                <?php } ?>
                                <?php if(count($compare_list)<3){ ?>
                                    <td class="col"></td>
                                <?php } ?>
                            </tr>
                        </table>
                    </div>
                </div>

        </section>
        <?php
        return ob_get_clean();
    }
}