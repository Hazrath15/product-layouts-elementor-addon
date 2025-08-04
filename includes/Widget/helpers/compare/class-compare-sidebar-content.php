<?php
if (!defined('ABSPATH')) {
    exit;
}
/**
 * Class NPLA_Compare_Sidebar_Content
 *
 * This class handles the compare sidebar content.
 */
class NPLA_Compare_Sidebar_Content {
    
    public function __construct() {
        add_action('wp_ajax_get_compare_sidebar', [$this, 'npla_get_compare_sidebar']);
        add_action('wp_ajax_nopriv_get_compare_sidebar', [$this, 'npla_get_compare_sidebar']);
    }

    public function npla_get_compare_sidebar() {
        // Instantiate the other class
        $compare_page = new NTPLA_Compare_Page_Content();

        // Call its method
        echo $compare_page->npla_display_compare_page_content();
        wp_die();
    }
}