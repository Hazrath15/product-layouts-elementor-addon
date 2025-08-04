<?php
/**
 * Plugin Name: Product Layouts Elementor Addon
 * Requires Plugins: elementor, woocommerce
 * Description: Custom Elementor widget to display WooCommerce products in different layouts.
 * Version: 1.0.0
 * Author: Eleas Kanchon
 * Author URI: https://github.com/Eleaswebdev
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: product-layouts-elementor-addon
 */

if (!defined('ABSPATH')) {
    exit;  // Exit if accessed directly
}

// Define constants
define('NTPLA_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('NTPLA_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load dependencies
require_once NTPLA_PLUGIN_PATH . 'includes/class-loader.php';

NTPLA_Loader::init();

// Activation & Deactivation Hooks test change
register_activation_hook(__FILE__, ['NTPLA_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['NTPLA_Deactivator', 'deactivate']);

