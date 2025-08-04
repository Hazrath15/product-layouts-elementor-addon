<?php

if (!defined('ABSPATH')) {
    exit;
}

class NTPLA_Loader {
    public static function init() {
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-check-compare-table-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-wishlist-page-generator-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-compare-page-generator-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-wishlist-page-remove-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-compare-page-remove-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Database/trait-create-wishlist-table-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Database/trait-delete-wishlist-table-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/wishlist/class-wishlist-page-content.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/compare/class-compare-page-content.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/class-activator.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/class-deactivator.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Assets/class-assets.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/class-layout-renderer.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-brand-options-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-category-options-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-cart-button-render-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-wishlist-button-render-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-compare-button-render-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-quick-view-button-render-helper.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/traits/trait-check-wishlist-table-helper.php';

        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/class-ajax-functions.php';

        //Templates
        require_once NTPLA_PLUGIN_PATH . 'includes/templates/class-sidebar-display.php';

        //Helper Classes 
        require_once NTPLA_PLUGIN_PATH . 'includes/Database/trait-add-to-wishlist-handler.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Database/class-remove-from-wishlist-handler.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/wishlist/class-add-to-wishlist.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/wishlist/class-wishlist-sidebar-content.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/wishlist/class-wishlist-button.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/compare/class-add-to-compare.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/compare/class-compare-sidebar-content.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/compare/class-compare-button.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/quick-view/class-quick-view-button.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/quick-view/class-quick-view-modal-content.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/quick-view/class-quick-view-ajax-action.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/helpers/quick-view/class-quick-view-modal.php';
        

        //Styles Controller
        require_once NTPLA_PLUGIN_PATH . 'includes/styles/class-abstract-layout-style.php';
        require_once NTPLA_PLUGIN_PATH . 'includes/styles/class-style-renderer.php';

        new NTPLA_Assets();
        new NTPLA_Ajax_Action();
        new NPLA_Add_To_Wishlist();
        new NPLA_Wishlist_Button();
        new NPLA_Wishlist_Page_Content();
        new NPLA_Remove_From_Wishlist_Handler();
        new NPLA_Add_To_Compare();
        new NPLA_Compare_Button();
        new NTPLA_Compare_Page_Content();
        new NTPLA_Quick_View_Ajax_Action();
        new NTPLA_Quick_View_Modal();
        new NPLA_Quick_View_Button();
        new NTPLA_Sidebar_Display();
        new NPLA_Wishlist_Sidebar_Content();
        new NPLA_Compare_Sidebar_Content();

        add_action('plugins_loaded', [__CLASS__, 'check_elementor']);
    }

    public static function check_elementor() {
        if (!did_action('elementor/loaded')) {
            add_action('admin_notices', function () {
                echo '<div class="notice notice-error"><p><strong>Product Layouts Addon:</strong> Elementor is not active. Please install and activate Elementor.</p></div>';
            });
            return;
        }

        add_action('elementor/widgets/register', [__CLASS__, 'register_elementor_widget']);
    }

    public static function register_elementor_widget($widgets_manager) {
        require_once NTPLA_PLUGIN_PATH . 'includes/Widget/class-product-layout-widget.php';
        $widgets_manager->register(new NTPLA_Widget());
    }
}


