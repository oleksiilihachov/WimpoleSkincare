<?php

if (!defined('ABSPATH')) {
	exit;
}

add_action('elementor/widgets/register', static function ($widgets_manager) {
	require_once __DIR__ . '/trait-brand-categories.php';
	require_once __DIR__ . '/class-brand-favourites-widget.php';
	require_once __DIR__ . '/class-all-brands-widget.php';
	require_once __DIR__ . '/class-hero-slider.php';
	require_once __DIR__ . '/class-earnings-calculator.php';
	require_once __DIR__ . '/class-faq-widget.php';
	require_once __DIR__ . '/class-help-search-widget.php';
	require_once __DIR__ . '/class-brands-slider.php';
	require_once __DIR__ . '/class-bestsellers.php';

	$widgets_manager->register(new Wimpole_Brand_Favourites_Widget());
	$widgets_manager->register(new Wimpole_All_Brands_Widget());
	$widgets_manager->register(new Wimpole_Hero_Slider_Widget());
	$widgets_manager->register(new Wimpole_Earnings_Calculator_Widget());
	$widgets_manager->register(new Wimpole_Faq_Widget());
	$widgets_manager->register(new Wimpole_Help_Search_Widget());
	$widgets_manager->register(new Wimpole_Brands_Slider_Widget());
	$widgets_manager->register(new Wimpole_Bestsellers_Widget());
});

add_action('wp_enqueue_scripts', static function () {
	$script = '/assets/js/help-search.js';
	wp_register_script(
		'wimpole-help-search',
		get_stylesheet_directory_uri() . $script,
		['wp-i18n'],
		(string) filemtime(get_stylesheet_directory() . $script),
		true
	);
});
