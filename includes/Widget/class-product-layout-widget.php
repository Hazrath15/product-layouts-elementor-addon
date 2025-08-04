<?php

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

class NTPLA_Widget extends Widget_Base {
    use Brand_Options_Helper_Trait;
    use Category_Options_Helper_Trait;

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
                    'table' => __('Table', 'product-layouts-elementor-addon'),
                    'carrousel' => __('Carrousel', 'product-layouts-elementor-addon'),
                    'tab' => __('Tab', 'product-layouts-elementor-addon'),
                ],
                'default' => 'grid',
            ]
        );
        // Tab Labels
        $this->add_control(
            'tab_labels',
            [
                'label' => __( 'Tab Labels', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'product_layout_type',
                        'label' => __( 'Tab Layout', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::SELECT,
                        'options' => [
                            'product_type'   => __( 'Product Type', 'product-layouts-elementor-addon' ),
                            'product_brand'  => __( 'Product Brand', 'product-layouts-elementor-addon' ),
                            'product_cat'    => __( 'Product Category', 'product-layouts-elementor-addon' ),
                        ],
                        'default' => 'product_type',
                    ],
                    [
                        'name' => 'enable_custom_tab_name',
                        'label' => esc_html__( 'Custom Tab Name', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::SWITCHER,
                        'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
                        'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
                        'return_value' => 'yes',
                        'default' => '',
                        'condition' => [
                            'product_layout_type' => ['product_brand', 'product_cat'],
                        ],
                    ],
                    [
                        'name' => 'label',
                        'label' => __( 'Label', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::TEXT,
                        'default' => __( 'Tab Label', 'product-layouts-elementor-addon' ),
                        'label_block' => true,
                        'condition' => [
                            'enable_custom_tab_name' => 'yes',
                        ],
                    ],
                    [
                        'name' => 'product_type',
                        'label' => __( 'Product Type', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::SELECT,
                        'options' => [
                            'new_arrivals' => __( 'New Arrivals', 'product-layouts-elementor-addon' ),
                            'top_rated'    => __( 'Top Rated', 'product-layouts-elementor-addon' ),
                            'on_sale'      => __( 'On Sale', 'product-layouts-elementor-addon' ),
                            'best_selling' => __( 'Best Selling', 'product-layouts-elementor-addon' ),
                        ],
                        'default' => 'new_arrivals',
                        'condition' => [
                            'product_layout_type' => 'product_type',
                        ],
                    ],
                    [
                        'name' => 'product_category',
                        'label' => __( 'Select Category', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::SELECT,
                        'options' => $this->get_category_options(),
                        'default' => 'Category Name',
                        'condition' => [
                            'product_layout_type' => 'product_cat',
                        ],
                    ],
                    [
                        'name' => 'product_brands',
                        'label' => __( 'Select Brand', 'product-layouts-elementor-addon' ),
                        'type' => Controls_Manager::SELECT,
                        'options' => $this->get_brands(),
                        'default' => 'Brand Name',
                        'condition' => [
                            'product_layout_type' => 'product_brand',
                        ],
                    ],
                ],
                'default' => [
                    [
                        'label' => __( 'Tab 1', 'product-layouts-elementor-addon' ),
                        'product_type' => 'new_arrivals',
                    ],
                    [
                        'label' => __( 'Tab 2', 'product-layouts-elementor-addon' ),
                        'product_type' => 'top_rated',
                    ],
                ],
                'title_field' => '{{{ label }}}',
                'condition' => [
                    'layout_type' => 'tab',
                ],
            ]
        );

        $this->add_control(
            'style_type',
            [
                'label' => __('Choose Style', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'style-1' => __('Style 1', 'product-layouts-elementor-addon'),
                    'style-2' => __('Style 2', 'product-layouts-elementor-addon'),
                ],
                'default' => 'style-1',
            ]
        );
        $this->add_control(
			'show_products_pagination',
			[
				'label' => esc_html__( 'Show Pagination', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
                'condition' => [
                    'layout_type!' => ['table', 'carrousel'],
                ],
			]
		);
        $this->add_control(
            'enable_search',
            [
                'label' => __( 'Enable Search', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'product-layouts-elementor-addon' ),
                'label_off' => __( 'No', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );

        $this->add_control(
            'enable_pagination',
            [
                'label' => __( 'Enable Pagination', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'product-layouts-elementor-addon' ),
                'label_off' => __( 'No', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        $this->add_control(
            'products_per_page',
            [
                'label' => __('Products Per Page', 'product-layouts-elementor-addon'),
                'description' => __('Use -1 for all products for table view', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => -1,
                'max' => 50,
                'default' => 8,
                'condition' => [
                    'layout_type!' => 'tab',
                ],
            ]
        );
        $this->add_control(
            'products_per_tab',
            [
                'label' => __('Products Per Tab', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => -1,
                'max' => 50,
                'default' => 6,
                'condition' => [
                    'layout_type' => 'tab',
                ],
            ]
        );
        $this->add_control(
            'products_per_page_table',
            [
                'label' => __('Products Per Table Page', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 50,
                'default' => 5,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        $this->add_responsive_control(
            'number_of_column',
            [
                'label' => __('Number of Column', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'default' => 3,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'tablet_default' => 2,
                'mobile_default' => 1,
                'condition' => [
                    'layout_type' => ['grid', 'tab']
                ]
            ]
        );
        $this->add_responsive_control(
			'row_gap',
			[
				'label' => esc_html__( 'Row Gap', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 30,
				],
                'condition' => [
                    'layout_type!' => ['table', 'carrousel'],
                ],
				'selectors' => [
					'{{WRAPPER}} .grid-view' => 'row-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .list-view' => 'row-gap: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .tab-view' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
			'show_flash_sale_label',
			[
				'label' => esc_html__( 'Show Flash Sale Label', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
                'condition' => [
                    'layout_type!' => 'table',
                ],
			]
		);
        $this->add_control(
			'show_offer_label',
			[
				'label' => esc_html__( 'Show Offer Label', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
                'condition' => [
                    'layout_type!' => 'table',
                ],
			]
		);
        $this->add_control(
			'enable_add_to_cart_overlay',
			[
				'label' => esc_html__( 'Enable Cart Button Overlay', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => '',
                'condition' => [
                    'layout_type!' => 'table',
                ],
			]
		);
        $this->add_control(
			'show_category',
			[
				'label' => esc_html__( 'Show Category', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);
        $this->add_control(
			'show_brands',
			[
				'label' => esc_html__( 'Show Brands', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => '',
			]
		);
        $this->add_control(
			'show_title',
			[
				'label' => esc_html__( 'Show Title', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
        $this->add_control(
            'title_length',
            [
                'label' => __('Title Length', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'default' => 10,
                'condition' => [
                    'show_title' => 'yes',
                ],
            ]
        );
        $this->add_control(
			'show_price',
			[
				'label' => esc_html__( 'Show Price', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
        $this->add_control(
			'show_short_description',
			[
				'label' => esc_html__( 'Show Short Description', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => '',
                'condition' => [
                    'layout_type!' => 'table',
                ],
			]
		);
        $this->add_control(
            'short_description_length',
            [
                'label' => __('Short Description Length', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'default' => 8,
                'condition' => [
                    'show_short_description' => 'yes',
                    'layout_type!' => 'table',
                ],
            ]
        );
        $this->add_control(
			'show_description',
			[
				'label' => esc_html__( 'Show Description', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => '',
                'condition' => [
                    'layout_type!' => 'table',
                ],
			]
		);
        $this->add_control(
            'description_length',
            [
                'label' => __('Description Length', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'default' => 20,
                'condition' => [
                    'show_description' => 'yes',
                    'layout_type!' => 'table',
                ],
            ]
        );
        $this->add_control(
			'show_rating',
			[
				'label' => esc_html__( 'Show Rating', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
				'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
				'return_value' => 'yes',
				'default' => 'yes',
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
            'section_content_query',
            [
                'label' => __('Query', 'product-layouts-elementor-addon'),
                'condition' => [
                    'layout_type!' => 'tab',
                ],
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
                'options' => $this->get_product_taxonomies(), 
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
        $this->start_controls_section(
            'cart_button_section',
            [
                'label' => esc_html__( 'Cart Button', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'button_content_type',
            [
                'label' => esc_html__( 'Button Content Type', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_text',
                'options' => [
                    'icon_text' => esc_html__( 'Icon + Text', 'product-layouts-elementor-addon' ),
                    'icon_only' => esc_html__( 'Icon Only', 'product-layouts-elementor-addon' ),
                    'text_only' => esc_html__( 'Text Only', 'product-layouts-elementor-addon' ),
                ],
            ]
        );
        $this->add_control(
            'show_icons',
            [
                'label' => esc_html__( 'Show Icons', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
                'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'before',
                'options' => [
                    'before' => esc_html__( 'Before Text', 'product-layouts-elementor-addon' ),
                    'after' => esc_html__( 'After Text', 'product-layouts-elementor-addon' ),
                ],
                'condition' => [
                    'button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'cart_button_icon',
            [
                'label' => esc_html__( 'Cart Button Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-shopping-cart',
                    'library' => 'fa-solid',
                ],
            ]
        );
        $this->add_control(
            'variable_button_icon',
            [
                'label' => esc_html__( 'Variable Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-code-compare',
                    'library' => 'fa-solid',
                ],
            ]
        );
        $this->add_control(
            'group_button_icon',
            [
                'label' => esc_html__( 'Group Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
                ],
            ]
        );
        $this->add_control(
            'external_button_icon',
            [
                'label' => esc_html__( 'Group Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-up-right-from-square',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->end_controls_section();
        $this->start_controls_section(
            'wishlist_button_section',
            [
                'label' => esc_html__( 'Wishlist Button', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'wishlist_button_content_type',
            [
                'label' => esc_html__( 'Button Content Type', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_only',
                'options' => [
                    'icon_text' => esc_html__( 'Icon + Text', 'product-layouts-elementor-addon' ),
                    'icon_only' => esc_html__( 'Icon Only', 'product-layouts-elementor-addon' ),
                    'text_only' => esc_html__( 'Text Only', 'product-layouts-elementor-addon' ),
                ],
            ]
        );
        $this->add_control(
            'wishlist_show_icons',
            [
                'label' => esc_html__( 'Show Icons', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
                'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'wishlist_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'wishlist_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'before',
                'options' => [
                    'before' => esc_html__( 'Before Text', 'product-layouts-elementor-addon' ),
                    'after' => esc_html__( 'After Text', 'product-layouts-elementor-addon' ),
                ],
                'condition' => [
                    'wishlist_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'wishlist_button_icon',
            [
                'label' => esc_html__( 'Wishlist Button Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-heart',
                    'library' => 'fa-regular',
                ],
                'condition' => [
                    'wishlist_button_content_type!' => 'text_only',
                    'wishlist_show_icons' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'compare_button_section',
            [
                'label' => esc_html__( 'Compare Button', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'compare_button_content_type',
            [
                'label' => esc_html__( 'Button Content Type', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_only',
                'options' => [
                    'icon_text' => esc_html__( 'Icon + Text', 'product-layouts-elementor-addon' ),
                    'icon_only' => esc_html__( 'Icon Only', 'product-layouts-elementor-addon' ),
                    'text_only' => esc_html__( 'Text Only', 'product-layouts-elementor-addon' ),
                ],
            ]
        );
        $this->add_control(
            'compare_show_icons',
            [
                'label' => esc_html__( 'Show Icons', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
                'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'compare_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'compare_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'before',
                'options' => [
                    'before' => esc_html__( 'Before Text', 'product-layouts-elementor-addon' ),
                    'after' => esc_html__( 'After Text', 'product-layouts-elementor-addon' ),
                ],
                'condition' => [
                    'compare_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'compare_button_icon',
            [
                'label' => esc_html__( 'Compare Button Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-shuffle',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'compare_button_content_type!' => 'text_only',
                    'compare_show_icons' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'quick_view_button_section',
            [
                'label' => esc_html__( 'Quick View Button', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'quick_view_button_content_type',
            [
                'label' => esc_html__( 'Button Content Type', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'icon_only',
                'options' => [
                    'icon_text' => esc_html__( 'Icon + Text', 'product-layouts-elementor-addon' ),
                    'icon_only' => esc_html__( 'Icon Only', 'product-layouts-elementor-addon' ),
                    'text_only' => esc_html__( 'Text Only', 'product-layouts-elementor-addon' ),
                ],
            ]
        );
        $this->add_control(
            'quick_view_show_icons',
            [
                'label' => esc_html__( 'Show Icons', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => esc_html__( 'Show', 'product-layouts-elementor-addon' ),
                'label_off' => esc_html__( 'Hide', 'product-layouts-elementor-addon' ),
                'return_value' => 'yes',
                'default' => 'yes',
                'condition' => [
                    'quick_view_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'quick_view_icon_position',
            [
                'label' => esc_html__( 'Icon Position', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SELECT,
                'default' => 'before',
                'options' => [
                    'before' => esc_html__( 'Before Text', 'product-layouts-elementor-addon' ),
                    'after' => esc_html__( 'After Text', 'product-layouts-elementor-addon' ),
                ],
                'condition' => [
                    'quick_view_button_content_type' => 'icon_text',
                ],
            ]
        );
        $this->add_control(
            'quick_view_button_icon',
            [
                'label' => esc_html__( 'Quick View Button Icon', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-eye',
                    'library' => 'fa-regular',
                ],
                'condition' => [
                    'quick_view_button_content_type!' => 'text_only',
                    'quick_view_show_icons' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_content_pagination',
            [
                'label' => __('Pagination', 'product-layouts-elementor-addon'),
                'condition' => [
                    'show_products_pagination' => 'yes',
                    'layout_type!' => ['table', 'carrousel'],
                ]
            ]
        );
        $this->add_control(
            'pagination_type',
            [
                'label' => __('Pagination Type', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => __('None', 'product-layouts-elementor-addon'),
                    'infinite_scroll' => __('Infinite Scroll', 'product-layouts-elementor-addon'),
                    'load_more' => __('Load More', 'product-layouts-elementor-addon'),
                ],
                'default' => 'load_more',
                'condition' => [
                    'show_products_pagination' => 'yes',
                    'layout_type!' => 'tab',
                ],
            ]
        );
        $this->add_control(
            'load_more_button_type',
            [
                'label' => __('Load More Button Display', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'text'      => __('Text Only', 'product-layouts-elementor-addon'),
                    'icon'      => __('Icon Only', 'product-layouts-elementor-addon'),
                    'icon_text' => __('Icon + Text', 'product-layouts-elementor-addon'),
                ],
                'default' => 'text',
                'condition' => [
                    'pagination_type' => 'load_more',
                ],
            ]
        );

        $this->add_control(
            'load_more_button_text',
            [
                'label' => __('Load More Text', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Load More', 'product-layouts-elementor-addon'),
                'placeholder' => __('Enter button text', 'product-layouts-elementor-addon'),
                'condition' => [
                    'pagination_type' => 'load_more',
                    'load_more_button_type!' => 'icon',
                ],
            ]
        );

        $this->add_control(
            'load_more_button_icon',
            [
                'label' => __('Load More Icon', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-arrow-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'pagination_type' => 'load_more',
                    'load_more_button_type!' => 'text',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_content_carrosel',
            [
                'label' => __('Carrousel Settings', 'product-layouts-elementor-addon'),
                'condition' => [
                    'layout_type' => 'carrousel',
                ]
            ]
        );
        $this->add_responsive_control(
            'slides_to_show',
            [
                'label' => __('Slides to Show', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 10,
                'step' => 1,
                'default' => 3,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'tablet_default' => 2,
                'mobile_default' => 1,
            ]
        );

        $this->add_responsive_control(
            'slides_to_scroll',
            [
                'label' => __('Slides to Scroll', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 10,
                'step' => 1,
                'default' => 1,
                'devices' => [ 'desktop', 'tablet', 'mobile' ],
                'tablet_default' => 2,
                'mobile_default' => 1,
            ]
        );

        $this->add_control(
            'loop',
            [
                'label' => __('Enable Loop', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'product-layouts-elementor-addon'),
                'label_off' => __('No', 'product-layouts-elementor-addon'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __('Enable Autoplay', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'product-layouts-elementor-addon'),
                'label_off' => __('No', 'product-layouts-elementor-addon'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay_duration',
            [
                'label' => __('Autoplay Duration (ms)', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'min' => 100,
                'max' => 10000,
                'step' => 100,
                'default' => 3000,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'autoplay_speed',
            [
                'label' => __('Autoplay Speed (ms)', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::NUMBER,
                'default' => 3000,
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'show_arrows',
            [
                'label' => __('Show Navigation Arrows', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'product-layouts-elementor-addon'),
                'label_off' => __('Hide', 'product-layouts-elementor-addon'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'prev_arrow_icon',
            [
                'label' => __('Previous Arrow Icon', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa-solid fa-angle-left',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );

        $this->add_control(
            'next_arrow_icon',
            [
                'label' => __('Next Arrow Icon', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fa-solid fa-angle-right',
                    'library' => 'fa-solid',
                ],
                'condition' => [
                    'show_arrows' => 'yes',
                ],
            ]
        );
        $this->add_control(
            'show_dots',
            [
                'label' => __('Show Pagination Dots', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Show', 'product-layouts-elementor-addon'),
                'label_off' => __('Hide', 'product-layouts-elementor-addon'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'tab_button_section',
            [
                'label' => __( 'Tab Link', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'tab',
                ]
            ]
        );
        $this->add_control(
            'tab_link_alignment',
            [
                'label' => __('Link Alignment', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab' => 'justify-content: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
			'tab_link_gap',
			[
				'label' => esc_html__( 'Link Gap', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 30,
				],
				'selectors' => [
					'{{WRAPPER}} .product-layouts-tab-area .tab' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);

        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'flash_sale_typography',
                'label' => __('Typography', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link',
            ]
        );
        // Tabs for Normal / Hover
        $this->start_controls_tabs('tab_link_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'tab_link_normal_tab',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'tab_link_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'tab_link_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'tab_link_border_normal',
                'selector' => '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link',
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'tab_link_active_tab',
            [
                'label' => __('Active', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'tab_link_active_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link.active' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'tab_link_active_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link.active' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'tab_link_active_hover',
                'selector' => '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link.active',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Border Radius
        $this->add_control(
            'tab_link_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'tab_link_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'tab_link_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product-layouts-tab-area .tab .tab-link' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );


        $this->end_controls_section();
        $this->start_controls_section(
            'style_section',
            [
                'label' => __( 'Product Card', 'product-layouts-elementor-addon' ),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type!' => 'table',
                ]
            ]
        );
        // Background
        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'card_background',
                'label' => __( 'Background', 'product-layouts-elementor-addon' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .pla-product',
            ]
        );

        // Border
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'card_border',
                'label' => __( 'Border', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product',
            ]
        );

        // Border Radius
        $this->add_responsive_control(
            'card_border_radius',
            [
                'label' => __( 'Border Radius', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .pla-product' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Box Shadow
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'card_box_shadow',
                'label' => __( 'Box Shadow', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product',
            ]
        );

        // Padding
        $this->add_responsive_control(
            'card_padding',
            [
                'label' => __( 'Padding', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .pla-product' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin
        $this->add_responsive_control(
            'card_margin',
            [
                'label' => __( 'Margin', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .pla-product' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_flash_sale',
            [
                'label' => __('Flash Sale Label', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_flash_sale_label' => 'yes',
                    'layout_type!' => 'table',
                ]
            ]
        );
        // Text Color
        $this->add_control(
            'flash_sale_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .flash-sale-tag' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Background Color
        $this->add_control(
            'flash_sale_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .flash-sale-tag' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'flash_sale_typography',
                'label' => __('Typography', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .flash-sale-tag',
            ]
        );

        // Border
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'flash_sale_border',
                'label' => __('Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .flash-sale-tag',
            ]
        );
        // Border Radius
        $this->add_responsive_control(
            'flash_sale_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .flash-sale-tag' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Padding
        $this->add_responsive_control(
            'flash_sale_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .flash-sale-tag' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        //Margin
        $this->add_responsive_control(
            'flash_sale_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .flash-sale-tag' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_offer_label',
            [
                'label' => __('Offer Label', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_offer_label' => 'yes',
                    'layout_type!' => 'table',
                ]
            ]
        );
        // Text Color
        $this->add_control(
            'offer_label_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product__discount' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Background Color
        $this->add_control(
            'offer_label_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product__discount' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'offer_label_typography',
                'label' => __('Typography', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .product__discount',
            ]
        );
        // Border Control
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'offer_label_border',
                'label' => __('Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .product__discount',
            ]
        );
        // Border Radius
        $this->add_responsive_control(
            'offer_label_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .product__discount' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Padding
        $this->add_responsive_control(
            'offer_label_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product__discount' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        //Margin
        $this->add_responsive_control(
            'offer_label_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product__discount' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_image',
            [
                'label' => __('Product Image', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,                               
                'condition' => [
                    'layout_type!' => 'table',
                ]
            ]
        );

        // Image Width Control
        $this->add_responsive_control(
            'image_width',
            [
                'label' => __('Width', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%', 'px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Image Height Control
        $this->add_responsive_control(
            'image_height',
            [
                'label' => __('Height', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 800,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'image_background_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-image-area' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'image_border',
                'label' => __('Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .product-image-area img',
            ]
        );
        // Image Border Radius Control (Dimensions)
        $this->add_responsive_control(
            'image_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Image Margin Control
        $this->add_responsive_control(
            'image_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Image Padding Control
        $this->add_responsive_control(
            'image_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'image_hover_effect',
            [
                'label' => __('Choose Hover Effect', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'none' => __('None', 'product-layouts-elementor-addon'),
                    'zoom-in' => __('Zoom In', 'product-layouts-elementor-addon'),
                    'zoom-out' => __('Zoom Out', 'product-layouts-elementor-addon'),
                    'grayscale' => __('Grayscale', 'product-layouts-elementor-addon'),
                    'blur' => __('Blur', 'product-layouts-elementor-addon'),
                ],
                'default' => 'zoom-in',
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease, opacity 0.3s ease;',
                ],
            ]
        );
        // Hover Zoom In Effect Control (for the 'zoom' option)
        $this->add_control(
            'image_hover_zoom_in',
            [
                'label' => __('Hover Zoom In', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 100,
                        'max' => 200,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 120, 
                ],
                'condition' => [
                    'image_hover_effect' => 'zoom-in', 
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area:hover img' => 'transform: scale({{SIZE}}%);', 
                ],
            ]
        );

        // Hover Zoom Out Effect Control (for the 'zoom' option)
        $this->add_control(
            'image_hover_zoom_out',
            [
                'label' => __('Hover Zoom Out', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['%'],
                'range' => [
                    '%' => [
                        'min' => 80,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 95, 
                ],
                'condition' => [
                    'image_hover_effect' => 'zoom-out',
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area:hover img' => 'transform: scale({{SIZE}}%);',
                ],
            ]
        );
        // Hover Grayscale Effect Control (for the 'grayscale' option)
        $this->add_control(
            'image_hover_grayscale',
            [
                'label' => __('Grayscale Effect', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('On', 'product-layouts-elementor-addon'),
                'label_off' => __('Off', 'product-layouts-elementor-addon'),
                'default' => 'no',
                'condition' => [
                    'image_hover_effect' => 'grayscale',
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area:hover img' => 'filter: grayscale(100%);',
                ],
            ]
        );

        // Hover Blur Effect Control (for the 'blur' option)
        $this->add_control(
            'image_hover_blur',
            [
                'label' => __('Blur Effect', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 5,
                ],
                'condition' => [
                    'image_hover_effect' => 'blur',
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area:hover img' => 'filter: blur({{SIZE}}px);',
                ],
            ]
        );
        $this->add_control(
            'image_hover_transition_duration',
            [
                'label' => __('Transition Duration', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['s'],
                'range' => [
                    's' => [
                        'min' => 0.1,
                        'max' => 3,
                        'step' => 0.1,
                    ],
                ],
                'default' => [
                    'unit' => 's',
                    'size' => 0.3,
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'transition-duration: {{SIZE}}s;',
                ],
            ]
        );
        // Transition Timing Function Control
        $this->add_control(
            'image_hover_transition_timing',
            [
                'label' => __('Transition Timing Function', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'ease' => __('Ease', 'product-layouts-elementor-addon'),
                    'linear' => __('Linear', 'product-layouts-elementor-addon'),
                    'ease-in' => __('Ease In', 'product-layouts-elementor-addon'),
                    'ease-out' => __('Ease Out', 'product-layouts-elementor-addon'),
                    'ease-in-out' => __('Ease In-Out', 'product-layouts-elementor-addon'),
                    'cubic-bezier' => __('Cubic Bezier', 'product-layouts-elementor-addon'),
                ],
                'default' => 'ease',
                'selectors' => [
                    '{{WRAPPER}} .product-image-area img' => 'transition-timing-function: {{VALUE}};',
                ],
            ]
        );
        $this->end_controls_section();
        // Add the content area style control settings
        $this->start_controls_section(
            'section_content_area_style',
            [
                'label' => __('Content Area', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type!' => 'table',
                ],
            ]
        );
        $this->add_control(
            'content_alignment',
            [
                'label' => __('Alignment', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => __('Left', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'end' => [
                        'title' => __('Right', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'flex-start',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area' => 'align-items: {{VALUE}};',
                    '{{WRAPPER}} .product-content-area .full-description' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        $this->add_responsive_control(
			'content_gap',
			[
				'label' => esc_html__( 'Content Gap', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%', 'em', 'rem', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
						'step' => 5,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .product-content-area' => 'row-gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
        // Add control for Content Area Background Color
        $this->add_control(
            'content_area_background_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Add control for Content Area Padding
        $this->add_responsive_control(
            'content_area_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product-content-area' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Add control for Content Area Margin
        $this->add_responsive_control(
            'content_area_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .product-content-area' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Add control for Content Area Border
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'content_area_border',
                'label' => __('Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .product-content-area',
            ]
        );
        // Category Color
        $this->add_control(
            'category_color',
            [
                'label' => __( 'Category Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-categories, {{WRAPPER}} .pla-product .product-categories .category-name' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_category' => 'yes'
                ],
            ]
        );

        // Category Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'category_typography',
                'label' => __( 'Category Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .product-categories, {{WRAPPER}} .pla-product .product-categories .category-name',
                'condition' => [
                    'show_category' => 'yes'
                ],
            ]
        );

        // Brand Color
        $this->add_control(
            'brand_color',
            [
                'label' => __( 'Brand Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-brands, {{WRAPPER}} .pla-product .product-brands .brand-name' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_brands' => 'yes'
                ],
            ]
        );

        // Brand Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'brand_typography',
                'label' => __( 'Brand Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .product-brands, {{WRAPPER}} .pla-product .product-brands .brand-name',
                'condition' => [
                    'show_brands' => 'yes'
                ],
            ]
        );
        // Title Color
        $this->add_control(
            'title_color',
            [
                'label' => __( 'Title Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-content-area h4' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_title' => 'yes'
                ]
            ]
        );

        // Title Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __( 'Title Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .product-content-area h4',
                'condition' => [
                    'show_title' => 'yes'
                ]
            ]
        );

        // Old Price
        $this->add_control(
            'old_price_color',
            [
                'label' => __( 'Old Price Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-price .old__price' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'old_price_typography',
                'label' => __( 'Old Price Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .product-price .old__price',
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        // Current Price Color
        $this->add_control(
            'current_price_color',
            [
                'label' => __( 'Current Price Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-price .current__price' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        // Price Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'current_price_typography',
                'label' => __( 'Current Price Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .product-price .current__price',
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        //Short Description 
        $this->add_control(
            'short_desc_color',
            [
                'label' => __( 'Short Description Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .short-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_short_description' => 'yes'
                ]
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'short_desc_typography',
                'label' => __( 'Short Description Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .short-description',
                'condition' => [
                    'show_short_description' => 'yes'
                ]
            ]
        );
        // Description
        $this->add_control(
            'desc_color',
            [
                'label' => __( 'Description Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .full-description' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_description' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => __( 'Description Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .pla-product .full-description',
                'condition' => [
                    'show_description' => 'yes'
                ]
            ]
        );
        // Rating Star
        $this->add_control(
            'rating_star_color',
            [
                'label' => __( 'Rating Star Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-content-area .product-review svg path' => 'fill: {{VALUE}};',
                ],
                'condition' => [
                    'show_rating' => 'yes'
                ],
            ]
        );
        $this->add_control(
            'rating_icon_size',
            [
                'label' => __( 'Rating Icon Size (W x H)', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 8,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pla-product .product-review svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_rating' => 'yes'
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_cart_button_style',
            [
                'label' => __('Cart Button', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type!' => 'table',
                ],
            ]
        );
        // Margin
        $this->add_control(
            'cart_button_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding
        $this->add_control(
            'cart_button_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'cart_button_typography',
                'selector' => '{{WRAPPER}} .add-to-cart-button a',
            ]
        );
        $this->add_responsive_control(
            'icon_spacing',
            [
                'label' => esc_html__( 'Icon Spacing', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button svg' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'icon_position' => 'before',
                    'show_icons' => 'yes',
                    'button_content_type' => 'icon_text',
                ],
            ]
        );

        $this->add_responsive_control(
            'icon_spacing_after',
            [
                'label' => esc_html__( 'Icon Spacing', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button svg' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'icon_position' => 'after',
                    'show_icons' => 'yes',
                    'button_content_type' => 'icon_text',
                ],
            ]
        );
        // Tabs for Normal / Hover
        $this->start_controls_tabs('cart_button_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'cart_button_normal_tab',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'cart_button_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'cart_button_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'cart_button_border_normal',
                'selector' => '{{WRAPPER}} .add-to-cart-button a',
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'cart_button_hover_tab',
            [
                'label' => __('Hover', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'cart_button_hover_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'cart_button_hover_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'cart_button_border_hover',
                'selector' => '{{WRAPPER}} .add-to-cart-button a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Border Radius
        $this->add_control(
            'cart_button_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .add-to-cart-button a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_pagination',
            [
                'label' => __('Pagination', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_products_pagination' => 'yes',
                    'layout_type!' => ['table', 'carrousel'],
                ],
            ]
        );
        $this->add_control(
            'load_more_button_alignment',
            [
                'label' => __('Button Alignment', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => __('Left', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => __('Center', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => __('Right', 'product-layouts-elementor-addon'),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'toggle' => true,
                'selectors' => [
                    '{{WRAPPER}} .load-more-container' => 'text-align: {{VALUE}};',
                ],
                'condition' => [
                    'pagination_type' => 'load_more',
                ],
            ]
        );
        // Margin
        $this->add_control(
            'pagination_margin',
            [
                'label' => __('Margin', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .load-more-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Padding
        $this->add_control(
            'pagination_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'pagination_typography',
                'selector' => '{{WRAPPER}} .load-more-container button, {{WRAPPER}} .load-more-container span',
            ]
        );
        // Tabs for Normal / Hover
        $this->start_controls_tabs('pagination_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'pagination_normal_tab',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'pagination_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'pagination_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_border_normal',
                'selector' => '{{WRAPPER}} .load-more-container button',
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'pagination_hover_tab',
            [
                'label' => __('Hover', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'pagination_hover_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'pagination_hover_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'pagination_border_hover',
                'selector' => '{{WRAPPER}} .load-more-container button:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Border Radius
        $this->add_control(
            'pagination_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .load-more-container button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
            'load_more_icon_gap',
            [
                'label' => __('Icon Gap', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default' => [
                    'size' => 8,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-layout-content-load-button svg' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination_type' => 'load_more',
                    'load_more_button_type' => 'icon_text',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_table_header',
            [
                'label' => __('Table Header', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        $this->add_control(
			'header_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .products-table-wrapper th' => 'background: {{VALUE}}',
				],
			]
		);
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'table_header_typography',
                'selector' => '{{WRAPPER}} .products-table-wrapper th',
            ]
        );
        $this->add_control(
			'header_text_color',
			[
				'label' => esc_html__( 'Color', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .products-table-wrapper th' => 'color: {{VALUE}}',
				],
			]
		);
        $this->add_control(
            'table_header_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper th' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_table_row',
            [
                'label' => __('Table Row', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        $this->add_control(
			'row_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'product-layouts-elementor-addon' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .products-table-wrapper td' => 'background: {{VALUE}}',
				],
			]
		);
        $this->add_control(
            'table_row_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper td' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
                ],
            ]
        );
        // Title Color
        $this->add_control(
            'title_color_table',
            [
                'label' => __( 'Title Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table h6' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_title' => 'yes'
                ]
            ]
        );

        // Title Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography_table',
                'label' => __( 'Title Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table h6',
                'condition' => [
                    'show_title' => 'yes'
                ]
            ]
        );
        // Category Color
        $this->add_control(
            'category_color_table',
            [
                'label' => __( 'Category Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .category' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_category' => 'yes'
                ],
            ]
        );

        // Category Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'category_typography_table',
                'label' => __( 'Category Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table .category',
                'condition' => [
                    'show_category' => 'yes'
                ],
            ]
        );

        // Brand Color
        $this->add_control(
            'brand_color_table',
            [
                'label' => __( 'Brand Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .brands' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_brands' => 'yes'
                ],
            ]
        );

        // Brand Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'brand_typography_table',
                'label' => __( 'Brand Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table .brands',
                'condition' => [
                    'show_brands' => 'yes'
                ],
            ]
        );
        // Old Price
        $this->add_control(
            'old_price_color_table',
            [
                'label' => __( 'Old Price Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .product-price .old__price' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'old_price_typography_table',
                'label' => __( 'Old Price Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table .product-price .old__price',
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        // Current Price Color
        $this->add_control(
            'current_price_color_table',
            [
                'label' => __( 'Current Price Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .product-price .current__price' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );

        // Price Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'current_price_typography_table',
                'label' => __( 'Current Price Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table .product-price .current__price',
                'condition' => [
                    'show_price' => 'yes'
                ]
            ]
        );
        $this->add_control(
            'rating_star_color_row',
            [
                'label' => __( 'Rating Star Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .product-review svg path' => 'fill: {{VALUE}};',
                ],
                'condition' => [
                    'show_rating' => 'yes'
                ],
            ]
        );
        $this->add_control(
            'rating_icon_size_row',
            [
                'label' => __( 'Rating Icon Size (W x H)', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px', 'em', 'rem' ],
                'range' => [
                    'px' => [
                        'min' => 8,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .product-review svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'show_rating' => 'yes'
                ],
            ]
        );
        // Stock Status Color
        $this->add_control(
            'stock_status_color_table',
            [
                'label' => __( 'Stock Status Color', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .product-content-area table .stock-status' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Stock Status Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'stock_status_typography_table',
                'label' => __( 'Stock Status Typography', 'product-layouts-elementor-addon' ),
                'selector' => '{{WRAPPER}} .product-content-area table .stock-status',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_action_button',
            [
                'label' => __('Action Button', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        // Padding
        $this->add_control(
            'action_button_padding',
            [
                'label' => __('Padding', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'action_button_typography',
                'selector' => '{{WRAPPER}} .products-table-wrapper .action a',
            ]
        );
        $this->add_responsive_control(
            'action_icon_spacing',
            [
                'label' => esc_html__( 'Icon Spacing', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action svg' => 'margin-right: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'icon_position' => 'before',
                    'show_icons' => 'yes',
                    'button_content_type' => 'icon_text',
                ],
            ]
        );

        $this->add_responsive_control(
            'action_icon_spacing_after',
            [
                'label' => esc_html__( 'Icon Spacing', 'product-layouts-elementor-addon' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action svg' => 'margin-left: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'icon_position' => 'after',
                    'show_icons' => 'yes',
                    'button_content_type' => 'icon_text',
                ],
            ]
        );
        // Tabs for Normal / Hover
        $this->start_controls_tabs('action_button_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'action_button_normal_tab',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'action_button_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'action_button_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a' => 'background-color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'action_button_border_normal',
                'selector' => '{{WRAPPER}} .products-table-wrapper .action a',
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'action_button_hover_tab',
            [
                'label' => __('Hover', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'action_button_hover_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a:hover' => 'color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'action_button_hover_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a:hover' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'action_button_border_hover',
                'selector' => '{{WRAPPER}} .products-table-wrapper .action a:hover',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Border Radius
        $this->add_control(
            'action_button_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_table_search',
            [
                'label' => __('Table Search', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'table_search_label_typography',
                'label' => __('Label Typography', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .dt-container .dt-search label',
            ]
        );
        $this->add_control(
            'table_search_label_text_color',
            [
                'label' => __('Label Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dt-container .dt-search label' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'table_search_label_bg_text_color',
            [
                'label' => __('Label Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dt-container .dt-search label' => 'background: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'table_search_input_typography',
                'label' => __('Label Typography', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .dt-container .dt-search input',
            ]
        );
        $this->add_control(
            'table_search_input_text_color',
            [
                'label' => __('Input Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dt-container .dt-search input' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_control(
            'table_search_input_bg_text_color',
            [
                'label' => __('Input Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .dt-container .dt-search input' => 'background: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'table_search_input_border_normal',
                'selector' => '{{WRAPPER}} .dt-container .dt-search input',
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_table_pagination',
            [
                'label' => __('Table Pagination', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'table',
                ],
            ]
        );
        // Typography
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'table_pagination_typography',
                'selector' => '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button',
            ]
        );
        // Tabs for Normal / Hover
        $this->start_controls_tabs('table_pagination_style_tabs');

        // Normal tab
        $this->start_controls_tab(
            'table_pagination_normal_tab',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'table_pagination_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button' => 'color: {{VALUE}}!important',
                ],
            ]
        );

        $this->add_control(
            'table_pagination_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button' => 'background-color: {{VALUE}}!important',
                ],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'table_pagination_border_normal',
                'selector' => '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button',
            ]
        );

        $this->end_controls_tab();

        // Hover tab
        $this->start_controls_tab(
            'table_pagination_hover_tab',
            [
                'label' => __('Hover', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'table_pagination_hover_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button:hover' => 'color: {{VALUE}}!important',
                ],
            ]
        );

        $this->add_control(
            'table_pagination_hover_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button:hover' => 'background-color: {{VALUE}}!important',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'table_pagination_border_hover',
                'selector' => '{{WRAPPER}} .div.dt-container .dt-paging .dt-paging-button:hover',
            ]
        );

        $this->end_controls_tab();
        // Active tab
        $this->start_controls_tab(
            'table_pagination_active_tab',
            [
                'label' => __('Active', 'product-layouts-elementor-addon'),
            ]
        );

        $this->add_control(
            'table_pagination_active_text_color',
            [
                'label' => __('Text Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button.current' => 'color: {{VALUE}}!important',
                ],
            ]
        );

        $this->add_control(
            'table_pagination_active_bg_color',
            [
                'label' => __('Background Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button.current' => 'background-color: {{VALUE}}!important',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'table_pagination_border_active',
                'selector' => '{{WRAPPER}} div.dt-container .dt-paging .dt-paging-button.current',
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        // Border Radius
        $this->add_control(
            'table_pagination_border_radius',
            [
                'label' => __('Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .products-table-wrapper .action a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();
        $this->start_controls_section(
            'section_style_carrousel',
            [
                'label' => __('Carrousel Navigation', 'product-layouts-elementor-addon'),
                'tab' => Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => ['carrousel'],
                ],
            ]
        );
        $this->add_responsive_control(
            'arrow_size',
            [
                'label' => __('Arrow Size', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev svg,
                    {{WRAPPER}} .swiper-button-next svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );
        $this->add_responsive_control(
            'arrow_bg_size',
            [
                'label' => __('Arrow Background Size', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 10, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev,
                    {{WRAPPER}} .swiper-button-next' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->start_controls_tabs('arrow_style_tabs');

        $this->start_controls_tab(
            'arrow_style_normal',
            [
                'label' => __('Normal', 'product-layouts-elementor-addon'),
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->add_control(
            'arrow_color',
            [
                'label' => __('Arrow Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pla-layout-carrousel .swiper-button-prev svg path,
                    {{WRAPPER}} .pla-layout-carrousel .swiper-button-next svg path' => 'fill: {{VALUE}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label' => __('Arrow Background', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev,
                    {{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'arrow_border',
                'label' => __('Arrow Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next',
                'condition' => ['show_arrows' => 'yes'],
            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab(
            'arrow_style_hover',
            [
                'label' => __('Hover', 'product-layouts-elementor-addon'),
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->add_control(
            'arrow_hover_color',
            [
                'label' => __('Arrow Hover Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev:hover svg path,
                    {{WRAPPER}} .swiper-button-next:hover svg path' => 'fill: {{VALUE}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->add_control(
            'arrow_hover_bg_color',
            [
                'label' => __('Arrow Hover Background', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev:hover,
                    {{WRAPPER}} .swiper-button-next:hover' => 'background-color: {{VALUE}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'arrow_border_hover',
                'label' => __('Border', 'product-layouts-elementor-addon'),
                'selector' => '{{WRAPPER}} .swiper-button-prev:hover, {{WRAPPER}} .swiper-button-next:hover',
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->add_responsive_control(
            'arrow_border_radius',
            [
                'label' => __('Arrow Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev,
                    {{WRAPPER}} .swiper-button-next' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label' => __('Dots Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
                'condition' => ['show_dots' => 'yes'],
            ]
        );

        $this->add_control(
            'dot_active_color',
            [
                'label' => __('Active Dot Color', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}}; outline-color: {{VALUE}};',
                ],
                'condition' => ['show_dots' => 'yes'],
            ]
        );

        $this->add_responsive_control(
            'dot_size',
            [
                'label' => __('Dot Size', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => ['min' => 5, 'max' => 100],
                ],
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
                'condition' => ['show_dots' => 'yes'],
            ]
        );
        $this->add_responsive_control(
            'dot_border_radius',
            [
                'label' => __('Arrow Border Radius', 'product-layouts-elementor-addon'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .pla-layout-carrousel .swiper-pagination .swiper-pagination-bullet' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'condition' => ['show_arrows' => 'yes'],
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
        $products_table_page = isset($settings['products_per_page_table']) ? intval($settings['products_per_page_table']) : 5;
        $product_source = isset($settings['product_source']) ? esc_attr($settings['product_source']) : 'latest';
        $orderby = isset($settings['orderby']) ? esc_attr($settings['orderby']) : 'date';
        $order = isset($settings['order']) ? esc_attr($settings['order']) : 'desc';
        $enable_search = $settings['enable_search'] === 'yes' ? 'true' : 'false';
        $enable_pagination = $settings['enable_pagination'] === 'yes' ? 'true' : 'false';

        // $number_column = isset($settings['number_of_column']) ? $settings['number_of_column'] : 3; 
        // $number_column_tablet = isset($settings['number_of_column_tablet']) ? $settings['number_of_column_tablet'] : 2;  
        // $number_column_mobile = isset($settings['number_of_column_mobile']) ? $settings['number_of_column_mobile'] : 1;  
    
        // $ajax_args = [
        //     'number_of_column' => $number_column,
        //     'number_of_column_tablet' => $number_column_tablet,
        //     'number_of_column_mobile' => $number_column_mobile,
        //     'layout'  => $layout,
        //     'settings' => $settings,
        // ];

        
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
                'relation' => 'OR', 
            ];
        
            $taxonomies = ['product_cat', 'product_tag'];
        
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
            if (!is_singular('product')) {
                return; 
            }
            if ($product) {
                $args['post__in'] = wc_get_related_products($product->get_id(), $products_per_page);
            }
        } if ($product_source === 'upsells') {
            global $product;

            if (!is_singular('product')) {
                return; 
            }
        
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
                return; 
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
        if ($query->have_posts()) {
            Layout_Renderer::render($layout, $settings, $query, $args);
        } else {
            echo '<p>' . esc_html__('No products found.', 'product-layouts-elementor-addon') . '</p>';
        }
    }
   
}

// Register widget
add_action('elementor/widgets/register', function ($widgets_manager) {
    $widgets_manager->register(new NTPLA_Widget());
});
