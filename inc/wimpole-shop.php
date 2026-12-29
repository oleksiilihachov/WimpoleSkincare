<?php

/**
 * Product listing: filters, sorting and page size.
 * Used by woocommerce/archive-product.php (shop, brands, concerns, product types).
 */

if (! defined('ABSPATH')) {
    exit;
}

const WIMPOLE_PER_PAGE = 9;

/** URL parameter => [label, taxonomy]. Parameter names must not match a taxonomy query var. */
function wimpole_filter_groups(): array
{
    return [
        'type'       => ['Product type', 'product_kind'],
        'condition'  => ['Concern', 'concern'],
        'brand'      => ['Brand', 'product_cat'],
        'skin'       => ['Skin type', 'skin_type'],
        'strength'   => ['Strength', 'strength'],
        'ingredient' => ['Key ingredient', 'key_ingredient'],
    ];
}

function wimpole_sort_options(): array
{
    return [
        'menu_order' => 'Recommended',
        'popularity' => 'Bestselling',
        'date'       => 'Newest',
        'price'      => 'Price: low to high',
        'price-desc' => 'Price: high to low',
    ];
}

/** Order of the options, same as in the header menu. Anything else (brands, new terms) goes A-Z after these. */
function wimpole_option_order(): array
{
    return [
        'type'      => ['cleansers', 'toners-essences', 'serums', 'moisturisers', 'spf', 'eye-care', 'masks-peels', 'body', 'supplements', 'sets-bundles-minis'],
        'condition' => ['acne-blemishes', 'pigmentation', 'ageing-firmness', 'redness', 'dehydration', 'sensitive-skin', 'hair-loss', 'sun-protection', 'barrier-repair', 'dark-circles', 'rosacea', 'eczema-prone'],
        'skin'      => ['normal', 'dry', 'oily', 'combination', 'sensitive'],
        'strength'  => ['gentle', 'intensive'],
    ];
}

/** Ticked filters from the URL: ?brand=heliocare,medik8&type=serums */
function wimpole_selected(): array
{
    $selected = [];

    foreach (array_keys(wimpole_filter_groups()) as $param) {
        $raw    = isset($_GET[$param]) ? wp_unslash($_GET[$param]) : '';
        $raw    = is_array($raw) ? $raw : explode(',', (string) $raw);
        $values = array_values(array_unique(array_filter(array_map('sanitize_title', array_filter($raw, 'is_string')))));

        if ($values) {
            $selected[$param] = $values;
        }
    }

    return $selected;
}

/** [min, max] from the URL, null when not set. */
function wimpole_selected_price(): array
{
    return array_map(function ($param) {
        return isset($_GET[$param]) && is_numeric($_GET[$param]) ? (float) $_GET[$param] : null;
    }, ['price_min', 'price_max']);
}

/**
 * Every product of the current page before filtering, with its filter values and price.
 * One source for both the results and the counters, so they always agree.
 */
function wimpole_listing_data(?WP_Term $term, string $search = ''): array
{
    static $cache = [];
    $key = ($term ? $term->term_id : 0) . '|' . $search;

    if (isset($cache[$key])) {
        return $cache[$key];
    }

    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
        'tax_query'      => WC()->query->get_tax_query([], false), // catalog visibility
    ];

    if ($term) {
        $args['tax_query'][] = ['taxonomy' => $term->taxonomy, 'field' => 'term_id', 'terms' => [$term->term_id]];
    }

    if ($search !== '') {
        $args['s'] = $search;
    }

    $ids      = get_posts($args);
    $products = [];
    $options  = [];

    foreach ($ids as $id) {
        $products[$id] = ['values' => [], 'min' => null, 'max' => null];
    }

    $params = [];
    foreach (wimpole_filter_groups() as $param => [, $taxonomy]) {
        if (taxonomy_exists($taxonomy)) {
            $params[$taxonomy] = $param;
        }
    }

    if ($ids) {
        $all = [];
        foreach (get_terms(['taxonomy' => array_keys($params), 'hide_empty' => false]) as $item) {
            $all[$item->term_id] = $item;
        }

        $relations = wp_get_object_terms($ids, array_keys($params), ['fields' => 'all_with_object_id']);

        foreach ($relations as $relation) {
            $param = $params[$relation->taxonomy];
            $item  = $all[$relation->term_id] ?? null;

            // A sub-condition also counts for its parent.
            while ($item) {
                if (! in_array($item->slug, ['uncategorized', 'bundles'], true)) {
                    $products[$relation->object_id]['values'][$param][$item->slug] = true;

                    if (! $item->parent) {
                        $options[$param][$item->slug] = html_entity_decode($item->name);
                    }
                }
                $item = $item->parent ? ($all[$item->parent] ?? null) : null;
            }
        }

        global $wpdb;
        $in = implode(',', array_map('intval', $ids));

        foreach ($wpdb->get_results("SELECT product_id, min_price, max_price FROM {$wpdb->prefix}wc_product_meta_lookup WHERE product_id IN ($in)") as $row) {
            if ((float) $row->max_price > 0) {
                $products[$row->product_id]['min'] = (float) $row->min_price;
                $products[$row->product_id]['max'] = (float) $row->max_price;
            }
        }
    }

    foreach (['skin' => 'skin_type', 'strength' => 'strength', 'ingredient' => 'key_ingredient'] as $param => $taxonomy) {
        if (taxonomy_exists($taxonomy)) {
            foreach (get_terms(['taxonomy' => $taxonomy, 'hide_empty' => false]) as $item) {
                $options[$param][$item->slug] = html_entity_decode($item->name);
            }
        }
    }

    $order = wimpole_option_order();

    foreach ($options as $param => &$list) {
        natcasesort($list);
        $first = array_intersect_key(array_flip($order[$param] ?? []), $list); // slug => position
        $list  = array_replace($first, $list);
    }
    unset($list);

    return $cache[$key] = ['products' => $products, 'options' => $options];
}

