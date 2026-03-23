<?php
/**
 * Toposel Theme Functions
 */

function toposel_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'toposel-theme'),
    ));
}
add_action('after_setup_theme', 'toposel_setup');

function toposel_scripts() {
    wp_enqueue_style('toposel-style', get_stylesheet_uri());
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');
}
add_action('wp_enqueue_scripts', 'toposel_scripts');

// Custom Post Type for Products
function toposel_register_post_types() {
    register_post_type('toposel_product', array(
        'labels' => array(
            'name' => __('Products', 'toposel-theme'),
            'singular_name' => __('Product', 'toposel-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-cart',
    ));
}
add_action('init', 'toposel_register_post_types');

// --- DYNAMIC CONTENT SETUP (Using Custom Settings if ACF is not active) ---
// Note: If ACF is installed, these will be handled by ACF's UI. 
// For this assignment, I'll ensure we have some default fields.

// Register theme settings for Announcement and Hero
function toposel_customize_register($wp_customize) {
    // Announcement Bar Section
    $wp_customize->add_section('toposel_announcement', array(
        'title' => __('Announcement Bar', 'toposel-theme'),
        'priority' => 30,
    ));
    $wp_customize->add_setting('announcement_text', array(
        'default' => 'Sign up and get 20% off to your first order. <a href="#">Sign Up Now</a>',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('announcement_text', array(
        'label' => __('Text', 'toposel-theme'),
        'section' => 'toposel_announcement',
        'type' => 'textarea',
    ));

    // Hero Section
    $wp_customize->add_section('toposel_hero', array(
        'title' => __('Hero Banner', 'toposel-theme'),
        'priority' => 31,
    ));
    $wp_customize->add_setting('hero_title', array('default' => 'FIND CLOTHES THAT MATCHES YOUR STYLE'));
    $wp_customize->add_control('hero_title', array('label' => 'Title', 'section' => 'toposel_hero', 'type' => 'text'));
    
    $wp_customize->add_setting('hero_subtext', array('default' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.'));
    $wp_customize->add_control('hero_subtext', array('label' => 'Subtext', 'section' => 'toposel_hero', 'type' => 'textarea'));

    $wp_customize->add_setting('hero_btn_text', array('default' => 'Shop Now'));
    $wp_customize->add_control('hero_btn_text', array('label' => 'Button Text', 'section' => 'toposel_hero', 'type' => 'text'));
}
add_action('customize_register', 'toposel_customize_register');

// --- ACF FIELD GROUPS (PHP REGISTRATION) ---
if( function_exists('acf_add_local_field_group') ):

// Hero Banner Fields
acf_add_local_field_group(array(
	'key' => 'group_hero_banner',
	'title' => 'Hero Banner',
	'fields' => array(
		array(
			'key' => 'field_hero_title',
			'label' => 'Title',
			'name' => 'hero_title',
			'type' => 'text',
			'default_value' => 'FIND CLOTHES THAT MATCHES YOUR STYLE',
		),
		array(
			'key' => 'field_hero_subtext',
			'label' => 'Subtext',
			'name' => 'hero_subtext',
			'type' => 'textarea',
			'default_value' => 'Browse through our diverse range of meticulously crafted garments, designed to bring out your individuality and cater to your sense of style.',
		),
		array(
			'key' => 'field_hero_button_text',
			'label' => 'Button Text',
			'name' => 'hero_button_text',
			'type' => 'text',
			'default_value' => 'Shop Now',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'page_type',
				'operator' => '==',
				'value' => 'front_page',
			),
		),
	),
));

// Homepage Sections (Top Selling, Dress Style, Testimonials)
acf_add_local_field_group(array(
	'key' => 'group_homepage_sections',
	'title' => 'Homepage Sections',
	'fields' => array(
		array(
			'key' => 'field_top_selling_products',
			'label' => 'Top Selling Products',
			'name' => 'top_selling_products',
			'type' => 'post_object',
			'post_type' => array('toposel_product'),
			'multiple' => 1,
			'return_format' => 'id',
		),
		array(
			'key' => 'field_dress_styles',
			'label' => 'Dress Styles',
			'name' => 'dress_styles',
			'type' => 'repeater',
			'layout' => 'table',
			'sub_fields' => array(
				array(
					'key' => 'field_style_name',
					'label' => 'Style Name',
					'name' => 'style_name',
					'type' => 'text',
				),
				array(
					'key' => 'field_style_image',
					'label' => 'Style Image',
					'name' => 'style_image',
					'type' => 'image',
					'return_format' => 'url',
				),
			),
		),
		array(
			'key' => 'field_testimonials',
			'label' => 'Testimonials',
			'name' => 'testimonials',
			'type' => 'repeater',
			'layout' => 'block',
			'sub_fields' => array(
				array(
					'key' => 'field_testi_name',
					'label' => 'Name',
					'name' => 'name',
					'type' => 'text',
				),
				array(
					'key' => 'field_testi_rating',
					'label' => 'Rating',
					'name' => 'rating',
					'type' => 'number',
					'min' => 1,
					'max' => 5,
					'default_value' => 5,
				),
				array(
					'key' => 'field_testi_content',
					'label' => 'Content',
					'name' => 'content',
					'type' => 'textarea',
				),
				array(
					'key' => 'field_testi_verified',
					'label' => 'Verified?',
					'name' => 'verified',
					'type' => 'true_false',
					'default_value' => 1,
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'page_type',
				'operator' => '==',
				'value' => 'front_page',
			),
		),
	),
));

// Brand Logos Field Group
acf_add_local_field_group(array(
	'key' => 'group_brand_logos',
	'title' => 'Brand Logos',
	'fields' => array(
		array(
			'key' => 'field_brands_list',
			'label' => 'Brands',
			'name' => 'brands_list',
			'type' => 'repeater',
			'layout' => 'table',
			'button_label' => 'Add Brand',
			'sub_fields' => array(
				array(
					'key' => 'field_brand_name',
					'label' => 'Brand Name',
					'name' => 'brand_name',
					'type' => 'text',
				),
				array(
					'key' => 'field_brand_logo',
					'label' => 'Logo Image',
					'name' => 'brand_logo',
					'type' => 'image',
					'return_format' => 'url',
				),
			),
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'page_type',
				'operator' => '==',
				'value' => 'front_page',
			),
		),
	),
));

// Product Details Fields
acf_add_local_field_group(array(
	'key' => 'group_product_details',
	'title' => 'Product Details',
	'fields' => array(
		array(
			'key' => 'field_product_price',
			'label' => 'Price',
			'name' => 'product_price',
			'type' => 'number',
		),
		array(
			'key' => 'field_product_old_price',
			'label' => 'Old Price',
			'name' => 'product_old_price',
			'type' => 'number',
		),
		array(
			'key' => 'field_product_discount',
			'label' => 'Discount %',
			'name' => 'product_discount',
			'type' => 'number',
		),
		array(
			'key' => 'field_product_rating',
			'label' => 'Rating (0-5)',
			'name' => 'product_rating',
			'type' => 'number',
			'step' => '0.1',
		),
	),
	'location' => array(
		array(
			array(
				'param' => 'post_type',
				'operator' => '==',
				'value' => 'toposel_product',
			),
		),
	),
));

endif;
