<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Layout_Grid {

    private $settings;
    public $query;
    private $args;

    public function __construct( $settings, $query, $args ) {
        $this->settings = $settings;
        $this->query = $query;
        $this->args = $args;
    }
    private function get_layout_name() {
        // You can return a layout name dynamically or from settings
        return isset($this->settings['layout']) ? $this->settings['layout'] : 'grid';
    }

    public function render() {
        $number_column = isset($this->settings['number_of_column']) ? $this->settings['number_of_column'] : 3; 
        $number_column_tablet = isset($this->settings['number_of_column_tablet']) ? $this->settings['number_of_column_tablet'] : 2;  
        $number_column_mobile = isset($this->settings['number_of_column_mobile']) ? $this->settings['number_of_column_mobile'] : 1;  
        $ajax_args = [
            'number_of_column' => $number_column,
            'number_of_column_tablet' => $number_column_tablet,
            'number_of_column_mobile' => $number_column_mobile,
            'layout'  => 'list',
            'settings' => $this->settings,
        ];
        ?>
        <div class="pla-products pla-layout-grid">
            <div class="container-fluid">
                <div class="row grid-view">
                    <?php while ($this->query->have_posts()) : $this->query->the_post(); global $product; ?>
                        <div class="col-xl-<?php echo esc_attr(ceil(12/$number_column)); ?> col-lg-<?php echo esc_attr(ceil(12/$number_column)); ?> col-md-<?php echo esc_attr(ceil(12/$number_column_tablet)); ?> col-sm-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> col-<?php echo esc_attr(ceil(12/$number_column_mobile)); ?> grid-view-single-item">
                            <?php
                            // Render the layout style
                            Style_Renderer::render( $this->get_layout_name(), $this->settings['style_type'], $this->settings, $product );
                            ?>
                        </div>
                    <?php endwhile; ?>
                </div>
                <?php if( $this->settings['show_products_pagination'] ) { ?>
                    <?php if ($this->settings['pagination_type'] === 'load_more' || $this->settings['pagination_type'] === 'infinite_scroll') : ?>
                        <?php if ($this->query->max_num_pages > 1) : ?>
                        <div class="load-more-container">
                            <?php
                                $icon_html = '';
                                $icon = $this->settings['load_more_button_icon'];
                                if ($this->settings['load_more_button_type'] !== 'text' && !empty($this->settings['load_more_button_icon']['value'])) {
                                    $icon_html = '<i class="' . esc_attr( $icon['value'] ) . '"></i>';
                                }
                            ?>
                            <button class="load-more-button product-layout-content-load-button"
                                data-page="1"
                                data-max-pages="<?php echo esc_attr($this->query->max_num_pages); ?>"
                                data-html="<?php echo esc_attr($icon_html); ?>"
                                data-args='<?php echo json_encode($this->args); ?>'
                                data-ajaxargs='<?php echo wp_json_encode($ajax_args); ?>'
                                data-nonce="<?php echo esc_attr(wp_create_nonce('load_more_products')); ?>"
                                data-infinite="<?php echo $this->settings['pagination_type'] === 'infinite_scroll' ? 'true' : 'false'; ?>">
                                <?php
                                    if ($this->settings['load_more_button_type'] === 'icon') {
                                        echo ($icon_html);
                                    } elseif ($this->settings['load_more_button_type'] === 'icon_text') {
                                        echo ' <span class="load-more-text">' . esc_html($this->settings['load_more_button_text']) . '</span>' . ($icon_html);
                                    } else {
                                        echo '<span class="load-more-text">' . esc_html($this->settings['load_more_button_text']) . '</span>';
                                    }
                                ?>
                            </button>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php } ?>
            </div>
        </div>
        <?php

    }
}
?>