<?php

if (! defined('ABSPATH')) {
    exit;
}

$product = $args['product'] ?? null;

if (! $product) {
    return;
}

// Main image, gallery, then images that belong to variations only.
$ids = array_merge([(int) $product->get_image_id()], $product->get_gallery_image_ids());

if ($product->is_type('variable')) {
    foreach ($product->get_children() as $variation_id) {
        $variation = wc_get_product($variation_id);
        $ids[]     = $variation ? (int) $variation->get_image_id('edit') : 0;
    }
}

$ids     = array_values(array_unique(array_filter(array_map('intval', $ids))));
$created = $product->get_date_created();
$is_new  = $created && $created->getTimestamp() > time() - 30 * DAY_IN_SECONDS;
$title   = html_entity_decode($product->get_name());
?>
<div class="w-[760px] shrink-0 sticky top-[24px] min-w-0 max-xl:w-[52%] max-md:static max-md:w-full" data-gallery>
    <div class="relative aspect-[760/900] max-md:aspect-[4/5] rounded-[24px] max-md:rounded-[16px] overflow-hidden bg-white">
        <div class="flex h-full overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden [&[data-zoomed]]:overflow-hidden" data-gallery-track tabindex="0" aria-label="Product images">
            <?php foreach ($ids as $i => $id) : ?>
                <div class="shrink-0 w-full h-full snap-center overflow-hidden" data-gallery-slide data-id="<?php echo (int) $id; ?>">
                    <?php
                    echo wp_get_attachment_image($id, 'woocommerce_single', false, [
                        'class'         => 'w-full h-full object-contain cursor-zoom-in select-none transition-transform duration-300',
                        'alt'           => get_post_meta($id, '_wp_attachment_image_alt', true) ?: $title,
                        'data-full'     => wp_get_attachment_image_url($id, 'full'),
                        'loading'       => $i ? 'lazy' : 'eager',
                        'fetchpriority' => $i ? 'auto' : 'high',
                        'sizes'         => '(max-width: 760px) 100vw, 760px',
                        'draggable'     => 'false',
                    ]);
                    ?>
                </div>
            <?php endforeach; ?>

            <?php if (! $ids) : ?>
                <div class="shrink-0 w-full h-full"><?php echo wc_placeholder_img('woocommerce_single', ['class' => 'w-full h-full object-contain']); ?></div>
            <?php endif; ?>
        </div>

        <?php if ($is_new) : ?>
            <span class="absolute left-[20px] top-[20px] max-md:left-[12px] max-md:top-[12px] inline-flex items-center h-[22px] px-[10px] rounded-full bg-ink text-white text-[10px] font-semibold tracking-[0.12em] uppercase leading-none">New</span>
        <?php endif; ?>

        <?php if ($ids) : ?>
            <button class="absolute right-[20px] top-[20px] max-md:right-[12px] max-md:top-[12px] grid place-items-center w-[44px] h-[44px] p-0 border-0 rounded-full bg-sand text-ink cursor-pointer hover:bg-line focus:bg-sand hover:text-ink focus:text-ink" type="button" data-gallery-zoom aria-pressed="false" aria-label="Zoom image">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-3.6-3.6" />
                </svg>
            </button>
        <?php endif; ?>
    </div>

    <?php if (count($ids) > 1) : ?>
        <ul class="flex gap-[12px] m-0 mt-[12px] p-0 list-none overflow-x-auto [scrollbar-width:none] max-md:gap-[8px]">
            <?php foreach ($ids as $i => $id) : ?>
                <li class="shrink-0 m-0">
                    <button class="block w-[72px] h-[88px] max-md:w-[56px] max-md:h-[68px] p-0 rounded-[14px] overflow-hidden bg-white hover:bg-white focus:bg-white border-[1.5px] border-solid border-transparent aria-[current=true]:border-ink cursor-pointer" type="button" data-gallery-thumb aria-current="<?php echo $i ? 'false' : 'true'; ?>" aria-label="<?php echo esc_attr('Image ' . ($i + 1) . ' of ' . count($ids)); ?>">
                        <?php echo wp_get_attachment_image($id, 'woocommerce_gallery_thumbnail', false, ['class' => 'w-full h-full object-contain', 'alt' => '']); ?>
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>