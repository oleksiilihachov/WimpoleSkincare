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

define('HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0');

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

add_action('acf/init', function () {
	acf_add_local_field_group([
		'key' => 'group_wimpole_footer',
		'title' => __('Footer', 'hello-elementor-child'),
		'fields' => [
			[
				'key' => 'field_wimpole_footer_newsletter',
				'name' => 'wimpole_footer_newsletter',
				'label' => __('Newsletter form shortcode', 'hello-elementor-child'),
				'type' => 'text',
				'instructions' => __('Paste the Gravity Forms or Elementor template shortcode for a newsletter form with one email field, an Email address placeholder and a Subscribe button.', 'hello-elementor-child'),
			],
			[
				'key' => 'field_wimpole_footer_facebook',
				'name' => 'wimpole_footer_facebook',
				'label' => 'Facebook',
				'type' => 'url',
			],
			[
				'key' => 'field_wimpole_footer_instagram',
				'name' => 'wimpole_footer_instagram',
				'label' => 'Instagram',
				'type' => 'url',
			],
			[
				'key' => 'field_wimpole_footer_tiktok',
				'name' => 'wimpole_footer_tiktok',
				'label' => 'TikTok',
				'type' => 'url',
			],
		],
		'location' => [[[
			'param' => 'options_page',
			'operator' => '==',
			'value' => 'theme-general-settings',
		]]],
	]);
});

function wimpole_footer_newsletter_shortcode()
{
	if (!function_exists('get_field')) {
		return '';
	}

	$shortcode = trim((string) get_field('wimpole_footer_newsletter', 'option'));
	if (!preg_match('/^\[(gravityform|elementor-template)(?:\s[^\[\]]*)?\]$/', $shortcode, $matches)) {
		return '';
	}

	return shortcode_exists($matches[1]) ? $shortcode : '';
}

add_action('wp_enqueue_scripts', function () {
	if (!function_exists('gravity_form_enqueue_scripts')) {
		return;
	}

	$shortcode = wimpole_footer_newsletter_shortcode();
	if (preg_match('/^\[gravityform\s+(.+)\]$/', $shortcode, $matches)) {
		$attributes = shortcode_parse_atts($matches[1]);
		$form_id = absint($attributes['id'] ?? 0);
		if ($form_id) {
			gravity_form_enqueue_scripts($form_id, filter_var($attributes['ajax'] ?? false, FILTER_VALIDATE_BOOLEAN));
		}
	}
});


add_filter('elementor/frontend/print_google_fonts', '__return_false');

add_filter('elementor/fonts/groups', function ($groups) {
	$groups['theme_fonts'] = 'Шрифти теми';
	return $groups;
});

add_filter('elementor/fonts/additional_fonts', function ($fonts) {
	$fonts['Josefin Sans']  = 'theme_fonts';
	$fonts['Marcellus']     = 'theme_fonts';
	$fonts['Pinyon Script'] = 'theme_fonts';
	$fonts['AlverataInformal'] = 'theme_fonts';
	return $fonts;
});
