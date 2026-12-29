<?php

/**
 * Toolbar, filters, product grid and pagination.
 * Everything inside [data-shop] is re-rendered by shop-filters.js.
 */

if (! defined('ABSPATH')) {
    exit;
}

global $wp_query;

$term   = is_product_taxonomy() ? get_queried_object() : null;
$search = is_search() ? get_search_query(false) : '';
$view   = wimpole_filter_view($term, $search);
$base   = wimpole_base_url($term, $search);

$selected = wimpole_selected();
$price    = wimpole_selected_price();

$sorts   = wimpole_sort_options();
$orderby = isset($_GET['orderby']) ? sanitize_key(wp_unslash($_GET['orderby'])) : 'menu_order';
$orderby = isset($sorts[$orderby]) ? $orderby : 'menu_order';

$total = (int) $wp_query->found_posts;
$paged = max(1, (int) get_query_var('paged'));
$from  = $total ? ($paged - 1) * WIMPOLE_PER_PAGE + 1 : 0;
$to    = min($total, $paged * WIMPOLE_PER_PAGE);
$label = $total . ($total === 1 ? ' product' : ' products');

$clear_url = wimpole_listing_url($base, [], [null, null], $orderby);

// Active filters, each with the URL that removes it.
$chips = [];
foreach ($view['groups'] as $param => $group) {
    foreach ($group['options'] as $option) {
        if ($option['checked']) {
            $rest         = $selected;
            $rest[$param] = array_values(array_diff($rest[$param], [$option['slug']]));
            $chips[]      = [$option['name'], wimpole_listing_url($base, array_filter($rest), $price, $orderby)];
        }
    }
}
if ($price !== [null, null]) {
    $text    = '£' . ($price[0] ?? $view['bounds'][0] ?? 0) . ' – £' . ($price[1] ?? $view['bounds'][1] ?? 0);
    $chips[] = [$text, wimpole_listing_url($base, $selected, [null, null], $orderby)];
}

// Quick filters that have no checkbox in the sidebar.
$chips = array_merge($chips, wimpole_quick_chips($view, $selected, $price, $orderby, $base));

$pill = 'inline-flex items-center gap-[8px] px-[16px] py-[10px] rounded-full border border-solid border-line-2 !bg-transparent text-ink text-[13px] font-medium cursor-pointer hover:border-ink';
?>

<style>
    #wpadminbar {
        display: none;
    }
