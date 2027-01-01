<?php

/**
 * Product page: our own markup, so WooCommerce's styles and gallery scripts are switched off here.
 * Cart, checkout and account keep theirs.
 */

if (! defined('ABSPATH')) {
    exit;
}

add_filter('woocommerce_enqueue_styles', function ($styles) {
    return is_product() ? [] : $styles;
});

// Hello Elementor turns the WooCommerce gallery on. Without this: no zoom, slider or lightbox scripts.
add_action('after_setup_theme', function () {
    remove_theme_support('wc-product-gallery-zoom');
    remove_theme_support('wc-product-gallery-lightbox');
    remove_theme_support('wc-product-gallery-slider');
}, 100);

add_action('wp_enqueue_scripts', function () {
    if (is_product()) {
        wp_dequeue_script('wc-single-product');
    }
}, 99);

/** Minimum order for free delivery in the customer's zone, or null when there is none. */
function wimpole_free_delivery_min(): ?float
{
    $customer = WC()->customer;

    if (! $customer) {
        return null;
    }

    $zone = WC_Shipping_Zones::get_zone_matching_package(['destination' => [
        'country'  => $customer->get_shipping_country(),
        'state'    => $customer->get_shipping_state(),
        'postcode' => $customer->get_shipping_postcode(),
    ]]);

    foreach ($zone->get_shipping_methods(true) as $method) {
        if ($method->id === 'free_shipping' && in_array($method->requires, ['min_amount', 'either'], true)) {
            $min = (float) wc_format_decimal($method->min_amount);

            if ($min > 0) {
                return $min;
            }
        }
    }

    return null;
}

/** What is already in the bag: the sum WooCommerce compares with the free delivery minimum. */
function wimpole_bag_spent(): float
{
    $cart = WC()->cart;

    if (! $cart) {
        return 0;
    }

    $spent = (float) $cart->get_displayed_subtotal() - (float) $cart->get_discount_total();

    if ($cart->display_prices_including_tax()) {
        $spent -= (float) $cart->get_discount_tax();
    }

    return round(max(0, $spent), 2);
}

/** The same sum for the script, refreshed after every cart change. */
function wimpole_bag_spent_tag(): string
{
    return '<span data-bag-spent="' . esc_attr(wimpole_bag_spent()) . '" hidden></span>';
}

add_filter('woocommerce_add_to_cart_fragments', function (array $fragments) {
    $fragments['span[data-bag-spent]'] = wimpole_bag_spent_tag();

    return $fragments;
});

function get_product_builder_html($sections, $brand, $product)
{
    ob_start();
    foreach ($sections as $section) {
        switch ($section['acf_fc_layout']) {
            case 'what_it_does':
                get_template_part('template-parts/product/what_it_does', null, [
                    'data' => $section,
                ]);
                break;
            case 'ingredients':
                get_template_part('template-parts/product/ingredients', null, [
                    'data' => $section,
                    'brand' => $brand,
                ]);
                break;
            case 'results':
                get_template_part('template-parts/product/results', null, [
                    'data' => $section,
                ]);
                break;
            case 'right_for_me':
                get_template_part('template-parts/product/right_for_me', null, [
                    'data' => $section,
                    'product' => $product,
                ]);
                break;
            case 'how_to_use':
                get_template_part('template-parts/product/how_to_use', null, [
                    'data' => $section,
                ]);
                break;
            case 'faqs':
                get_template_part('template-parts/product/faqs', null, [
                    'data' => $section,
                ]);
                break;
            case 'complete_the_routine':
                get_template_part('template-parts/product/complete_the_routine', null, [
                    'data' => $section,
                    'product' => $product,
                ]);
                break;
            case 'reviews':
                get_template_part('template-parts/product/reviews', null, [
                    'data' => $section,
                ]);
                break;
            default:
                break;
        }
    }

    return ob_get_clean();
}