/** OR inside one group, AND between groups. $skip leaves one group out, for its own counters. */
function wimpole_matches(array $product, array $selected, array $price, string $skip = ''): bool
{
    foreach ($selected as $param => $slugs) {
        if ($param !== $skip && ! array_intersect_key($product['values'][$param] ?? [], array_flip($slugs))) {
            return false;
        }
    }

    [$min, $max] = $price;

    if ($min !== null && ($product['max'] === null || $product['max'] < $min)) {
        return false;
    }

    return $max === null || ($product['min'] !== null && $product['min'] <= $max);
}

/** Filter groups with their options and counters, plus the price limits. */
function wimpole_filter_view(?WP_Term $term, string $search = ''): array
{
    $data     = wimpole_listing_data($term, $search);
    $selected = wimpole_selected();
    $price    = wimpole_selected_price();
    $groups   = [];

    foreach (wimpole_filter_groups() as $param => [$label, $taxonomy]) {
        // No "Brand" filter on a brand page, no "Concern" filter on a concern page.
        if (($term && $term->taxonomy === $taxonomy) || empty($data['options'][$param])) {
            continue;
        }

        $counts = [];
        foreach ($data['products'] as $product) {
            if (wimpole_matches($product, $selected, $price, $param)) {
                foreach ($product['values'][$param] ?? [] as $slug => $unused) {
                    $counts[$slug] = ($counts[$slug] ?? 0) + 1;
                }
            }
        }

        $options = [];
        foreach ($data['options'][$param] as $slug => $name) {
            $options[] = [
                'slug'    => (string) $slug,
                'name'    => $name,
                'count'   => $counts[$slug] ?? 0,
                'checked' => in_array((string) $slug, $selected[$param] ?? [], true),
            ];
        }

        $groups[$param] = ['label' => $label, 'options' => $options];
    }

    $mins = array_filter(array_column($data['products'], 'min'));
    $maxs = array_filter(array_column($data['products'], 'max'));

    return [
        'groups' => $groups,
        'bounds' => $mins && $maxs ? [(int) floor(min($mins)), (int) ceil(max($maxs))] : null,
    ];
}

function wimpole_base_url(?WP_Term $term, string $search = ''): string
{
    $url = $term ? get_term_link($term) : get_post_type_archive_link('product');

    return $search === '' ? $url : add_query_arg(['s' => rawurlencode($search), 'post_type' => 'product'], $url);
}

function wimpole_listing_url(string $base, array $selected, array $price, string $orderby): string
{
    $args = array_map(function ($slugs) {
        return implode(',', $slugs);
    }, $selected);

    if ($price[0] !== null) {
        $args['price_min'] = $price[0];
    }
    if ($price[1] !== null) {
        $args['price_max'] = $price[1];
    }
    if ($orderby !== 'menu_order') {
        $args['orderby'] = $orderby;
    }

    return $args ? add_query_arg($args, $base) : $base;
}

// Page size and filtering of the main query. WooCommerce itself handles the sorting.
add_action('pre_get_posts', function (WP_Query $query) {
    if (is_admin() || ! $query->is_main_query() || $query->is_feed()) {
        return;
    }

    if (! $query->is_post_type_archive('product') && ! $query->is_tax(get_object_taxonomies('product'))) {
        return;
    }

    $query->set('posts_per_page', WIMPOLE_PER_PAGE);

    $selected = wimpole_selected();
    $price    = wimpole_selected_price();

    if (! $selected && $price === [null, null]) {
        return;
    }

    $term = $query->is_tax() ? $query->get_queried_object() : null;
    $data = wimpole_listing_data($term, (string) $query->get('s'));
    $ids  = [];

    foreach ($data['products'] as $id => $product) {
        if (wimpole_matches($product, $selected, $price)) {
            $ids[] = $id;
        }
    }

    $query->set('post__in', $ids ?: [0]);
}, 20);

