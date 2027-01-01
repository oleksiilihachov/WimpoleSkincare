<?php
$data = $args['data'];
$main_product = $args['product'];
$steps = [];

foreach (($data['products'] ?? []) ?: [] as $item) {
    $product = $item['product'] ? wc_get_product($item['product']) : null;

    $brand = wimpole_brand_name($product->get_id());

    $steps[] = [
        'product' => $product,
        'brand'   => $brand,
        'name'    => wimpole_card_name($product, $brand),
        'can_add' => $product->is_type(['simple', 'variation']) && $product->is_purchasable() && $product->is_in_stock(),
        'instruction' => $item['instruction'],
        'order' => $item['order'],
    ];
}

$list = [];
foreach ($steps as $step) {
    $list[] = ['order' => (int) $step['order'], 'label' => trim($step['brand'] . ' ' . $step['name'])];
}
$main_brand = wimpole_brand_name($main_product->get_id());
$list[] = [
    'order' => (int) $data['main_product_step_order'],
    'label' => trim($main_brand . ' ' . wimpole_card_name($main_product, $main_brand)) . ' (this product)',
];
usort($list, fn($a, $b) => $a['order'] <=> $b['order']);

$all   = array_column($steps, 'product');
$all[] = $main_product;

$ids    = [];
$total  = 0;
$basket = 0;

foreach ($all as $item) {
    if (! $item->is_type(['simple', 'variation']) || ! $item->is_purchasable() || ! $item->is_in_stock()) {
        continue;
    }

    $ids[]   = $item->get_id();
    $total  += (float) wc_get_price_excluding_tax($item);
    $basket += (float) wc_get_price_to_display($item);
}
$free_min = wimpole_free_delivery_min();
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="ctr-title">
    <div class="flex items-end justify-between gap-[24px]">
        <div>
            <?php if ($data['label']): ?>
                <p class="m-0 flex items-center gap-[10px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
                    <?php echo $data['label']; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['title']): ?>
                <h2 class="font-display font-normal text-[48px] leading-[1.2] m-0 mt-[12px] text-ink max-md:text-[28px]">
                    <?php echo $data['title']; ?>
                </h2>
            <?php endif; ?>
        </div>
        <?php if (isset($data['routine_link']['url'])): ?>
            <a class="inline-flex text-ink items-center gap-[8px] py-[4px] border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap transition-all hover:opacity-[0.88]"
                href="<?php echo $data['routine_link']['url']; ?>">
                <?php echo $data['routine_link']['title']; ?>
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <g id="Icon">
                        <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                    </g>
                </svg>
            </a>
        <?php endif; ?>
    </div>
    <div class="mt-[40px] flex gap-[24px] items-stretch max-lg:items-start max-md:flex-wrap">
        <ul class="w-full m-0 p-0 list-none grid grid-cols-3 gap-[24px] max-lg:grid-cols-1">
            <?php foreach ($steps as $i => $step) : ?>
                <?php
                $product = $step['product'];
                $price = $product->get_price() === '' ? '' : wc_get_price_excluding_tax($product);
                ?>
                <li class="flex flex-col gap-[16px]">
                    <div class="relative h-[400px] rounded-[20px] bg-white overflow-hidden max-lg:h-[300px]">
                        <?php echo $product->get_image('woocommerce_single', ['class' => 'absolute left-2/4 top-[calc(50%+5px)] -translate-x-2/4 -translate-y-2/4 w-[230px] h-[290px] object-contain max-lg:w-[131px] max-lg:h-[170px]']); ?>
                    </div>
                    <div class="flex flex-col gap-[4px]">
                        <?php if ($step['brand']): ?>
                            <p class="m-0 text-[11px] font-semibold tracking-[0.04em] text-ink-2 leading-[1.3]">
                                <?php echo esc_html($step['brand']); ?>
                            </p>
                        <?php endif; ?>
                        <a class="text-[17px] text-ink font-medium leading-[1.4] transition-all hover:underline hover:underline-offset-[3px]"
                            href="<?php echo esc_url($product->get_permalink()); ?>">
                            <?php echo esc_html($step['name']); ?>
                        </a>
                        <?php if ($step['instruction']): ?>
                            <p class="m-0 text-[14px] leading-[1.5] text-ink-2">
                                <?php echo esc_html($step['instruction']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center justify-between gap-[12px] mt-auto">
                        <?php if ($price !== '') : ?>
                            <p class="m-0 text-[19px] font-semibold leading-[1.3]">
                                <?php echo wp_kses_post(wc_price($price)); ?> ex VAT
                            </p>
                        <?php endif; ?>
                        <?php if ($step['can_add']) : ?>
                            <a class="min-h-[48px] aria-busy:opacity-50 bg-ink text-white uppercase inline-flex justify-center items-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] leading-[1.2] whitespace-nowrap transition-all hover:opacity-[0.88]"
                                data-add-to-cart="<?php echo (int) $product->get_id(); ?>"
                                data-name="<?php echo esc_attr($step['name']); ?>"
                                href="<?php echo esc_url(add_query_arg('add-to-cart', $product->get_id(), $product->get_permalink())); ?>">
                                Proceed
                            </a>
                        <?php else : ?>
                            <a class="min-h-[48px]  bg-ink text-white uppercase inline-flex justify-center items-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] leading-[1.2] whitespace-nowrap transition-all hover:opacity-[0.88]"
                                href="<?php echo esc_url($product->get_permalink()); ?>">
                                View
                            </a>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <aside class="w-[390px] shrink-0 min-w-0 bg-blush rounded-[20px] p-[32px] flex flex-col gap-[20px] max-xl:w-[310px] max-md:w-full">
            <?php if ($data['sidebar']['label']): ?>
                <p class="m-0 text-ink text-[12px] font-semibold tracking-[0.18em] uppercase">
                    <?php echo $data['sidebar']['label']; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['sidebar']['title']): ?>
                <h3 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                    <?php echo $data['sidebar']['title']; ?>
                </h3>
            <?php endif; ?>
            <ol class="m-0 pl-[1em] grid gap-[20px]">
                <?php foreach ($list as $i => $row) : ?>
                    <li class="text-[14px] leading-[1.5]">
                        <?php echo esc_html($row['label']); ?>
                    </li>
                <?php endforeach; ?>
            </ol>
            <?php if (count($ids) > 1) : ?>
                <p class="mt-auto text-[18px] font-semibold leading-[1.3]">
                    <?php echo wp_kses_post(wc_price($total)); ?> ex VAT for all <?php echo count($ids); ?>
                    <?php if ($free_min && $basket >= $free_min) : ?>
                        &nbsp;·&nbsp; free UK delivery
                    <?php endif; ?>
                </p>
                <a class="min-h-[48px] bg-ink text-white w-full inline-flex items-center justify-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2] transition-all aria-busy:opacity-50 hover:opacity-[0.88]"
                    href="<?php echo esc_url(wc_get_cart_url()); ?>"
                    data-add-to-cart="<?php echo esc_attr(implode(',', $ids)); ?>">
                    Proceed with all <?php echo count($ids); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.66667 8H13.3333M9.33333 12L13.3333 8L9.33333 4" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
        </aside>
    </div>
</section>