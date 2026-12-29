<?php
$data = $args['data'];

$products = [];
foreach ((array) ($data['products'] ?? []) as $item) {
    $product = $item ? wc_get_product($item['product']) : null;

    if ($product && $product->get_status() === 'publish') {
        $products[] = $product;
    }
}

$buyable = array_filter($products, fn($product) => $product->is_type('simple') && $product->is_purchasable() && $product->is_in_stock());
$total   = array_sum(array_map(fn($product) => (float) wc_get_price_excluding_tax($product), $buyable));
$ids     = array_map(fn($product) => $product->get_id(), $buyable);
$count   = count($buyable);
$all     = $count === count($products);
$words   = [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six'];

?>

<section class="pt-[120px] px-[24px] max-md:px-[8px]" aria-labelledby="band-title">
    <div class="bg-blush rounded-[32px] p-[56px] flex items-center gap-[56px] max-xl:flex-col max-xl:items-stretch max-lg:p-[32px] max-lg:gap-[32px] max-md:p-[24px] max-md:gap-[24px]">
        <div class="w-[340px] shrink-0 flex flex-col items-start gap-[16px] max-xl:w-auto">
            <?php if ($data['label']): ?>
                <p class="m-0 text-ink text-[15px] leading-[1.6] font-semibold tracking-[0.18em] uppercase">
                    <?php echo $data['label']; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['title']): ?>
                <h2 id="band-title" class="font-display font-normal text-[48px] leading-[1.2] m-0 text-ink max-md:text-[32px]">
                    <?php echo $data['title']; ?>
                </h2>
            <?php endif; ?>
            <?php if ($data['copy']): ?>
                <p class="m-0 text-ink text-[15px] leading-[1.6]">
                    <?php echo $data['copy']; ?>
                </p>
            <?php endif; ?>
            <?php if ($count) : ?>
                <p class="text-[19px] font-semibold leading-[1.3]">
                    <?php echo wp_kses_post(wc_price($total)); ?> ex VAT for
                    <?php echo esc_html($all ? ($count > 1 ? 'all ' : '') . ($words[$count] ?? $count) : $count . ' available'); ?>
                </p>
                <?php if ($data['price_label']): ?>
                    <p class="mt-[-8px] mb-0 text-[14px] leading-[1.6] text-ink">
                        <?php echo $data['price_label']; ?>
                    </p>
                <?php endif; ?>
                <a data-add-to-cart="<?php echo esc_attr(implode(',', $ids)); ?>"
                    class="min-h-[56px] bg-ink text-white inline-flex items-center justify-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2] whitespace-nowrap transition-all hover:opacity-[0.88] aria-busy:opacity-50"
                    href="<?php echo esc_url(wc_get_cart_url()); ?>">
                    Proceed with <?php echo $all && $count > 1 ? 'all ' : ''; ?><?php echo (int) $count; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.66667 8H13.3333M9.33333 12L13.3333 8L9.33333 4" stroke-linecap="round" stroke-linejoin="round" stroke="#fff" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
        <div class="gap-[12px] flex-1 min-w-0 flex items-stretch max-lg:grid max-lg:grid-cols-2">
            <?php foreach ($products as $index => $product) :
                $brand = wimpole_brand_name($product->get_id());
                $name  = wimpole_card_name($product, $brand);
                $types = get_the_terms($product->get_id(), 'product_kind');
                $type  = $types && ! is_wp_error($types) ? $types[0] : null;
                $step  = $type ? ($steps[$type->slug] ?? html_entity_decode($type->name)) : '';
                $label = $data['products'][$index]['label'];
            ?>
                <?php if ($index) : ?>
                    <div class="flex flex-col items-center justify-center max-lg:hidden">
                        <span class="font-display text-[28px] leading-none shrink-0" aria-hidden="true">+</span>
                    </div>
                <?php endif; ?>

                <div class="flex-1 min-w-0 bg-white rounded-[20px] p-[14px] flex flex-col gap-[8px]">
                    <?php echo $product->get_image('woocommerce_thumbnail', ['class' => 'w-full h-[170px] rounded-[14px] bg-white object-contain']); ?>

                    <?php if ($label): ?>
                        <span class="text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 leading-[1.3]">
                            <?php echo esc_html($label); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ($brand !== '') : ?>
                        <span class="text-[11px] font-semibold tracking-[0.4em] text-ink-2 leading-[1.3]">
                            <?php echo esc_html($brand); ?>
                        </span>
                    <?php endif; ?>

                    <span class="text-[13px] font-medium leading-[1.3]">
                        <?php echo esc_html($name); ?>
                    </span>

                    <span class="text-[15px] font-semibold leading-[1.3] mt-auto pt-[10px]">
                        <?php echo $product->is_type('variable') ? 'From ' : ''; ?><?php echo wp_kses_post(wc_price(wc_get_price_excluding_tax($product))); ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>