</style>
<div data-shop data-base="<?php echo esc_url($base); ?>" class="group scroll-mt-[24px]">

    <div class="toolbar flex items-center justify-between gap-[16px] px-[24px] max-md:px-[16px] py-[18px] border-0 border-y border-solid border-line max-md:grid max-md:grid-cols-2 max-md:gap-[12px]">
        <div class="flex items-center flex-wrap gap-[16px] min-w-0 max-md:contents">
            <button type="button" data-shop-toggle class="<?php echo $pill; ?>  max-md:w-full max-md:h-[43px] max-md:justify-center max-md:px-[6px] ">
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <g id="Icon/filter">
                        <path id="Vector" d="M2.66667 4.66667H9.33333M12 4.66667H13.3333M2.66667 11.3333H5.33333M8 11.3333H13.3333" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        <path id="Vector_2" d="M12 4.66667C12 5.40305 11.403 6 10.6667 6C9.93029 6 9.33333 5.40305 9.33333 4.66667C9.33333 3.93029 9.93029 3.33333 10.6667 3.33333C11.403 3.33333 12 3.93029 12 4.66667Z" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        <path id="Vector_3" d="M8 11.3333C8 12.0697 7.40305 12.6667 6.66667 12.6667C5.93029 12.6667 5.33333 12.0697 5.33333 11.3333C5.33333 10.597 5.93029 10 6.66667 10C7.40305 10 8 10.597 8 11.3333Z" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                    </g>
                </svg>
                <span class="[[data-filters=hidden]_&]:hidden max-lg:hidden">Hide filters</span>
                <span class="hidden [[data-filters=hidden]_&]:inline max-lg:hidden">Show filters</span>
                <span class="hidden max-lg:!inline">Filter</span>
            </button>

            <p class="m-0 text-[15px] font-semibold whitespace-nowrap max-md:order-2 max-md:col-span-full" aria-live="polite"><?php echo esc_html($label); ?></p>

            <?php if ($chips) : ?>
                <div class="flex flex-wrap items-center gap-[8px] max-md:order-3 max-md:hidden ">
                    <?php foreach ($chips as [$name, $url]) : ?>
                        <a data-shop-link href="<?php echo esc_url($url); ?>" class="inline-flex items-center gap-[8px] h-[34px] pl-[14px] pr-[12px] rounded-full bg-ink text-white text-[13px] font-medium">
                            <?php echo esc_html($name); ?> <span aria-hidden="true" class="text-[16px] leading-none opacity-[0.8]">×</span><span class="sr-only">Remove filter</span>
                        </a>
                    <?php endforeach; ?>
                    <a data-shop-link href="<?php echo esc_url($clear_url); ?>" class="px-[4px] text-[13px] text-ink-2 underline underline-offset-[3px]">Clear all</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="sort relative shrink-0 max-md:order-1 max-md:min-w-0" data-sort-box>
            <input type="hidden" name="orderby" form="wimpole-filters" value="<?php echo esc_attr($orderby); ?>" data-sort>

            <button class="!bg-transparent inline-flex items-center gap-[8px] px-[18px] py-[12px] border border-solid border-line-2 rounded-full text-[13px] text-ink font-medium leading-[1.3] transition-all cursor-pointer hover:border-ink aria-expanded:border-ink max-md:w-full max-md:h-[43px] max-md:px-[6px] max-md:justify-center max-md:gap-[6px]"
                type="button" data-sort-open aria-expanded="false" aria-controls="sort-menu">
                <span class="whitespace-nowrap">Sort:</span>
                <strong class="font-medium min-w-0 truncate"><?php echo esc_html($sorts[$orderby]); ?></strong>
                <svg class="shrink-0 block transition-transform max-md:order-first [[aria-expanded=true]_&]:rotate-180" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                    <path d="M3.5 5.54167L7 9.04167L10.5 5.54167" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                </svg>
            </button>

            <!-- Dimmed page behind the bottom sheet, phones only -->
            <div data-sort-scrim data-sort-close hidden class="fixed inset-0 z-[1000] bg-[rgba(55,58,54,0.45)] md:!hidden"></div>

            <!-- Desktop: dropdown. Phones: bottom sheet. -->
            <div id="sort-menu" data-sort-menu hidden
                class="absolute right-0 top-[calc(100%+8px)] z-[1001] w-[240px] p-[8px] bg-white border border-solid border-line rounded-[16px] shadow-[0_12px_32px_rgba(55,58,54,0.12)] max-md:fixed max-md:left-0 max-md:right-0 max-md:top-auto max-md:bottom-0 max-md:w-auto max-md:max-h-[85vh] max-md:overflow-y-auto max-md:border-0 max-md:rounded-t-[24px] max-md:rounded-b-none max-md:px-[16px] max-md:pt-[34px] max-md:pb-[28px]">
                <span aria-hidden="true" class="md:hidden absolute left-1/2 top-[16px] ml-[-20px] w-[40px] h-[4px] rounded-[2px] bg-line-2"></span>

                <div class="md:hidden flex items-center justify-between pb-[10px]">
                    <p class="m-0 font-display text-[24px] leading-[30px] text-ink">Sort by</p>
                    <button type="button" data-sort-close aria-label="Close sort"
                        class="grid place-items-center w-[44px] h-[44px] my-[-7px] mr-[-11px] p-0 border-0 !bg-transparent text-ink cursor-pointer">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true">
                            <path d="M5.5 5.5L16.5 16.5M16.5 5.5L5.5 16.5" stroke="#373A36" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                    </button>
                </div>

                <?php foreach ($sorts as $key => $name) :
                    $current = $key === $orderby; ?>
                    <a data-shop-link
                        data-sort-option
                        rel="nofollow"
                        aria-current="<?php echo $current ? 'true' : 'false'; ?>"
                        href="<?php echo esc_url(wimpole_listing_url($base, $selected, $price, $key)); ?>"
                        class="flex items-center justify-between gap-[12px] px-[14px] py-[12px] rounded-[10px] text-[14px] text-ink transition-all hover:bg-sand focus-visible:bg-sand max-md:px-[4px] max-md:py-[17px] max-md:rounded-none max-md:border-0 max-md:border-t max-md:border-solid max-md:border-line max-md:text-[15px] max-md:leading-[24px] max-md:hover:bg-transparent <?php echo $current ? 'font-semibold' : 'font-normal'; ?>">
                        <span><?php echo esc_html($name); ?></span>
                        <span aria-hidden="true" class="max-md:hidden"><?php echo $current ? '✓' : ''; ?></span>
                        <span aria-hidden="true" class="md:hidden shrink-0 box-border w-[22px] h-[22px] rounded-full border-[1.5px] border-solid <?php echo $current ? 'border-ink bg-[radial-gradient(circle,#373A36_5.5px,transparent_6px)]' : 'border-line-2'; ?>"></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>



    <div class="flex items-start gap-[48px] px-[24px] max-md:px-[8px] pt-[32px]">

        <aside class="shop-sidebar w-[272px] shrink-0 sticky top-[24px] max-h-[calc(100vh-48px)] overflow-y-auto pr-[20px] box-content mr-[-20px] [[data-filters=hidden]_&]:hidden max-lg:hidden max-lg:[[data-sheet=open]_&]:block max-lg:fixed max-lg:inset-0 max-lg:z-[1000] max-lg:w-auto max-lg:max-h-none max-lg:mr-0 max-lg:overflow-y-auto max-lg:px-[16px] max-lg:bg-[#f9f8f6]"
            data-shop-panel aria-label="Filters">
            <form id="wimpole-filters" data-shop-form method="get" action="<?php echo esc_url($term ? get_term_link($term) : get_post_type_archive_link('product')); ?>"
                class="m-0 max-lg:flex max-lg:flex-col max-lg:h-full">
                <?php if ($search !== '') : ?>
                    <input type="hidden" name="s" value="<?php echo esc_attr($search); ?>">
                    <input type="hidden" name="post_type" value="product">
                <?php endif; ?>

                <div class="flex items-center justify-between pb-[16px] max-lg:sticky max-lg:top-0  max-lg:py-[18px]">
                    <h2 class="m-0 text-[15px] font-semibold leading-[1.3] flex items-center gap-[10px] max-lg:font-display max-lg:text-[24px] max-lg:font-normal max-lg:leading-[30px]">
                        <svg class="max-lg:!hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <g id="Icon/filter">
                                <path id="Vector" d="M2.66667 4.66667H9.33333M12 4.66667H13.3333M2.66667 11.3333H5.33333M8 11.3333H13.3333" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                <path id="Vector_2" d="M12 4.66667C12 5.40305 11.403 6 10.6667 6C9.93029 6 9.33333 5.40305 9.33333 4.66667C9.33333 3.93029 9.93029 3.33333 10.6667 3.33333C11.403 3.33333 12 3.93029 12 4.66667Z" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                <path id="Vector_3" d="M8 11.3333C8 12.0697 7.40305 12.6667 6.66667 12.6667C5.93029 12.6667 5.33333 12.0697 5.33333 11.3333C5.33333 10.597 5.93029 10 6.66667 10C7.40305 10 8 10.597 8 11.3333Z" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            </g>
                        </svg>
                        Filter
                    </h2>
                    <div class="flex items-center gap-[16px]">
                        <?php if ($chips) : ?>
                            <a data-shop-link href="<?php echo esc_url($clear_url); ?>" class="text-[13px] font-medium text-ink-2 underline underline-offset-[3px] max-lg:hidden">Clear all</a>
                        <?php endif; ?>
                        <button type="button" data-shop-close class="hidden max-lg:grid place-items-center w-[44px] h-[44px] my-[-7px] p-0 border-none !bg-transparent text-ink" aria-label="Close filters">
                            <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <g id="Icon/close">
                                    <path id="Vector" d="M5 5L15 15M15 5L5 15" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                </g>
                            </svg>
                        </button>
                    </div>
                </div>

                <?php foreach ($view['groups'] as $param => $group) :
                    $long = $param === 'brand' && count($group['options']) > 8; ?>
                    <details class="group/f border-0 border-t border-solid border-line py-[20px]" data-group="<?php echo esc_attr($param); ?>" open>
                        <summary class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden text-[13px] font-medium max-lg:text-[15px] max-lg:font-semibold max-lg:leading-[19px]">
                            <?php echo esc_html($group['label']); ?>
                            <svg class="group-open/f:rotate-180 transition-transform" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <g id="Icon/chevron-down">
                                    <path id="Vector" d="M3.5 5.54167L7 9.04167L10.5 5.54167" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                </g>
                            </svg>
                        </summary>

                        <div class="mt-[14px] grid gap-[14px]">
                            <?php if ($long) : ?>
                                <label class="flex items-center gap-[8px] h-[40px] px-[14px] border border-solid border-line-2 rounded-full bg-white focus-within:border-ink">
                                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <g id="Icon/search">
                                            <path id="Vector" d="M13.125 8.25C13.125 10.9424 10.9424 13.125 8.25 13.125C5.55761 13.125 3.375 10.9424 3.375 8.25C3.375 5.55761 5.55761 3.375 8.25 3.375C10.9424 3.375 13.125 5.55761 13.125 8.25Z" stroke-width="1.125" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                            <path id="Vector_2" d="M12 12L15.375 15.375" stroke-width="1.125" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                        </g>
                                    </svg>
                                    <input type="search" data-brand-search placeholder="Search brands" aria-label="Search brands"
                                        class="flex-1 min-w-0 border-none !bg-transparent text-[13px] text-ink p-0 outline-none">
                                </label>
                            <?php endif; ?>

                            <?php foreach ($group['options'] as $index => $option) :
                                $empty = ! $option['count'] && ! $option['checked']; ?>
                                <label data-option <?php echo $long && $index >= 8 && ! $option['checked'] ? 'data-extra hidden' : ''; ?>
                                    class="fcheck flex [&[hidden]]:hidden items-center gap-[10px] m-0 text-[14px] leading-[1.3] cursor-pointer <?php echo $empty ? 'opacity-40' : ''; ?>">
                                    <input type="checkbox" name="<?php echo esc_attr($param); ?>[]" data-param="<?php echo esc_attr($param); ?>" value="<?php echo esc_attr($option['slug']); ?>"
                                        <?php checked($option['checked']); ?> <?php disabled($empty); ?>>
                                    <span data-option-name><?php echo esc_html($option['name']); ?></span>
                                    <small class="ml-auto text-[13px] text-ink-2"><?php echo (int) $option['count']; ?></small>
                                </label>
                            <?php endforeach; ?>

                            <?php if ($long) : ?>
                                <button type="button" data-more data-label="Show all <?php echo count($group['options']); ?>"
                                    class="justify-self-start p-0 border-0 !bg-transparent text-ink text-[13px] font-medium underline underline-offset-[3px]">
                                    Show all <?php echo count($group['options']); ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </details>
                <?php endforeach; ?>

                <?php if ($view['bounds'] && $view['bounds'][0] < $view['bounds'][1]) :
                    [$low, $high] = $view['bounds'];
                    $min   = min(max($price[0] ?? $low, $low), $high);
                    $max   = max(min($price[1] ?? $high, $high), $low);
                ?>
                    <details class="group/f border-0 border-t border-solid border-line py-[20px]" data-group="price" open>
                        <summary class="flex items-center justify-between cursor-pointer list-none [&::-webkit-details-marker]:hidden text-[13px] font-medium max-lg:text-[15px] max-lg:font-semibold max-lg:leading-[19px]">
                            Price
                            <svg class="group-open/f:rotate-180 transition-transform" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <g id="Icon/chevron-down">
                                    <path id="Vector" d="M3.5 5.54167L7 9.04167L10.5 5.54167" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                </g>
                            </svg>
                        </summary>

                        <div class="mt-[14px] grid gap-[14px]" data-price-range>
                            <div class="price-range__track">
                                <span data-fill class="price-range__fill" style="left:<?php echo round(($min - $low) / ($high - $low) * 100, 2); ?>%;right:<?php echo round(($high - $max) / ($high - $low) * 100, 2); ?>%"></span>
                                <input type="range" data-range="0" min="<?php echo $low; ?>" max="<?php echo $high; ?>" value="<?php echo esc_attr($min); ?>" aria-label="Minimum price">
                                <input type="range" data-range="1" min="<?php echo $low; ?>" max="<?php echo $high; ?>" value="<?php echo esc_attr($max); ?>" aria-label="Maximum price">
                            </div>
                            <div class="flex gap-[10px]">
                                <?php foreach ([['price_min', 'Min £', $min, $low], ['price_max', 'Max £', $max, $high]] as [$name, $text, $value, $bound]) : ?>
                                    <label class="flex-1 min-w-0 h-[44px] m-0 flex items-center gap-[10px] px-[16px] rounded-full border border-solid border-line-2 bg-transparent text-[13px] text-ink-2">
                                        <?php echo esc_html($text); ?>
                                        <span class="flex items-center text-[14px] font-medium text-ink">
                                            <input type="number" name="<?php echo $name; ?>" data-price data-bound="<?php echo $bound; ?>" min="<?php echo $low; ?>" max="<?php echo $high; ?>" value="<?php echo esc_attr($value); ?>"
                                                class="w-full min-w-0 p-0 m-0 border-none shadow-none outline-none !bg-transparent text-inherit">
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p class="m-0 text-[12px] text-ink-2">Prices shown ex VAT</p>
                        </div>
                    </details>
                <?php endif; ?>

                <noscript><button type="submit" class="<?php echo $pill; ?>">Apply filters</button></noscript>

                <div class="hidden max-lg:flex sticky bottom-0 z-10 mt-auto pt-[16px] pb-[28px] gap-[12px]">
                    <a data-shop-link href="<?php echo esc_url($clear_url); ?>" class="inline-flex items-center justify-center min-h-[48px] px-[26px] py-[15px] rounded-full border border-solid border-ink text-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2] whitespace-nowrap">
                        Clear all
                    </a>
                    <button type="button" data-shop-close class="!w-full !min-h-[52px] !rounded-full !border-0 !bg-ink !text-white !text-[12px] !font-semibold tracking-[0.12em] uppercase [[aria-busy=true]_&]:opacity-60 transition-opacity">
                        <span class="[[aria-busy=true]_&]:hidden">Show <?php echo esc_html($label); ?></span>
                        <span class="hidden [[aria-busy=true]_&]:inline">Loading...</span>
                    </button>
                </div>
            </form>
        </aside>

        <div class="flex-1 min-w-0 [[aria-busy=true]_&]:opacity-50 transition-opacity">
            <?php if (have_posts()) : ?>
                <ul class="m-0 p-0 list-none grid grid-cols-3 lg:[[data-filters=hidden]_&]:grid-cols-4 gap-x-[24px] gap-y-[48px] max-md:grid-cols-2 max-md:gap-x-[8px] max-md:gap-y-[32px] max-sm:grid-cols-1">
                    <?php while (have_posts()) : the_post();
                        get_template_part('template-parts/shop/product-card', null, ['product' => wc_get_product(get_the_ID())]);
                    endwhile; ?>
                </ul>
            <?php else : ?>
                <div class="p-[48px] text-center bg-white rounded-[20px] text-ink-2">
                    <p class="!m-0">No products match these filters.</p>
                    <?php if ($chips) : ?>
                        <a data-shop-link href="<?php echo esc_url($clear_url); ?>" class="inline-block mt-[12px] !text-ink underline underline-offset-[3px]">Clear all</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($wp_query->max_num_pages > 1) : ?>
        <nav data-pagination class="flex flex-col items-center gap-[20px] px-[24px] pt-[64px]" aria-label="Pagination">
            <p class="m-0 text-[14px] text-ink-2"><?php echo esc_html("Showing {$from}–{$to} of {$total}"); ?></p>
            <div class="shop-pager flex flex-wrap justify-center gap-[8px]">
                <?php echo paginate_links([
                    'total'     => $wp_query->max_num_pages,
                    'current'   => $paged,
                    'mid_size'  => 1,
                    'prev_text' => '<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none"><g id="Icon/chevron-left"><path id="Vector" d="M9.66667 4L5.66667 8L9.66667 12" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36"/></g></svg>',
                    'next_text' => '<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none"><g id="Icon/chevron-right"><path id="Vector" d="M6.33333 4L10.3333 8L6.33333 12" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36"/></g></svg>',
                ]); ?>
            </div>
        </nav>
    <?php endif; ?>
</div>