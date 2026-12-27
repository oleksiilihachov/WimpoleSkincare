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
?>
<li class="!m-0 min-w-0 flex flex-col gap-[16px]">
    <a class="relative block h-[400px] max-md:h-[220px] rounded-[20px] bg-white overflow-hidden" href="<?php echo esc_url($url); ?>" tabindex="-1" aria-hidden="true">
        <?php echo $product->get_image('woocommerce_single', ['class' => 'absolute inset-0 !w-full !h-full box-border object-contain p-[40px] max-md:p-[20px]']); ?>
        <?php if (! $product->is_in_stock()) : ?>
            <span class="absolute left-[20px] bottom-[20px] max-md:left-[10px] max-md:bottom-[10px] px-[10px] h-[22px] inline-flex items-center rounded-full bg-sand text-ink text-[10px] font-semibold tracking-[0.12em] uppercase">Out of stock</span>
        <?php elseif ($is_new) : ?>
            <span class="absolute left-[20px] bottom-[20px] max-md:left-[10px] max-md:bottom-[10px] px-[10px] h-[22px] inline-flex items-center rounded-full bg-ink text-white text-[10px] font-semibold tracking-[0.12em] uppercase">New</span>
        <?php endif; ?>
    </a>

    <div class="flex flex-col gap-[4px]">
        <p class="!m-0 text-[11px] font-semibold tracking-[0.04em] text-ink-2"><?php echo esc_html($brand); ?></p>
        <h2 class="!m-0 h-[48px] overflow-hidden !text-[17px] max-md:!text-[15px] !font-medium !leading-[24px] !font-body">
            <a class="!text-ink hover:underline underline-offset-[3px]" href="<?php echo esc_url($url); ?>"><?php echo esc_html($name); ?></a>
        </h2>
        <p class="!m-0 h-[21px] text-[14px] leading-[21px] text-ink-2 truncate"><?php echo esc_html($meta); ?></p>
    </div>

    <div class="mt-auto flex items-center justify-between gap-[12px] max-md:flex-col max-md:items-stretch">
        <?php if ($price !== '') : ?>
            <p class="!m-0 text-[19px] max-md:text-[16px] font-semibold whitespace-nowrap">
                <?php echo ($variable ? 'From ' : '') . wp_kses_post(wc_price($price)); ?> ex VAT
            </p>
        <?php endif; ?>
        <a class="inline-flex items-center justify-center min-h-[48px] px-[24px] rounded-full bg-ink !text-white text-[12px] font-semibold tracking-[0.12em] uppercase hover:opacity-90" href="<?php echo esc_url($url); ?>">Proceed</a>
    </div>
</li>
