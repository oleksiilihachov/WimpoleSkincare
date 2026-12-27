<?php

defined('ABSPATH') || exit;

add_action('init', function () {
    $taxonomies = [
        // taxonomy => [singular, plural, URL base]
        'concern'      => ['Concern', 'Concerns', 'concern'],
        'product_kind' => ['Product type', 'Product types', 'product-type'],
    ];

    foreach ($taxonomies as $taxonomy => [$singular, $plural, $slug]) {
        $one  = lcfirst($singular);
        $many = lcfirst($plural);

        register_taxonomy($taxonomy, ['product'], [
            'labels'            => [
                'name'          => $plural,
                'singular_name' => $singular,
                'menu_name'     => $plural,
                'all_items'     => "All {$many}",
                'search_items'  => "Search {$many}",
                'add_new_item'  => "Add new {$one}",
                'new_item_name' => "New {$one} name",
                'edit_item'     => "Edit {$one}",
                'update_item'   => "Update {$one}",
                'view_item'     => "View {$one}",
                'parent_item'   => "Parent {$one}",
                'not_found'     => "No {$many} found",
            ],
            'public'            => true,
            'hierarchical'      => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => [
                'slug'         => $slug,
                'with_front'   => false,
                'hierarchical' => true, // /concern/pigmentation/dark-spots/
            ],
        ]);
    }
});

/** Filter-only taxonomies: ticked on the product screen, no pages or URLs of their own. */
function wimpole_filter_taxonomies(): array
{
    return [
        // taxonomy => [label, starting values as slug => name]
        'skin_type'      => ['Skin type', [
            'normal' => 'Normal',
            'dry' => 'Dry',
            'oily' => 'Oily',
            'combination' => 'Combination',
            'sensitive' => 'Sensitive',
        ]],
        'strength'       => ['Strength', [
            'gentle' => 'Gentle',
            'intensive' => 'Intensive',
        ]],
        'key_ingredient' => ['Key ingredient', [
            'vitamin-c' => 'Vitamin C',
            'retinoids' => 'Retinoids',
            'peptides' => 'Peptides',
            'hyaluronic-acid' => 'Hyaluronic acid',
            'niacinamide' => 'Niacinamide',
            'exfoliating-acids' => 'Exfoliating acids',
        ]],
    ];
}

add_action('init', function () {
    foreach (wimpole_filter_taxonomies() as $taxonomy => [$label]) {
        register_taxonomy($taxonomy, ['product'], [
            'labels'            => [
                'name'          => $label,
                'singular_name' => $label,
                'menu_name'     => $label,
                'add_new_item'  => 'Add new ' . lcfirst($label),
                'edit_item'     => 'Edit ' . lcfirst($label),
            ],
            'public'            => false,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'hierarchical'      => true, // checkboxes instead of free typing, so no duplicates from typos
            'rewrite'           => false,
            'query_var'         => false,
            'capabilities'      => [
                'manage_terms' => 'manage_product_terms',
                'edit_terms'   => 'edit_product_terms',
                'delete_terms' => 'delete_product_terms',
                'assign_terms' => 'assign_product_terms',
            ],
        ]);
    }

    // Add the starting values once. Later renames and deletions in the admin are kept.
    if (is_admin() && ! get_option('wimpole_filter_terms_added')) {
        foreach (wimpole_filter_taxonomies() as $taxonomy => [, $terms]) {
            foreach ($terms as $slug => $name) {
                if (! get_term_by('slug', $slug, $taxonomy)) {
                    wp_insert_term($name, $taxonomy, ['slug' => $slug]);
                }
            }
        }
        update_option('wimpole_filter_terms_added', 1);
    }
});
