<?php

/** Bag lines and totals. Re-rendered by WooCommerce after every cart change. Prices are ex VAT. */
if (! defined('ABSPATH')) {
    exit;
}

$cart = WC()->cart;
$cart->calculate_totals();

$errors = wc_get_notices('error');
if ($errors) {
    wc_clear_notices();
}

$free  = wimpole_free_delivery();
$total = (float) $cart->get_total('edit');

// Delivery row: only show a price once WooCommerce really has a shipping rate.
$delivery = null;
if ($cart->needs_shipping()) {
    $packages = WC()->shipping()->get_packages();
    $delivery = 'At checkout';

    if ($cart->show_shipping() && ! empty($packages[0]['rates'])) {
        $delivery = $cart->get_shipping_total() > 0 ? wc_price($cart->get_shipping_total()) : 'Free';
    }
}

// "Pairs well with": the first cross-sell of the products in the bag.
$pair = null;
foreach ($cart->get_cross_sells() as $id) {
    $candidate = wc_get_product($id);

    if ($candidate && $candidate->supports('ajax_add_to_cart') && $candidate->is_purchasable() && $candidate->is_in_stock()) {
        $pair = $candidate;
        break;
    }
}

?>
<div data-cart-content class="flex-1 min-h-0 flex flex-col transition-opacity [[aria-busy=true]_&]:opacity-60 [[aria-busy=true]_&]:pointer-events-none">
    <div class="flex-1 min-h-0 overflow-y-auto overscroll-contain px-[32px] pt-[12px] pb-[24px] max-md:px-[16px]">
        <?php foreach ($errors as $error) : ?>
            <p class="mt-0 mb-[12px] text-[14px] text-[#a3392b]" role="alert"><?php echo wp_kses_post($error['notice']); ?></p>
        <?php endforeach; ?>

        <?php if ($cart->is_empty()) : ?>
            <div class="flex flex-col items-start gap-[14px] py-[8px]">
                <p class="!m-0 font-display text-[26px]">Your bag is empty</p>
                <p class="!m-0 text-[15px] leading-[1.5] text-ink-2">Not sure where to start? Our experts can point you to the right products.</p>
                <a class="inline-flex items-center justify-center min-h-[48px] px-[26px] rounded-full bg-ink !text-white text-[12px] font-semibold tracking-[0.12em] uppercase" href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">See expert picks</a>
            </div>
        <?php else : ?>

            <?php if ($free) : ?>
                <div class="rounded-[16px] bg-sand px-[16px] py-[14px] mb-[20px]">
                    <p class="mt-0 mb-[10px] flex items-center gap-[8px] text-[14px] leading-[1.5]">
                        <svg class="shrink-0" width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                            <path d="M1.5 4h8v7h-8zM9.5 6.5h3l2 2.5v2h-5M4 12.5a1.2 1.2 0 100-2.4 1.2 1.2 0 000 2.4zM12 12.5a1.2 1.2 0 100-2.4 1.2 1.2 0 000 2.4z" stroke="#373A36" stroke-linejoin="round" />
                        </svg>
                        <span>
                            <?php echo $free['left'] > 0
                                ? 'Add ' . wp_kses_post(wc_price($free['left'])) . ' more for free UK delivery.'
                                : 'You’ve unlocked free UK delivery (1–2 working days).'; ?>
                        </span>
                    </p>
                    <span class="block h-[6px] rounded-full bg-white overflow-hidden">
                        <span class="block h-full rounded-full <?php echo $free['left'] > 0 ? 'bg-ink' : 'bg-blush'; ?>" style="width:<?php echo (int) $free['percent']; ?>%"></span>
                    </span>
                </div>
            <?php endif; ?>

            <ul class="m-0 p-0 list-none">
                <?php foreach ($cart->get_cart() as $key => $item) :
                    $product = $item['data'];

                    if (! $product || $item['quantity'] <= 0) {
                        continue;
                    }

                    $main  = $item['variation_id'] ? wc_get_product($item['product_id']) : $product;
                    $brand = wimpole_brand_name($item['product_id']);
                    $name  = wimpole_card_name($main, $brand);
                    $link  = $product->is_visible() ? $product->get_permalink($item) : '';
                    $qty   = (int) $item['quantity'];
                    $max   = $product->is_sold_individually() ? 1 : $product->get_max_purchase_quantity(); // -1 = no limit

                    // Second line: size, chosen variation and anything plugins add to the line.
                    $meta = [];
                    if (preg_match('/(\d+(?:\.\d+)?)\s?(ml|g)s?\b/i', $main->get_name(), $size)) {
                        $meta[] = $size[1] . strtolower($size[2]);
                    }
                    $data = trim(wc_get_formatted_cart_item_data($item, true));
                    if ($data !== '') {
                        $meta[] = str_replace("\n", ' · ', $data);
                    }
                ?>
                    <li class="flex items-start gap-[16px] m-0 py-[20px] border-0 border-b border-solid border-line first:pt-0">
                        <span class="shrink-0 w-[72px] h-[88px] rounded-[12px] bg-white overflow-hidden">
                            <?php echo $product->get_image('woocommerce_thumbnail', ['class' => 'w-full h-full object-contain']); ?>
                        </span>

                        <div class="flex-1 min-w-0 flex flex-col gap-[12px]">
                            <div class="flex justify-between gap-[12px]">
                                <div class="min-w-0 flex flex-col gap-[2px]">
                                    <p class="m-0 text-[11px] font-semibold tracking-[0.04em] uppercase leading-[1.3] text-[#8a8b87]">
                                        <?php echo esc_html($brand); ?>
                                    </p>
                                    <?php if ($link) : ?>
                                        <a class="block text-[17px] max-md:text-[15px] font-medium leading-[1.4] text-ink hover:underline underline-offset-[3px]"
                                            href="<?php echo esc_url($link); ?>">
                                            <?php echo esc_html($name); ?>
                                        </a>
                                    <?php else : ?>
                                        <p class="m-0 text-[17px] max-md:text-[15px] font-medium leading-[1.4]">
                                            <?php echo esc_html($name); ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if ($meta) : ?>
                                        <p class="m-0 text-[12px] leading-[1.45] text-[#8a8b87]">
                                            <?php echo esc_html(implode(' · ', $meta)); ?>
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <p class="m-0 text-[15px] font-semibold leading-[1.3] whitespace-nowrap">
                                    <?php echo wp_kses_post(wc_price($item['line_subtotal'])); ?>
                                </p>
                            </div>

                            <div class="flex items-center gap-[16px]">
                                <div class="bqty inline-flex items-center h-[36px] border border-solid border-line-2 rounded-full bg-white" role="group" aria-label="<?php echo esc_attr('Quantity for ' . $name); ?>">
                                    <button type="button" data-cart-qty="<?php echo $qty - 1; ?>" data-key="<?php echo esc_attr($key); ?>" data-dir="down" aria-label="Decrease quantity" <?php disabled($qty <= 1); ?>>−</button>
                                    <span class="min-w-[20px] text-center text-[14px] font-medium"><?php echo $qty; ?></span>
                                    <button type="button" data-cart-qty="<?php echo $qty + 1; ?>" data-key="<?php echo esc_attr($key); ?>" data-dir="up" aria-label="Increase quantity" <?php disabled($max > 0 && $qty >= $max); ?>>+</button>
                                </div>
                                <button type="button" data-cart-qty="0" data-key="<?php echo esc_attr($key); ?>"
                                    class="p-0 border-0 !bg-transparent text-ink-2 text-[13px] underline underline-offset-[3px] cursor-pointer">Remove</button>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php if ($pair) :
                $pair_brand = wimpole_brand_name($pair->get_id());
                $pair_name  = wimpole_card_name($pair, $pair_brand);
            ?>
                <p class="!mt-[20px] !mb-[12px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2">Pairs well with</p>
                <div class="flex items-center gap-[14px] p-[12px] border border-solid border-line rounded-[16px] bg-white">
                    <span class="shrink-0 w-[56px] h-[64px]"><?php echo $pair->get_image('woocommerce_thumbnail', ['class' => '!w-full !h-full object-contain']); ?></span>
                    <div class="flex-1 min-w-0">
                        <p class="!m-0 text-[11px] font-semibold uppercase text-ink-2"><?php echo esc_html($pair_brand); ?></p>
                        <p class="!m-0 text-[14px] leading-[1.4]"><?php echo esc_html($pair_name); ?></p>
                        <p class="!m-0 text-[14px] font-semibold"><?php echo wp_kses_post(wc_price(wc_get_price_excluding_tax($pair))); ?></p>
                    </div>
                    <a class="shrink-0 inline-flex items-center px-[18px] py-[10px] rounded-full border border-solid border-ink !text-ink text-[11px] font-semibold tracking-[0.12em] uppercase aria-busy:opacity-50"
                        href="<?php echo esc_url($pair->get_permalink()); ?>" data-add-to-cart="<?php echo (int) $pair->get_id(); ?>" data-name="<?php echo esc_attr($pair_name); ?>">Proceed</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php if (! $cart->is_empty()) :
        $row = 'flex justify-between gap-[16px] text-[14px] leading-[1.5] text-ink-2';
    ?>
        <footer class="shrink-0 flex flex-col gap-[8px] px-[32px] max-md:px-[16px] pt-[20px] pb-[24px] border-0 border-t border-solid border-line">
            <div class="<?php echo $row; ?>">
                <span>Subtotal (ex VAT)</span><span><?php echo wp_kses_post(wc_price($cart->get_subtotal())); ?></span>
            </div>

            <?php if ($cart->get_discount_total() > 0) : ?>
                <div class="<?php echo $row; ?>">
                    <span>Discount</span><span>−<?php echo wp_kses_post(wc_price($cart->get_discount_total())); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($delivery !== null) : ?>
                <div class="<?php echo $row; ?>">
                    <span>UK delivery</span><span><?php echo wp_kses_post($delivery); ?></span>
                </div>
            <?php endif; ?>

            <?php foreach ($cart->get_fees() as $fee) : ?>
                <div class="<?php echo $row; ?>"><span><?php echo esc_html($fee->name); ?></span><span><?php echo wp_kses_post(wc_price($fee->total)); ?></span></div>
            <?php endforeach; ?>

            <?php if (wc_tax_enabled()) : ?>
                <div class="<?php echo $row; ?>">
                    <span>VAT (20%)</span><span><?php echo wp_kses_post(wc_price($cart->get_total_tax())); ?></span>
                </div>
            <?php endif; ?>

            <div class="flex justify-between items-baseline gap-[16px] mt-[4px] pt-[10px] border-0 border-t border-solid border-line">
                <span class="text-[17px] font-medium">Total</span>
                <strong class="font-display font-normal text-[20px]"><?php echo wp_kses_post(wc_price($total)); ?></strong>
            </div>

            <?php // Text from the design. It is not connected to Super: remove it if Super is not offered. 
            ?>
            <!-- <p class="m-0 text-[12px] leading-[1.45] text-ink-2">
                Or 3 interest-free payments of <?php // echo wp_kses_post(wc_price(floor($total * 100 / 3) / 100)); ?> with Super, plus 1% back.
            </p> -->

            <a class="flex items-center justify-center gap-[8px] min-h-[56px] mt-[8px] rounded-full bg-ink text-white text-[12px] font-semibold tracking-[0.12em] uppercase hover:opacity-90"
                href="<?php echo esc_url(wc_get_checkout_url()); ?>">
                Checkout
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                    <path d="M2.5 8H13.5M9.5 4L13.5 8L9.5 12" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
            <a class="self-center p-[4px] text-[13px] text-ink-2 underline underline-offset-[3px]"
                href="<?php echo esc_url(wc_get_cart_url()); ?>">View bag</a>
        </footer>
    <?php endif; ?>
</div>