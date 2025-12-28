<?php
/**
 * Tax Office Theme functions and definitions
 */

if (!function_exists('tax_office_setup')):
	function tax_office_setup()
	{
		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		// Let WordPress manage the document title.
		add_theme_support('title-tag');

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support('post-thumbnails');

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(array(
			'primary' => 'Primary Menu',
			'mobile' => 'Mobile Menu',
			'footer' => 'Footer Menu',
		));

		// Switch default core markup to output valid HTML5.
		add_theme_support('html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		));
	}
endif;
add_action('after_setup_theme', 'tax_office_setup');

/**
 * Enqueue scripts and styles.
 */
function tax_office_scripts()
{
	// Main Style
	wp_enqueue_style('tax-office-style', get_stylesheet_uri());

	// Dashicons
	wp_enqueue_style('dashicons');

	// Original Assets
	wp_enqueue_style('tax-office-main-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.0');

	// JS
	// Note: We will move js/main.js to assets/js/main.js and strip out the data-rendering parts
	wp_enqueue_script('tax-office-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'tax_office_scripts');

/**
 * Register Custom Post Types
 */
function tax_office_register_cpt()
{
	// Service CPT
	register_post_type('service', array(
		'labels' => array(
			'name' => 'Services',
			'singular_name' => 'Service',
		),
		'public' => true,
		'has_archive' => true,
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
		'menu_icon' => 'dashicons-businessman',
	));

	// Testimonial CPT
	register_post_type('testimonial', array(
		'labels' => array(
			'name' => 'Testimonials',
			'singular_name' => 'Testimonial',
		),
		'public' => true,
		'publicly_queryable' => false, // Don't need single pages for testimonials usually
		'show_ui' => true,
		'rewrite' => false,
		'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
		'menu_icon' => 'dashicons-format-quote',
	));
}
add_action('init', 'tax_office_register_cpt');

/**
 * Add Options Page (requires ACF Pro, but good to have prepared)
 */
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Office Settings',
		'menu_title' => 'Office Settings',
		'menu_slug' => 'office-settings',
		'capability' => 'edit_posts',
	));
}

/**
 * Fallback for ACF get_field()
 */
if (!function_exists('get_field')) {
	function get_field($selector, $post_id = false, $format_value = true)
	{
		$defaults = array(
			'phone_number' => '03-1234-5678',
			'site_name_en' => 'Tanaka Tax Accounting Office',
			'email' => 'info@tanaka-tax.jp',
			'address' => '〒100-0001 東京都千代田区千代田1-1-1 千代田ビル5F',
			'business_hours' => '平日 9:00-18:00 / 土日祝定休',
			'hero_title' => '中小企業の経営を、税務でサポート',
			'hero_subtitle' => '創業30年の信頼と実績。お客様の成功を、税務のプロフェッショナルが全力でサポートいたします。',
			'google_map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3240.8280303808788!2d139.7525321!3d35.6812362!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x60188bfbd89f71c5%3A0x64402633bcab3301!2z55S35Lit56iO55CG5aOr5LqL5YuZ5omA!5e0!3m2!1sja!2sjp!4v1710000000000!5m2!1sja!2sjp" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
			'access_train' => '<ul><li>東京メトロ千代田線「千代田駅」徒歩3分</li><li>JR山手線「東京駅」徒歩10分</li><li>東京メトロ丸ノ内線「大手町駅」徒歩7分</li></ul>',
			'access_car' => 'ビル内に駐車場がございます（2時間まで無料）。満車の場合は近隣のコインパーキングをご利用くださいませ。',
		);
		return isset($defaults[$selector]) ? $defaults[$selector] : false;
	}
}

if (!function_exists('have_rows')) {
	function have_rows($selector, $post_id = false)
	{
		return false;
	}
}

if (!function_exists('the_row')) {
	function the_row()
	{
		return false;
	}
}

if (!function_exists('get_sub_field')) {
	function get_sub_field($selector, $format_value = true)
	{
		return false;
	}
}
