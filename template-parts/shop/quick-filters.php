<?php

/** Quick filters in the page header. Clicks are handled by shop-filters.js; without JS they are plain links. */

if (! defined('ABSPATH')) {
    exit;
}

$term    = is_product_taxonomy() ? get_queried_object() : null;
$filters = wimpole_quick_filters($term);

if (! $filters) {
    return;
}

$selected = wimpole_selected();
$price    = wimpole_selected_price();
$orderby  = isset($_GET['orderby']) ? sanitize_key(wp_unslash($_GET['orderby'])) : 'menu_order';
$base     = wimpole_base_url($term);
?>
<ul class="flex flex-wrap gap-[8px] p-0 m-0 list-none" aria-label="Narrow it down">
    <?php foreach ($filters as $filter) :
        $next    = $selected;
        $current = $next[$filter['param']] ?? [];

        $next[$filter['param']] = $filter['active']
            ? array_values(array_diff($current, [$filter['slug']]))
            : array_merge($current, [$filter['slug']]);
    ?>
        <li class="m-0">
            <a class="inline-flex items-center gap-[8px] h-[36px] px-[16px] rounded-full text-[13px] bg-white text-ink font-medium transition-all hover:shadow-[0_0_0_1px_var(--line-2)] aria-[current=true]:!bg-ink aria-[current=true]:!text-white <?php echo $filter['color'] ? '!pl-[14px]' : ''; ?>"
                href="<?php echo esc_url(wimpole_listing_url($base, array_filter($next), $price, $orderby)); ?>"
                data-narrow="<?php echo esc_attr($filter['param'] . ':' . $filter['slug']); ?>"
                <?php echo $filter['active'] ? 'aria-current="true"' : ''; ?>>
                <?php if ($filter['color']) : ?>
                    <i aria-hidden="true" class="w-[10px] h-[10px] rounded-full [background:var(--sw)]" style="--sw:<?php echo esc_attr($filter['color']); ?>"></i>
                <?php endif; ?>
                <?php echo esc_html($filter['label']); ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>