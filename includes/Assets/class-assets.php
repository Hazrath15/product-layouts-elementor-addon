<?php

class NTPLA_Assets {
	public function __construct() {
		
		add_action( 'wp_enqueue_scripts', array( $this, 'load_frontend_assets' ) );
		
	}


	public function load_frontend_assets() {

		wp_enqueue_style( 'font-awesome-style', NTPLA_PLUGIN_URL . 'assets/css/all.min.css', array(), '6.7.2', 'all');
		wp_enqueue_style( 'ntpla-bootstrap-style', NTPLA_PLUGIN_URL . 'assets/css/bootstrap.min.css', array(), '5.3.5', 'all' );
		wp_enqueue_style( 'ntpla-datatables-style', NTPLA_PLUGIN_URL . 'assets/css/datatables.min.css', array(), '2.2.2', 'all' );
		wp_enqueue_style( 'ntpla-swiper-style', NTPLA_PLUGIN_URL . 'assets/css/swiper-bundle.min.css', array(), '7.4.1', 'all' );
		wp_enqueue_style( 'product-layout-addon', NTPLA_PLUGIN_URL . 'assets/css/style.css' );
		wp_enqueue_script( 'font-awesome-script', NTPLA_PLUGIN_URL . 'assets/js/all.min.js', array(), '6.7.2', 'all' );
		wp_enqueue_script( 'ntpla-bootstrap-script', NTPLA_PLUGIN_URL . 'assets/js/bootstrap.min.js', array(), '5.3.5', 'all' );
		wp_enqueue_script( 'ntpla-datatables-script', NTPLA_PLUGIN_URL . 'assets/js/datatables.min.js', array(), '2.2.2', 'all' );
		wp_enqueue_script( 'ntpla-swiper-script', NTPLA_PLUGIN_URL . 'assets/js/swiper-bundle.min.js', array(), '7.4.1', 'all' );
		wp_enqueue_script( 'ntpla-main-script', NTPLA_PLUGIN_URL . 'assets/js/addon-main.js', ['jquery'], null, true);
		wp_localize_script('ntpla-main-script', 'load_more_params', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('load_more_nonce'),
		]);
		wp_enqueue_script( 'ntpla-wishlist-ajax-script', NTPLA_PLUGIN_URL . 'assets/js/wishlist-ajax.js', ['jquery'], null, true);
		wp_localize_script('ntpla-wishlist-ajax-script', 'wishlist_ajax_params', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('load_more_nonce'),
			'is_user_logged_in' => is_user_logged_in() ? 1 : 0,
		]);
		wp_enqueue_script( 'ntpla-compare-ajax-script', NTPLA_PLUGIN_URL . 'assets/js/compare-ajax.js', ['jquery'], null, true);
		wp_localize_script('ntpla-compare-ajax-script', 'compare_ajax_params', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('load_more_nonce'),
			'is_user_logged_in' => is_user_logged_in() ? 1 : 0,
		]);
		wp_enqueue_script( 'ntpla-quick-view-ajax-script', NTPLA_PLUGIN_URL . 'assets/js/quick-view-ajax.js', ['jquery'], null, true);
		wp_localize_script('ntpla-quick-view-ajax-script', 'quick_view_ajax_params', [
			'ajax_url' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('load_more_nonce'),
		]);
	}
}
