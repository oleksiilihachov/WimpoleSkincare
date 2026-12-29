<?php
$data = $args['data'];

$current  = is_product_taxonomy() ? get_queried_object() : null;
$taxonomy = $current ? $current->taxonomy : 'concern';
$terms    = get_terms(['taxonomy' => $taxonomy, 'parent' => 0, 'hide_empty' => true]);

if (is_wp_error($terms)) {
    return;
}

$terms = array_values(array_filter($terms, fn($term) => ! in_array($term->slug, ['uncategorized', 'bundles'], true)));
$group = ['concern' => 'condition', 'product_kind' => 'type'][$taxonomy] ?? '';
$order = array_flip(wimpole_option_order()[$group] ?? []);

if ($order) {
    usort($terms, fn($a, $b) => [$order[$a->slug] ?? 999, $a->name] <=> [$order[$b->slug] ?? 999, $b->name]);
}

if ($current) {
    $ancestors = get_ancestors($current->term_id, $taxonomy, 'taxonomy');
    $top       = $ancestors ? end($ancestors) : $current->term_id;
    $position  = array_search($top, array_column($terms, 'term_id'), true);

    if ($position !== false) {
        $terms = array_merge(array_slice($terms, $position + 1), array_slice($terms, 0, $position));
    }
}

$terms = array_slice($terms, 0, 6);

if (! $terms) {
    return;
}
?>
<section class="pt-[120px] px-[24px] max-md:px-[8px]" aria-labelledby="explore-title">
    <?php if ($data['label']): ?>
        <p class="m-0 text-ink-2 text-[12px] font-semibold tracking-[0.18em] uppercase">
            <?php echo $data['label']; ?>
        </p>
    <?php endif; ?>
    <?php if ($data['title']): ?>
        <h2 class="font-display font-normal text-[48px] leading-[1.2] m-0 mt-[24px] text-ink max-md:text-[32px]">
            <?php echo $data['title']; ?>
        </h2>
    <?php endif; ?>
    <ul class="mt-[24px] p-0 list-none grid grid-cols-6 gap-[24px] max-xl:grid-cols-3 max-md:grid-cols-2">
        <?php foreach ($terms as $term) :
            $image    = function_exists('get_field') ? get_field('image', $term) : null;
            $image_id = is_array($image) ? (int) $image['ID'] : (int) $image;

            // Brands can use the WooCommerce category thumbnail instead.
            $image_id = $image_id ?: (int) get_term_meta($term->term_id, 'thumbnail_id', true);
        ?>
            <li>
                <a href="<?php echo esc_url(get_term_link($term)); ?>"
                    class="group flex flex-col gap-[12px]">
                    <span class="h-[265px] rounded-[20px] overflow-hidden bg-white">
                        <?php echo $image_id ? wp_get_attachment_image($image_id, 'medium_large', false, [
                            'class' => 'w-full h-full object-cover transition-all group-hover:scale-[1.04]',
                            'alt'   => '',
                        ]) : ''; ?>
                    </span>
                    <span class="flex items-center justify-between font-display text-[20px] text-ink leading-[1.3]">
                        <?php echo esc_html(html_entity_decode($term->name)); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g id="Icon">
                                <path id="Vector" d="M2.66667 8H13.3333M9.33333 12L13.3333 8L9.33333 4" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            </g>
                        </svg>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>