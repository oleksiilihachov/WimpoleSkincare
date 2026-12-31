<?php

if (! defined('ABSPATH')) {
    exit;
}

$product = $args['product'] ?? null;

if (! $product) {
    return;
}

$acf_fields = get_field('product_fields', 'option');

$brand = $args['brand'] ?? '';

// Brand logo and link (brands are product categories).
$brand_term = null;
foreach (get_the_terms($product->get_id(), 'product_cat') ?: [] as $term) {
    if (! in_array($term->slug, ['uncategorized', 'bundles'], true)) {
        $brand_term = $term;
        break;
    }
}
$logo = $brand_term ? (int) get_term_meta($brand_term->term_id, 'thumbnail_id', true) : 0;

// What can be bought: the product itself, or each of its variations.
$variable = $product->is_type('variable');
$items    = [];

if ($variable) {
    foreach ($product->get_children() as $variation_id) {
        $variation = wc_get_product($variation_id);

        if ($variation && $variation->variation_is_visible()) {
            $items[] = $variation;
        }
    }
}
$items = $items ?: [$product];

$selected = $items[0];
foreach ($items as $item) {
    if ($item->is_purchasable() && $item->is_in_stock()) {
        $selected = $item;
        break;
    }
}

$buyable = function (WC_Product $item): bool {
    return $item->is_purchasable() && $item->is_in_stock() && $item->is_type(['simple', 'variation']);
};

$label = function (WC_Product $item, int $i): string {
    return wp_strip_all_tags(wc_get_formatted_variation($item, true, false)) ?: 'Option ' . ($i + 1);
};


