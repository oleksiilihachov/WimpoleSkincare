<?php

/**
 * Collections: product lists with their own pages, /collection/<slug>/.
 * They use the same archive template and filters as concerns and product types.
 * "New in" and "Bestsellers" fill themselves; any other collection is ticked on the product screen.
 */

if (! defined('ABSPATH')) {
    exit;
}

const WIMPOLE_COLLECTION_SIZE = 24; // products in each automatic collection

add_action('init', function () {
    register_taxonomy('wimpole_collection', ['product'], [
        'labels'            => [
            'name'          => 'Collections',
            'singular_name' => 'Collection',
            'menu_name'     => 'Collections',
            'add_new_item'  => 'Add new collection',
            'edit_item'     => 'Edit collection',
        ],
        'public'            => true,
        'hierarchical'      => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,
        'rewrite'           => ['slug' => 'collection', 'with_front' => false],
    ]);
});

/** The products an automatic collection should hold right now. */
function wimpole_collection_ids(string $slug): array
{
    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'fields'         => 'ids',
        'posts_per_page' => WIMPOLE_COLLECTION_SIZE,
        'no_found_rows'  => true,
        'tax_query'      => WC()->query->get_tax_query([], false), // catalog visibility
    ];

    if ($slug === 'bestsellers') {
        $args['meta_key']   = 'total_sales';
        $args['orderby']    = 'meta_value_num';
        $args['order']      = 'DESC';
        $args['meta_query'] = [['key' => 'total_sales', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC']];
    } else {
        $args['orderby'] = 'date';
        $args['order']   = 'DESC';
    }

    return get_posts($args);
}

function wimpole_sync_collections(): void
{
    foreach (['new-in' => 'New in', 'bestsellers' => 'Bestsellers'] as $slug => $name) {
        $term = get_term_by('slug', $slug, 'wimpole_collection');

        if ($term) {
            $term_id = $term->term_id;
        } else {
            $created = wp_insert_term($name, 'wimpole_collection', ['slug' => $slug]);

            if (is_wp_error($created)) {
                continue;
            }
            $term_id = (int) $created['term_id'];
        }

        $now    = wimpole_collection_ids($slug);
        $before = get_objects_in_term($term_id, 'wimpole_collection');

        foreach (array_diff($before, $now) as $product_id) {
            wp_remove_object_terms((int) $product_id, $term_id, 'wimpole_collection');
        }
        foreach (array_diff($now, $before) as $product_id) {
            wp_add_object_terms((int) $product_id, $term_id, 'wimpole_collection');
        }
    }
}

// Twice a day, on an ordinary visit, so it does not depend on WP-Cron.
add_action('wp_loaded', function () {
    if (function_exists('WC') && ! get_transient('wimpole_collections_synced')) {
        set_transient('wimpole_collections_synced', 1, 12 * HOUR_IN_SECONDS);
        wimpole_sync_collections();
    }
});
