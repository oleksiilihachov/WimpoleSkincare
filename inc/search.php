<?php

add_action('rest_api_init', function () {
    register_rest_route('wimpole/v1', '/search', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => 'wimpole_live_search',
    ]);
});

function wimpole_live_search(WP_REST_Request $request)
{
    $q = trim(sanitize_text_field((string) $request->get_param('q')));

    if (mb_strlen($q) < 2 || ! function_exists('wc_get_product')) {
        return ['products' => []];
    }

    $ids = get_posts([
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'has_password'   => false,
        's'              => $q,
        'orderby'        => 'relevance',
        'posts_per_page' => 5,
        'fields'         => 'ids',
        'tax_query'      => [[
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'exclude-from-search',
            'operator' => 'NOT IN',
        ]],
    ]);

    $products = [];

    foreach ($ids as $id) {
        $product = wc_get_product($id);
        if (! $product) continue;

        $products[] = [
            'name'  => html_entity_decode($product->get_name(), ENT_QUOTES, 'UTF-8'),
            'url'   => get_permalink($id),
            'image' => wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail') ?: wc_placeholder_img_src(),
            'price' => $product->get_price_html(),
        ];
    }

    return ['products' => $products];
}
