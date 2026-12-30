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
	require_once __DIR__ . '/class-on-this-page-widget.php';
	require_once __DIR__ . '/class-brands-slider.php';
	require_once __DIR__ . '/class-bestsellers.php';

	$widgets_manager->register(new Wimpole_Brand_Favourites_Widget());
	$widgets_manager->register(new Wimpole_All_Brands_Widget());
	$widgets_manager->register(new Wimpole_Hero_Slider_Widget());
	$widgets_manager->register(new Wimpole_Earnings_Calculator_Widget());
	$widgets_manager->register(new Wimpole_Faq_Widget());
	$widgets_manager->register(new Wimpole_Help_Search_Widget());
	$widgets_manager->register(new Wimpole_On_This_Page_Widget());
	$widgets_manager->register(new Wimpole_Brands_Slider_Widget());
	$widgets_manager->register(new Wimpole_Bestsellers_Widget());
});

// The class is loaded only when Elementor registers its widgets.
add_filter('elementor/frontend/the_content', static function ($html) {
	return class_exists('Wimpole_On_This_Page_Widget', false) ? Wimpole_On_This_Page_Widget::fill($html) : $html;
});