$free_min = wimpole_free_delivery_min();
?>
<div class="flex-1 min-w-0 flex flex-col gap-[24px] max-md:gap-[18px]" data-buybox data-product-name="<?php echo esc_attr(html_entity_decode($product->get_name())); ?>">

    <?php if ($brand) : ?>
        <div class="flex items-center justify-between gap-[16px]">
            <a class="text-ink hover:text-ink no-underline" href="<?php echo esc_url($brand_term ? get_term_link($brand_term) : ''); ?>">
                <?php if ($logo) : ?>
                    <?php echo wp_get_attachment_image($logo, 'medium', false, ['class' => 'block w-auto h-[36px] max-w-[160px] object-contain object-left', 'alt' => $brand]); ?>
                <?php else : ?>
                    <span class="text-[13px] font-semibold tracking-[0.12em] uppercase"><?php echo esc_html($brand); ?></span>
                <?php endif; ?>
            </a>
            <span class="text-[12px] text-ink-2">Authorised UK stockist</span>
        </div>
    <?php endif; ?>

    <h1 class="m-0 font-display font-normal text-[34px] leading-[1.2] text-ink max-md:text-[26px]">
        <?php echo esc_html($product->get_name()); ?>
    </h1>

    <?php if ($product->get_short_description()) : ?>
        <div class="text-[17px] leading-[1.6] text-ink-2 max-md:text-[15px] [&_p]:m-0 [&_p+p]:mt-[10px] [&_ul]:my-[8px] [&_ul]:pl-[18px]">
            <?php echo apply_filters('woocommerce_short_description', $product->get_short_description()); ?>
        </div>
    <?php endif; ?>

    <hr class="w-full m-0 border-0 border-t border-solid border-line">

    <?php foreach ($items as $item) : ?>
        <?php
        if ($item->get_price() === '') {
            continue;
        }
        $ex      = wc_get_price_excluding_tax($item);
        $inc     = wc_get_price_including_tax($item);
        $regular = $item->is_on_sale() ? wc_get_price_excluding_tax($item, ['price' => $item->get_regular_price()]) : null;
        ?>
        <p class="flex flex-wrap items-baseline gap-x-[12px] gap-y-[4px] m-0 [&[hidden]]:hidden" data-price-for="<?php echo (int) $item->get_id(); ?>" <?php echo $item === $selected ? '' : 'hidden'; ?>>
            <?php if ($regular) : ?>
                <del class="text-[18px] text-ink-2 opacity-60"><?php echo wp_kses_post(wc_price($regular)); ?></del>
            <?php endif; ?>
            <strong class="text-[34px] font-semibold leading-[1.1] max-md:text-[28px]"><?php echo wp_kses_post(wc_price($ex)); ?></strong>
            <span class="text-[14px] text-ink-2">
                <?php if ((float) $inc !== (float) $ex) : ?>
                    ex VAT &nbsp;·&nbsp; <?php echo wp_kses_post(wc_price($inc)); ?> inc VAT
                <?php endif; ?>
            </span>
        </p>
    <?php endforeach; ?>

    <?php if ($variable && count($items) > 1) : ?>
        <div class="flex items-center gap-[16px]" role="radiogroup" aria-labelledby="variation-label">
            <span id="variation-label" class="text-[13px] font-medium">
                <?php echo esc_html(wc_attribute_label(array_key_first($product->get_variation_attributes()), $product)); ?>
            </span>
            <div class="flex flex-wrap gap-[8px]">
                <?php foreach ($items as $i => $item) : ?>
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="variation" value="<?php echo (int) $item->get_id(); ?>"
                            data-image="<?php echo (int) $item->get_image_id(); ?>"
                            data-unit="<?php echo esc_attr(wc_get_price_to_display($item)); ?>"
                            data-buyable="<?php echo $buyable($item) ? '1' : ''; ?>"
                            data-max="<?php echo (int) $item->get_max_purchase_quantity(); ?>"
                            <?php checked($item === $selected); ?>>
                        <span class="inline-flex items-center min-h-[38px] px-[18px] rounded-full border border-solid border-line-2 bg-white text-[13px] font-medium peer-checked:border-ink peer-checked:bg-ink peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 <?php echo $buyable($item) ? '' : 'line-through opacity-50'; ?>">
                            <?php echo esc_html($label($item, $i)); ?>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php
    $can_buy = $buyable($selected);
    $max     = $selected->get_max_purchase_quantity(); // -1 = no limit
    $button  = 'flex-1 inline-flex items-center justify-center min-h-[56px] px-[20px] rounded-full bg-ink text-white text-[12px] font-semibold tracking-[0.12em] uppercase no-underline';
    ?>
    <div class="flex items-center gap-[12px] max-md:gap-[8px]">
        <?php if (! $product->is_sold_individually()) : ?>
            <div class="flex items-center justify-between shrink-0 w-[132px] h-[56px] px-[8px] rounded-full border border-solid border-line-2 bg-white max-md:w-[116px]">
                <button class="grid place-items-center w-[40px] h-[40px] p-0 border-0 rounded-full bg-transparent text-ink text-[18px] cursor-pointer hover:bg-sand focus:bg-transparent hover:text-ink focus:text-ink" type="button" data-qty-step="-1" aria-label="Decrease quantity">−</button>
                <input class="!w-[36px] !p-0 !border-0 !bg-transparent text-center text-[15px] font-medium" type="text" inputmode="numeric" value="1" data-qty data-max="<?php echo (int) $max; ?>" aria-label="Quantity">
                <button class="grid place-items-center w-[40px] h-[40px] p-0 border-0 rounded-full bg-transparent text-ink text-[18px] cursor-pointer hover:bg-sand focus:bg-transparent hover:text-ink focus:text-ink" type="button" data-qty-step="1" aria-label="Increase quantity">+</button>
            </div>
        <?php endif; ?>

        <a class="<?php echo esc_attr($button); ?> hover:opacity-90 hover:text-white focus:text-white aria-busy:opacity-50 [&[hidden]]:hidden" data-buy
            href="<?php echo esc_url(add_query_arg('add-to-cart', $selected->get_id(), $product->get_permalink())); ?>"
            data-add-to-cart="<?php echo (int) $selected->get_id(); ?>" data-quantity="1"
            data-name="<?php echo esc_attr(html_entity_decode($product->get_name())); ?>" rel="nofollow" <?php echo $can_buy ? '' : 'hidden'; ?>>Proceed</a>
        <span class="<?php echo esc_attr($button); ?> opacity-40 [&[hidden]]:hidden" data-unavailable <?php echo $can_buy ? 'hidden' : ''; ?>>
            <?php echo $selected->is_in_stock() ? 'Unavailable' : 'Out of stock'; ?>
        </span>
    </div>

    <div class="grid gap-[14px] rounded-[20px] bg-sand px-[24px] py-[22px] max-md:px-[16px] max-md:py-[18px]">
        <?php if ($free_min && ! $product->is_virtual() && $selected->get_price() !== '') : ?>
            <?php
            $total   = wimpole_bag_spent();
            $left    = $free_min - $total;
            $percent = min(100, $total / $free_min * 100);
            ?>
            <div class="grid gap-[14px]" data-delivery data-min="<?php echo esc_attr($free_min); ?>" data-currency="<?php echo esc_attr(html_entity_decode(get_woocommerce_currency_symbol())); ?>">
                <?php echo wimpole_bag_spent_tag(); ?>
                <p class="m-0 text-[14px] font-medium" data-delivery-text aria-live="polite">
                    <?php echo $left > 0 ? 'Add ' . wp_kses_post(wc_price($left)) . ' more for free UK delivery' : 'You’ve unlocked free UK delivery'; ?>
                </p>
                <div class="h-[4px] rounded-[2px] bg-line-2 overflow-hidden" aria-hidden="true">
                    <span class="block h-full bg-ink transition-[width] duration-300" data-delivery-bar style="width:<?php echo esc_attr(round($percent, 2)); ?>%"></span>
                </div>
            </div>
        <?php endif; ?>

        <ul class="grid gap-[10px] m-0 p-0 list-none">
            <?php if ($acf_fields['shipping_note']): ?>
                <li class="flex items-center gap-[10px] m-0 text-[13px] leading-[1.45]">
                    <svg class="shrink-0" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g id="Icon/truck">
                            <path id="Vector" d="M11.6667 8.33333V5.83333H2.5V13.3333H11.6667M11.6667 8.33333V13.3333M11.6667 8.33333H15L17.5 10.8333V13.3333H11.6667" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            <path id="Vector_2" d="M7.08333 14.5833C7.08333 15.2737 6.52369 15.8333 5.83333 15.8333C5.14298 15.8333 4.58333 15.2737 4.58333 14.5833C4.58333 13.893 5.14298 13.3333 5.83333 13.3333C6.52369 13.3333 7.08333 13.893 7.08333 14.5833Z" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            <path id="Vector_3" d="M15.4167 14.5833C15.4167 15.2737 14.857 15.8333 14.1667 15.8333C13.4763 15.8333 12.9167 15.2737 12.9167 14.5833C12.9167 13.893 13.4763 13.3333 14.1667 13.3333C14.857 13.3333 15.4167 13.893 15.4167 14.5833Z" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                    <?php echo $acf_fields['shipping_note']; ?>
                </li>
            <?php endif; ?>
            <?php if (isset($acf_fields['return_policy']['url'])): ?>
                <li class="flex items-center gap-[10px] m-0 text-[13px] leading-[1.45]">
                    <svg class="shrink-0" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g id="Icon/return">
                            <path id="Vector" d="M7.5 5.83333L4.16667 9.16667L7.5 12.5" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            <path id="Vector_2" d="M4.16667 9.16667H12.5C13.3841 9.16667 14.2319 9.51786 14.857 10.143C15.4821 10.7681 15.8333 11.6159 15.8333 12.5C15.8333 13.3841 15.4821 14.2319 14.857 14.857C14.2319 15.4821 13.3841 15.8333 12.5 15.8333H10" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                    <a class="text-inherit underline underline-offset-[3px]"
                        href="<?php echo $acf_fields['return_policy']['url']; ?>"><?php echo $acf_fields['return_policy']['title']; ?></a>
                </li>
            <?php endif; ?>
            <?php if ($acf_fields['authorised_note']): ?>
                <li class="flex items-center gap-[10px] m-0 text-[13px] leading-[1.45]">
                    <svg class="shrink-0" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3 5 6v5c0 4.5 3 8 7 10 4-2 7-5.5 7-10V6l-7-3Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <?php echo str_replace('[brand]', $brand, $acf_fields['authorised_note']); ?>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>