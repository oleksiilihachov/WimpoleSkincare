<?php

/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

define('HELLO_ELEMENTOR_CHILD_VERSION', '2.0.1');

require_once 'inc/search.php';
require_once 'inc/elementor/init.php';
require_once 'inc/wimpole-taxonomies.php';
require_once 'inc/wimpole-shop.php';
require_once 'inc/wimpole-cart.php';
require_once 'inc/wimpole-collections.php';
require_once 'inc/wimpole-product.php';

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles()
{

	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		HELLO_ELEMENTOR_CHILD_VERSION
	);

	wp_enqueue_script(
		'ws-scripts',
		get_stylesheet_directory_uri() . '/js/script.min.js',
		['jquery'],
		time(),
		true
	);
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20);

add_action('after_setup_theme', function () {
	register_nav_menus([
		'footer-shop' => __('Footer: Shop', 'hello-elementor-child'),
		'footer-help' => __('Footer: Help', 'hello-elementor-child'),
		'footer-wimpole' => __('Footer: Wimpole', 'hello-elementor-child'),
		'footer-skin-tools' => __('Footer: Skin tools', 'hello-elementor-child'),
		'footer-legal' => __('Footer: Legal', 'hello-elementor-child'),
	]);
});

if (function_exists('acf_add_options_page')) {
	acf_add_options_page([
		'page_title' => 'Theme General Settings',
		'menu_title' => 'Theme Settings',
		'menu_slug'  => 'theme-general-settings',
		'capability' => 'edit_posts',
		'redirect'   => false
	]);
}


add_filter('elementor/frontend/print_google_fonts', '__return_false');

add_filter('elementor/fonts/groups', function ($groups) {
	$groups['theme_fonts'] = 'Шрифти теми';
	return $groups;
});

add_filter('elementor/fonts/additional_fonts', function ($fonts) {
	$fonts['Montserrat']    = 'theme_fonts';
	$fonts['Josefin Sans']  = 'theme_fonts';
	$fonts['Marcellus']     = 'theme_fonts';
	$fonts['Pinyon Script'] = 'theme_fonts';
	$fonts['AlverataInformal'] = 'theme_fonts';
	return $fonts;
});