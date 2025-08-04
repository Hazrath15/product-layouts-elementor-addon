<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_Tab {
    
    private $settings;
    public $query;
    private $args;

    public function __construct( $settings, $query, $args ) {
        $this->settings = $settings;
        $this->query = $query;
        $this->args = $args;
    }
    public function render() {
        $number_column = isset($this->settings['number_of_column']) ? $this->settings['number_of_column'] : 3; 
        $number_column_tablet = isset($this->settings['number_of_column_tablet']) ? $this->settings['number_of_column_tablet'] : 2;  
        $number_column_mobile = isset($this->settings['number_of_column_mobile']) ? $this->settings['number_of_column_mobile'] : 1;  
        $ajax_args = [
            'number_of_column' => $number_column,
            'number_of_column_tablet' => $number_column_tablet,
            'number_of_column_mobile' => $number_column_mobile,
            'settings' => $this->settings,
        ];
        ?>
        <div class="product-layout-tab-view">
            <div class="container-fluid">
                <div class="product-layouts-tab-area">
                    <div class="tab">
                        <?php foreach ( $this->settings['tab_labels'] as $index => $tab ) : 
                            $tab_label = ''; // Start with empty

                            // 1. Use Custom Label if enabled
                            if ( isset( $tab['enable_custom_tab_name'] ) && $tab['enable_custom_tab_name'] === 'yes' && ! empty( $tab['label'] ) ) {
                                $tab_label = $tab['label'];
                            }

                            // 2. Otherwise, fallback to term name for brands/categories
                            elseif ( $tab['product_layout_type'] === 'product_brand' && ! empty( $tab['product_brands'] ) ) {
                                $term = get_term( (int) $tab['product_brands'], 'product_brand' );
                                if ( $term && ! is_wp_error( $term ) ) {
                                    $tab_label = $term->name;
                                }
                            } elseif ( $tab['product_layout_type'] === 'product_cat' && ! empty( $tab['product_category'] ) ) {
                                $term = get_term( (int) $tab['product_category'], 'product_cat' );
                                if ( $term && ! is_wp_error( $term ) ) {
                                    $tab_label = $term->name;
                                }
                            }

                            // 3. Fallback if all else fails
                            if ( empty( $tab_label ) ) {
                                $tab_label = __( 'Tab', 'product-layouts-elementor-addon' );
                            }
                        ?>
                        <button class="tablinks active tab-link npla-tab-link" data-tab="<?php echo esc_attr( $index ); ?>">    
                            <?php echo esc_html( $tab_label ); ?>
                        </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="product-layout-tab-content">
                    <div class="product-layouts-tabs" 
                    data-tab-levels='<?php echo wp_json_encode( $this->settings['tab_labels'] ); ?>' data-ajax-args='<?php echo wp_json_encode( $ajax_args ); ?>'>
                        <div class="npla-tab-content">
                        <!-- Default content to be replaced by AJAX -->
                            <div class="loading">Loading...</div>
                        </div>
                        <?php
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}