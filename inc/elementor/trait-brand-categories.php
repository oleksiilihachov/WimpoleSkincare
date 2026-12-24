<?php

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Brands are stored as WooCommerce product categories.
 */
trait Wimpole_Brand_Categories
{
	private function brand_categories(bool $hide_empty = true): array
	{
		$terms = get_terms([
			'taxonomy' => 'product_cat',
			'hide_empty' => $hide_empty,
			'orderby' => 'name',
		]);
		if (is_wp_error($terms)) {
			return [];
		}

		return array_filter($terms, static fn($term) => !in_array($term->slug, ['bundles', 'uncategorized'], true));
	}

	private function brand_options(): array
	{
		return array_column($this->brand_categories(false), 'name', 'term_id');
	}

	private function brand_logo(WP_Term $term, string $class): string
	{
		$image = wp_get_attachment_image((int) get_term_meta($term->term_id, 'thumbnail_id', true), 'medium', false, [
			'class' => 'block h-auto w-auto max-w-[min(170px,100%)] object-contain ' . $class,
			'alt' => $term->name,
		]);

		return $image ?: '<span class="break-words font-display text-[22px] leading-tight max-[760px]:text-lg">' . esc_html($term->name) . '</span>';
	}
}
