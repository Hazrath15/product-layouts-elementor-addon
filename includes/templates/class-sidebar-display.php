<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Sidebar Display
 *
 */
class NTPLA_Sidebar_Display {

    function __construct() {
        add_action('wp_footer', [$this, 'npla_cart_add_sidebar_html']);
    }
    function npla_cart_add_sidebar_html() {
        ?>
        <div id="npla-sidebar-wrapper" class="npla-sidebar-wrapper">
            <div class="npla-sidebar-content">
                <div class="sibebar__header d-flex justify-content-between mt-20">
                <h5>Shopping Cart</h5>
                <button id="npla-close-sidebar"><i class="fa fa-close"></i></button>
                </div>
                <div id="npla-sidebar-items"></div>
            </div>
        </div>
        <?php
    }
}