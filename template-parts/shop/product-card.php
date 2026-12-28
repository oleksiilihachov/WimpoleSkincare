<?php

if (! defined('ABSPATH')) {
    exit;
}

$product = $args['product'] ?? null;

if (! $product) {
    return;
}

$brand = wimpole_brand_name($product->get_id());
$name  = wimpole_card_name($product, $brand);
$meta  = wimpole_card_meta($product);
$url   = $product->get_permalink();

$created = $product->get_date_created();
$is_new  = $created && $created->getTimestamp() > time() - 30 * DAY_IN_SECONDS;

// Prices are shown without VAT.
$variable = $product->is_type('variable');
$price    = $variable ? $product->get_variation_price('min') : $product->get_price();
$price    = $price === '' ? '' : wc_get_price_excluding_tax($product, ['price' => $price]);

// Simple products in stock go straight to the bag; the rest open the product page.
$can_add = $product->supports('ajax_add_to_cart') && $product->is_purchasable() && $product->is_in_stock();
?>
<li class="m-0 min-w-0 flex flex-col gap-[16px] max-md:gap-[10px]">
    <div class="relative block h-[400px] max-md:h-[214px] rounded-[20px] max-md:rounded-[14px] bg-white overflow-hidden  ">
        <?php echo $product->get_image('woocommerce_single', ['class' => 'absolute left-2/4 top-[calc(50%+5px)] -translate-x-2/4 -translate-y-2/4 w-[230px] h-[290px] object-contain max-md:w-[131px] max-md:h-[170px] max-md:top-[calc(50%+4px)]']); ?>
        <?php if (! $product->is_in_stock()) : ?>
            <span class="absolute left-[20px] bottom-[20px] max-md:left-[10px] max-md:bottom-[10px] px-[10px] h-[22px] inline-flex items-center rounded-full bg-sand text-ink text-[10px] font-semibold tracking-[0.12em] uppercase">Out of stock</span>
        <?php elseif ($is_new) : ?>
            <span class="absolute left-[20px] bottom-[20px] flex gap-[6px] max-md:left-[8px] max-md:bottom-[8px]">
                <span class="inline-flex items-center h-[22px] px-[10px] rounded-full bg-ink text-white text-[10px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap">New</span>
            </span>
        <?php endif; ?>
    </div>

    <div class="flex flex-col gap-[4px]">
        <p class="m-0 text-[11px] font-semibold tracking-[0.04em] text-ink-2 leading-[1.3]"><?php echo esc_html($brand); ?></p>
        <a class="text-ink text-[17px] font-medium leading-[1.4] hover:underline underline-offset-[3px] max-md:text-[14px] max-md:leading-[19px]" href="<?php echo esc_url($url); ?>"><?php echo esc_html($name); ?></a>
        <p class="m-0 text-[14px] leading-[1.5] text-ink-2 truncate"><?php echo esc_html($meta); ?></p>
    </div>

    <div class="mt-auto flex flex-wrap items-center justify-between gap-[12px] max-md:flex-col max-md:items-stretch max-md:gap-[10px]">
        <?php if ($price !== '') : ?>
            <p class="m-0 text-[19px] max-md:text-[15px] font-semibold whitespace-nowrap">
                <?php echo ($variable ? 'From ' : '') . wp_kses_post(wc_price($price)); ?> ex VAT
            </p>
        <?php endif; ?>
        <a class="inline-flex items-center justify-center min-h-[48px] px-[26px] py-[15px] rounded-full bg-ink text-white text-[12px] font-semibold tracking-[0.12em] uppercase hover:opacity-90 max-md:min-h-[38px] max-md:px-[10px] max-md:py-0 aria-busy:opacity-50"
            href="<?php echo esc_url($url); ?>"
            <?php if ($can_add) : ?>
                data-add-to-cart="<?php echo (int) $product->get_id(); ?>" data-name="<?php echo esc_attr($name); ?>" rel="nofollow"
            <?php endif; ?>>Proceed</a>
    </div>
</li>