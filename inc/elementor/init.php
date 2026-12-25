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

	$widgets_manager->register(new Wimpole_Brand_Favourites_Widget());
	$widgets_manager->register(new Wimpole_All_Brands_Widget());
	$widgets_manager->register(new Wimpole_Hero_Slider_Widget());
	$widgets_manager->register(new Wimpole_Earnings_Calculator_Widget());
	$widgets_manager->register(new Wimpole_Faq_Widget());
});
