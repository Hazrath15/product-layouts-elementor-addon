<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Abstract class for all layout's styles.
 */
abstract class Abstract_Layout_Style {

    use Cart_Button_Render_Helper_Trait;
    use Wishlist_Button_Render_Helper_Trait;
    protected $settings;
    protected $product;
    
    public function __construct( $settings, $product ) {
        $this->product = $product;
        $this->settings = $settings;
    }

    abstract public function render();
}
