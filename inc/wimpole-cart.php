<?php

/**
 * Cart drawer: data and AJAX. Markup lives in template-parts/cart/.
 * Adding to the bag uses WooCommerce's own wc-ajax=add_to_cart.
 */

if (! defined('ABSPATH')) {
    exit;
}

function wimpole_template(string $slug): string
{
    ob_start();
    get_template_part($slug);

    return ob_get_clean();
}

/**
 * Progress towards free delivery, read from the "Free shipping" method of the customer's zone.
 * Null when there is no such method with a minimum order, so nothing is promised by mistake.
 */
function wimpole_free_delivery(): ?array
{
    $cart = WC()->cart;

    if ($cart->is_empty() || ! $cart->needs_shipping()) {
        return null;
    }

    $packages = $cart->get_shipping_packages();
    $zone     = WC_Shipping_Zones::get_zone_matching_package($packages[0] ?? []);

    foreach ($zone->get_shipping_methods(true) as $method) {
        if ($method->id !== 'free_shipping' || ! in_array($method->requires, ['min_amount', 'either'], true)) {
            continue;
        }

        $min = (float) wc_format_decimal($method->min_amount);

        if ($min <= 0) {
            continue;
        }

        // With "amount OR coupon", a free shipping coupon unlocks delivery on its own.
        if ($method->requires === 'either') {
            foreach ($cart->get_coupons() as $coupon) {
                if ($coupon->get_free_shipping() && $coupon->is_valid()) {
                    return ['left' => 0, 'percent' => 100];
                }
            }
        }

        // Same sum WooCommerce compares with the minimum.
        $spent = (float) $cart->get_displayed_subtotal();

        if ($method->ignore_discounts !== 'yes') {
            $spent -= (float) $cart->get_discount_total();

            if ($cart->display_prices_including_tax()) {
                $spent -= (float) $cart->get_discount_tax();
            }
        }

        return [
            'left'    => max(0, round($min - $spent, 2)),
            'percent' => min(100, (int) floor($spent / $min * 100)),
        ];
    }

    return null;
}

// Parts of the page that WooCommerce sends back after every cart change.
add_filter('woocommerce_add_to_cart_fragments', function (array $fragments) {
    $fragments['div[data-cart-content]']     = wimpole_template('template-parts/cart/drawer-content');
    $fragments['span[data-cart-count]']      = wimpole_template('template-parts/cart/count');
    $fragments['span[data-cart-title-count]'] = '<span data-cart-title-count class="text-[13px] text-ink-2 font-body">(' . (int) WC()->cart->get_cart_contents_count() . ')</span>';

    return $fragments;
});

// Quantity and "Remove" in the drawer. Quantity 0 removes the line.
add_action('wc_ajax_wimpole_cart_qty', function () {
    $key      = isset($_POST['key']) ? wc_clean(wp_unslash($_POST['key'])) : '';
    $quantity = isset($_POST['quantity']) ? max(0, (int) $_POST['quantity']) : 0;
    $item     = WC()->cart->get_cart_item($key);

    if ($item) {
        $product = $item['data'];

        if ($quantity === 0) {
            WC()->cart->remove_cart_item($key);
        } elseif (! $product->has_enough_stock($quantity) || ($product->is_sold_individually() && $quantity > 1)) {
            wc_add_notice('Sorry, we don’t have that many in stock.', 'error');
        } elseif (apply_filters('woocommerce_update_cart_validation', true, $key, $item, $quantity)) {
            WC()->cart->set_quantity($key, $quantity);
        }
    }

    WC_AJAX::get_refreshed_fragments();
});


add_action('wp_footer', function () {
    if (! is_cart() && ! is_checkout()) {
        get_template_part('template-parts/cart/drawer');
    }
});

// The script is part of the theme bundle (ws-scripts), so only its settings are added here.
add_action('wp_enqueue_scripts', function () {
    wp_localize_script('ws-scripts', 'wimpoleCart', [
        'ajax' => add_query_arg('wc-ajax', '%%endpoint%%', home_url('/', 'relative')),
    ]);
}, 30);