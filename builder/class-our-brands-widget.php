<?php

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
	exit;
}

final class Wimpole_Our_Brands_Widget extends Widget_Base
{
	private const TAXONOMY = 'product_cat';

	public function get_name(): string
	{
		return 'wimpole-our-brands';
	}

	public function get_title(): string
	{
		return __('Our brands', 'hello-elementor-child');
	}

	public function get_icon(): string
	{
		return 'eicon-product-categories';
	}

	public function get_keywords(): array
	{
		return ['wimpole', 'brands', 'woocommerce'];
	}

	protected function register_controls(): void
	{
		$options = [];
		$ids_by_slug = [];
		foreach ($this->brand_categories() as $term) {
			$options[$term->term_id] = $term->name;
			$ids_by_slug[$term->slug] = (string) $term->term_id;
		}

		$this->start_controls_section('featured', ['label' => __('Expert favourites', 'hello-elementor-child')]);
		$featured = new Repeater();
		$featured->add_control('brand', [
			'label' => __('Brand', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT2,
			'options' => $options,
			'label_block' => true,
		]);
		$featured->add_control('description', [
			'label' => __('Card description', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXTAREA,
		]);
		$featured->add_control('colour', [
			'label' => __('Card colour', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT,
			'options' => [
				'stone' => __('Stone', 'hello-elementor-child'),
				'sage' => __('Sage', 'hello-elementor-child'),
				'blush' => __('Blush', 'hello-elementor-child'),
				'sand' => __('Sand', 'hello-elementor-child'),
			],
			'default' => 'stone',
		]);

		$defaults = [
			'skinceuticals' => ['description' => __('Antioxidant serums and science-led daily care.', 'hello-elementor-child'), 'colour' => 'stone'],
			'image-skincare' => ['description' => __('Professional-strength actives, checked by our team.', 'hello-elementor-child'), 'colour' => 'sage'],
			'medik8' => ['description' => __('Vitamin A and C routines that build over time.', 'hello-elementor-child'), 'colour' => 'blush'],
			'zo-skin-health' => ['description' => __('Medical-grade skincare for account holders.', 'hello-elementor-child'), 'colour' => 'sand'],
		];
		$default_favourites = [];
		foreach ($defaults as $slug => $card) {
			if (isset($ids_by_slug[$slug])) {
				$default_favourites[] = ['brand' => $ids_by_slug[$slug]] + $card;
			}
		}

		$this->add_control('favourites', [
			'label' => __('Featured brands', 'hello-elementor-child'),
			'type' => Controls_Manager::REPEATER,
			'fields' => $featured->get_controls(),
			'default' => $default_favourites,
		]);
		$this->end_controls_section();

		$this->start_controls_section('catalogue_badges', ['label' => __('Catalogue badges', 'hello-elementor-child')]);
		foreach ([
			'professional' => ['label' => __('Professional', 'hello-elementor-child'), 'slug' => 'image-skincare'],
			'account' => ['label' => __('Account holders', 'hello-elementor-child'), 'slug' => 'zo-skin-health'],
		] as $key => $badge) {
			$this->add_control($key . '_brands', [
				'label' => $badge['label'],
				'type' => Controls_Manager::SELECT2,
				'multiple' => true,
				'label_block' => true,
				'options' => $options,
				'default' => isset($ids_by_slug[$badge['slug']]) ? [$ids_by_slug[$badge['slug']]] : [],
			]);
		}
		$this->end_controls_section();
	}

	protected function render(): void
	{
		$settings = $this->get_settings_for_display();
		$widget_id = wp_unique_id('ws-brands-');
		$brands = [];
		foreach ($this->brand_categories() as $term) {
			$url = get_term_link($term);
			if (!is_wp_error($url)) {
				$brands[$term->term_id] = ['term' => $term, 'url' => $url];
			}
		}

		if (!$brands) {
			if (\Elementor\Plugin::instance()->editor->is_edit_mode()) {
				echo '<p>' . esc_html__('Assign WooCommerce products to brand categories to populate the catalogue.', 'hello-elementor-child') . '</p>';
			}

			return;
		}

		$favourites = [];
		foreach ($settings['favourites'] ?? [] as $row) {
			$id = (int) ($row['brand'] ?? 0);
			if (isset($brands[$id])) {
				$favourites[$id] = $row;
			}
		}

		$products = new WP_Query([
			'post_type' => 'product',
			'post_status' => 'publish',
			'posts_per_page' => 1,
			'fields' => 'ids',
			'tax_query' => [[
				'taxonomy' => self::TAXONOMY,
				'field' => 'term_id',
				'terms' => array_keys($brands),
				'include_children' => false,
			]],
		]);
		$product_total = $products->found_posts;

		$professional_ids = array_map('intval', $settings['professional_brands'] ?? []);
		$account_ids = array_map('intval', $settings['account_brands'] ?? []);

		require __DIR__ . '/our-brands-view.php';
	}

	private function brand_categories(): array
	{
		if (!taxonomy_exists(self::TAXONOMY)) {
			return [];
		}

		$excluded = get_terms([
			'taxonomy' => self::TAXONOMY,
			'slug' => ['bundles', 'uncategorized'],
			'hide_empty' => false,
			'fields' => 'ids',
		]);
		if (is_wp_error($excluded)) {
			return [];
		}

		$terms = get_terms([
			'taxonomy' => self::TAXONOMY,
			'exclude_tree' => $excluded,
			'hide_empty' => true,
			'hierarchical' => false,
			'orderby' => 'name',
		]);

		return is_wp_error($terms) ? [] : $terms;
	}

	private function brand_logo(WP_Term $term, bool $featured = false): string
	{
		$image = wp_get_attachment_image((int) get_term_meta($term->term_id, 'thumbnail_id', true), 'medium', false, [
			'class' => 'block h-auto w-auto max-w-[min(170px,100%)] object-contain ' . ($featured ? 'max-h-14 max-[760px]:max-h-11' : 'max-h-16 max-[760px]:max-h-10'),
			'alt' => $term->name,
		]);

		return $image ?: '<span class="break-words font-display text-[22px] leading-tight max-[760px]:text-lg">' . esc_html($term->name) . '</span>';
	}
}
