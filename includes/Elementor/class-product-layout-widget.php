<?php

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class NTPLA_Widget extends Widget_Base {

    public function get_name() {
        return 'product_layouts';
    }

    public function get_title() {
        return __('NT Product Layouts', 'product-layouts-elementor-addon');
    }

    public function get_icon() {
        return 'eicon-products';
    }

    public function get_categories() {
        return ['general'];
    }

    public function _register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => __('Settings', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'layout_type',
            [
                'label' => __('Layout Type', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'grid' => __('Grid', 'product-layouts-elementor-addon'),
                    'list' => __('List', 'product-layouts-elementor-addon'),
                ],
                'default' => 'grid',
            ]
        );

        $this->add_control(
            'products_per_page',
            [
                'label' => __('Products Per Page', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 50,
                'default' => 8,
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_content_query',
            [
                'label' => __('Query', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'product_source',
            [
                'label' => __('Product Source', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'current_query' => __('Current Query', 'product-layouts-elementor-addon'),
                    'latest' => __('Latest Products', 'product-layouts-elementor-addon'),
                    'sale' => __('Sale', 'product-layouts-elementor-addon'),
                    'featured' => __('Featured', 'product-layouts-elementor-addon'),
                    'manual' => __('Manual Selection', 'product-layouts-elementor-addon'),
                    'related' => __('Related Products', 'product-layouts-elementor-addon'),
                    'upsells' => __('Upsells', 'product-layouts-elementor-addon'),
                    'cross_sells' => __('Cross-Sells', 'product-layouts-elementor-addon'),
                ],
                'default' => 'latest',
            ]
        );

        $this->add_control(
            'manual_products',
            [
                'label' => __('Select Products', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_products_list(),
                'multiple' => true,
                'condition' => [
                    'product_source' => 'manual',
                ],
            ]
        );

        $this->add_control(
            'related_products_note',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => __('<strong>Note:</strong> The Related Products Query is available when creating a Single Product template.', 'product-layouts-elementor-addon'),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'product_source' => 'related',
                ],
            ]
        );

        $this->add_control(
            'upsells_note',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => __('<strong>Note:</strong> The Upsells Query is available when creating a Single Product template.', 'product-layouts-elementor-addon'),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'product_source' => 'upsells',
                ],
            ]
        );

        $this->add_control(
            'cross_sells_note',
            [
                'type' => Controls_Manager::RAW_HTML,
                'raw' => __('<strong>Note:</strong> The Cross-Sells Query is available when creating a Cart page', 'product-layouts-elementor-addon'),
                'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                'condition' => [
                    'product_source' => 'cross_sells',
                ],
            ]
        );

        $this->add_control(
            'include_by',
            [
                'label' => __('Include By', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT2,
                'options' => [
                    'term'   => __('Term', 'product-layouts-elementor-addon'),
                    'author' => __('Author', 'product-layouts-elementor-addon'),
                ],
                'multiple' => true,
                'label_block' => true,
            ]
        );
        
        $this->add_control(
            'include_terms',
            [
                'label' => __('Term', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_product_taxonomies(), // Function to fetch categories/taxonomies
                'multiple' => true,
                'label_block' => true,
                'condition' => [
                    'include_by' => 'term',
                ],
                'description' => __('Terms are items in a taxonomy. The available taxonomies are: Categories, Tags, Formats, and custom taxonomies.', 'product-layouts-elementor-addon'),
            ]
        );
        
        $this->add_control(
            'include_authors',
            [
                'label' => __('Author', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT2,
                'options' => $this->get_authors_list(), // Function to fetch authors
                'multiple' => true,
                'label_block' => true,
                'condition' => [
                    'include_by' => 'author',
                ],
            ]
        );
        
        

        $this->add_control(
            'orderby',
            [
                'label' => __('Order By', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'date' => __('Date', 'product-layouts-elementor-addon'),
                    'title' => __('Title', 'product-layouts-elementor-addon'),
                    'price' => __('Price', 'product-layouts-elementor-addon'),
                    'popularity' => __('Popularity', 'product-layouts-elementor-addon'),
                    'rating' => __('Rating', 'product-layouts-elementor-addon'),
                    'rand' => __('Random', 'product-layouts-elementor-addon'),
                ],
                'default' => 'date',
            ]
        );

        $this->add_control(
            'order',
            [
                'label' => __('Order', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'asc' => __('ASC', 'product-layouts-elementor-addon'),
                    'desc' => __('DESC', 'product-layouts-elementor-addon'),
                ],
                'default' => 'desc',
            ]
        );



        $this->end_controls_section();
    }

    private function get_products_list() {
        $products = [];
        $query = new WP_Query([
            'post_type'      => 'product',
            'posts_per_page' => -1,
        ]);
    
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $products[get_the_ID()] = get_the_title();
            }
            wp_reset_postdata();
        }
    
        return $products;
    }

    private function get_product_taxonomies() {
        $taxonomies = ['product_cat', 'product_tag']; // Add more custom taxonomies if needed
        $options = [];
    
        foreach ($taxonomies as $taxonomy) {
            $terms = get_terms([
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            ]);
    
            if (!empty($terms) && !is_wp_error($terms)) {
                foreach ($terms as $term) {
                    $options[$term->term_id] = ucfirst($taxonomy) . ': ' . $term->name;
                }
            }
        }
    
        return $options;
    }
    
    
    private function get_authors_list() {
        $users = get_users([
            'who' => 'authors',
        ]);
    
        $options = [];
        if (!empty($users)) {
            foreach ($users as $user) {
                $options[$user->ID] = $user->display_name;
            }
        }
    
        return $options;
    }
    
    

    protected function render() {
        $settings = $this->get_settings_for_display();
        $layout = isset($settings['layout_type']) ? esc_attr($settings['layout_type']) : 'grid';
        $products_per_page = isset($settings['products_per_page']) ? intval($settings['products_per_page']) : 8;
        $product_source = isset($settings['product_source']) ? esc_attr($settings['product_source']) : 'latest';
        $orderby = isset($settings['orderby']) ? esc_attr($settings['orderby']) : 'date';
        $order = isset($settings['order']) ? esc_attr($settings['order']) : 'desc';
    
        $args = [
            'post_type'      => 'product',
            'posts_per_page' => $products_per_page,
            'orderby'        => $orderby,
            'order'          => $order,
        ];

         // Handle WooCommerce specific ordering keys
        if ($orderby === 'price') {
            $args['meta_key'] = '_price';
            $args['orderby'] = 'meta_value_num';
        } elseif ($orderby === 'popularity') {
            $args['meta_key'] = 'total_sales';
            $args['orderby'] = 'meta_value_num';
        } elseif ($orderby === 'rating') {
            $args['meta_key'] = '_wc_average_rating';
            $args['orderby'] = 'meta_value_num';
        }

        if (!empty($settings['include_by']) && in_array('term', $settings['include_by']) && !empty($settings['include_terms'])) {
            $args['tax_query'] = [
                'relation' => 'OR', // Allows matching any of the taxonomies
            ];
        
            $taxonomies = ['product_cat', 'product_tag']; // Add more if needed
        
            foreach ($taxonomies as $taxonomy) {
                $args['tax_query'][] = [
                    'taxonomy' => $taxonomy,
                    'field'    => 'term_id',
                    'terms'    => $settings['include_terms'],
                    'operator' => 'IN',
                ];
            }
        }
        

        if (!empty($settings['include_by']) && in_array('author', $settings['include_by']) && !empty($settings['include_authors'])) {
            $args['author__in'] = $settings['include_authors'];
        }

        // Handle different product sources
        if ($product_source === 'sale') {
            $args['meta_query'] = [
                [
                    'key'     => '_sale_price',
                    'value'   => 0,
                    'compare' => '>',
                    'type'    => 'NUMERIC',
                ]
            ];
        } elseif ($product_source === 'featured') {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'product_visibility',
                    'field'    => 'name',
                    'terms'    => 'featured',
                ]
            ];
        } elseif ($product_source === 'manual' && !empty($settings['manual_products'])) {
            $args['post__in'] = $settings['manual_products'];
            $args['orderby'] = 'post__in';
        } elseif ($product_source === 'related') {
            global $product;
            // Check if we are in a single product page
            if (!is_singular('product')) {
                return; // Stop execution to prevent empty queries
            }
            if ($product) {
                $args['post__in'] = wc_get_related_products($product->get_id(), $products_per_page);
            }
        } if ($product_source === 'upsells') {
            global $product;
        
            // Check if we are in a single product page
            if (!is_singular('product')) {
                return; // Stop execution to prevent empty queries
            }
        
            // Ensure product object is available
            if (empty($product)) {
                $product_id = get_the_ID();
                $product = wc_get_product($product_id);
            }
        
            if (!empty($product)) {
                $upsell_ids = $product->get_upsell_ids();
                if (!empty($upsell_ids)) {
                    $args['post__in'] = $upsell_ids;
                }
            }
        } elseif ($product_source === 'cross_sells') {
            global $product;
            if(!is_cart()) {
                return; // Stop execution to prevent empty queries
            }
            if (empty($product)) {
                $product_id = get_the_ID();
                $product = wc_get_product($product_id);
            }
            if (!empty($product)) {
                $crossell_ids = $product->get_cross_sell_ids();
                if (!empty($crossell_ids)) {
                    $args['post__in'] = $crossell_ids;
                }
            }
        }
    
        $query = new WP_Query($args);
        ?>
    
        <?php if ($query->have_posts()) : ?>
            <div class="pla-products pla-layout-<?php echo esc_attr($layout); ?>">
                <?php while ($query->have_posts()) : $query->the_post(); global $product; ?>
                    <div class="pla-product">
                        <a href="<?php echo esc_url(get_permalink()); ?>">
                            <?php echo get_the_post_thumbnail(get_the_ID(), 'medium'); ?>
                        </a>
                        <h3><?php echo esc_html(get_the_title()); ?></h3>
                        <span class="price"><?php echo wp_kses_post($product->get_price_html()); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    
        <?php wp_reset_postdata();
    }
    
}

// Register widget
add_action('elementor/widgets/register', function ($widgets_manager) {
    $widgets_manager->register(new NTPLA_Widget());
});