// "Recommended" is the manual product order (Menu order).
add_filter('woocommerce_default_catalog_orderby', function () {
    return 'menu_order';
});

/** Brands live in product categories. */
function wimpole_brand_name(int $product_id): string
{
    $terms = get_the_terms($product_id, 'product_cat');

    foreach (($terms && ! is_wp_error($terms)) ? $terms : [] as $term) {
        if (! in_array($term->slug, ['uncategorized', 'bundles'], true)) {
            return html_entity_decode($term->name);
        }
    }

    return '';
}

/** Product name without the brand in front and the size at the end (both are shown separately). */
function wimpole_card_name(WC_Product $product, string $brand): string
{
    $name = html_entity_decode($product->get_name());
    $name = preg_replace('/[\s\-–,]*\(?\b\d+(?:\.\d+)?\s?(?:ml|mls|g)\b\)?\s*$/iu', '', $name) ?: $name;

    if ($brand === '') {
        return $name;
    }

    $short = preg_replace('/^\s*' . preg_quote($brand, '/') . '\s*[|\-–:]*\s*/iu', '', $name);

    return $short ?: $name;
}

/** Second line of the card, e.g. "Serums · 30ml". */
function wimpole_card_meta(WC_Product $product): string
{
    $parts = [];
    $types = get_the_terms($product->get_id(), 'product_kind');

    if ($types && ! is_wp_error($types)) {
        $parts[] = html_entity_decode($types[0]->name);
    }

    if (preg_match('/(\d+(?:\.\d+)?)\s?(ml|g)s?\b/i', $product->get_name(), $size)) {
        $parts[] = $size[1] . strtolower($size[2]);
    }

    return implode(' · ', $parts);
}

/** The quick filters of a term that have at least one product on its page. */
function wimpole_quick_filters(?WP_Term $term): array
{
    $rows = $term && function_exists('get_field') ? get_field('quick_filters', $term) : null;

    if (! $rows) {
        return [];
    }

    $products = wimpole_listing_data($term)['products'];
    $selected = wimpole_selected();
    $filters  = [];

    foreach ($rows as $row) {
        $param    = (string) ($row['filter_by'] ?? '');
        $taxonomy = wimpole_filter_groups()[$param][1] ?? '';
        $found    = $taxonomy ? get_term((int) ($row['term_' . $param] ?? 0), $taxonomy) : null;

        if (! $found instanceof WP_Term) {
            continue;
        }
        $slug = $found->slug;

        foreach ($products as $product) {
            if (isset($product['values'][$param][$slug])) {
                $filters[] = [
                    'param'  => $param,
                    'slug'   => $slug,
                    'label'  => trim((string) ($row['label'] ?? '')) ?: html_entity_decode($found->name),
                    'color'  => sanitize_hex_color((string) ($row['color'] ?? '')),
                    'active' => in_array($slug, $selected[$param] ?? [], true),
                ];
                break;
            }
        }
    }

    return $filters;
}

/**
 * "Active filter" chips for values that have no checkbox in the sidebar
 * (a sub-concern on its parent's page, for example). Same shape as $chips in listing.php.
 */
function wimpole_quick_chips(array $view, array $selected, array $price, string $orderby, string $base): array
{
    $chips = [];

    foreach ($selected as $param => $slugs) {
        $listed   = array_column($view['groups'][$param]['options'] ?? [], 'slug');
        $taxonomy = wimpole_filter_groups()[$param][1];

        foreach (array_diff($slugs, $listed) as $slug) {
            $term = get_term_by('slug', $slug, $taxonomy);

            if ($term) {
                $rest         = $selected;
                $rest[$param] = array_values(array_diff($slugs, [$slug]));
                $chips[]      = [html_entity_decode($term->name), wimpole_listing_url($base, array_filter($rest), $price, $orderby)];
            }
        }
    }

    return $chips;
}


function get_category_builder_html($sections)
{
    ob_start();
    foreach ($sections as $section) {
        switch ($section['acf_fc_layout']) {
            case 'ready_made_routine':
                get_template_part('template-parts/shop/ready_made_routine', null, [
                    'data' => $section,
                ]);
                break;
            case 'understanding':
                get_template_part('template-parts/shop/understanding', null, [
                    'data' => $section,
                ]);
                break;
            case 'help_cards':
                get_template_part('template-parts/shop/help_cards', null, [
                    'data' => $section,
                ]);
                break;
            case 'faq':
                get_template_part('template-parts/shop/faq', null, [
                    'data' => $section,
                ]);
                break;
            case 'related_categories':
                get_template_part('template-parts/shop/related_categories', null, [
                    'data' => $section,
                ]);
                break;
            default:
                break;
        }
    }

    return ob_get_clean();
}
