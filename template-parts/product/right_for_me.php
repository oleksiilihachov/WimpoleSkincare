<?php
$data = $args['data'];
$product = $args['product'];

$product_name = wimpole_card_name($product, wimpole_brand_name($product->get_id()));

$alternative_product = ! empty($data['alternative_product']['product'])
    ? wc_get_product($data['alternative_product']['product'])
    : null;
?>

<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="rfm-title">
    <?php if ($data['label']): ?>
        <p class="m-0 flex items-center gap-[10px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
            <span class="w-[8px] h-[8px] rounded-full bg-blush shrink-0"></span>
            <?php echo $data['label']; ?>
        </p>
    <?php endif; ?>
    <?php if ($data['title']): ?>
        <h2 class="font-display font-normal text-[48px] leading-[1.2] m-0 mt-[12px] text-ink max-md:text-[28px]">
            <?php echo $data['title']; ?>
        </h2>
    <?php endif; ?>
    <div class="mt-[40px] grid grid-cols-2 gap-[24px] max-lg:grid-cols-1 max-lg:mt-[24px]">
        <?php if ($alternative_product): ?>
            <?php
            $name = wimpole_card_name($alternative_product, wimpole_brand_name($alternative_product->get_id()));
            $url  = $alternative_product->get_permalink();
            ?>
            <article class="flex gap-[28px] p-[32px] border border-solid border-line-2 rounded-[24px] bg-[#f9f8f6] max-md:flex-wrap">
                <?php echo $alternative_product->get_image('medium', ['class' => 'w-[180px] h-[225px] rounded-[20px] shrink-0 object-cover max-md:w-full', 'alt' => $name]); ?>

                <div class="flex flex-col items-start gap-[12px]">
                    <?php if ($data['alternative_product']['badge']): ?>
                        <span class="bg-[#b8b5a1] text-ink inline-flex items-center min-h-[22px] px-[10px] rounded-full text-[10px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap">
                            <?php echo $data['alternative_product']['badge']; ?>
                        </span>
                    <?php endif; ?>
                    <h3 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                        <?php echo $name; ?>
                    </h3>
                    <?php if ($data['alternative_product']['copy']): ?>
                        <p class="text-[14px] leading-[1.5] text-ink-2">
                            <?php echo $data['alternative_product']['copy']; ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($data['alternative_product']['benefits']): ?>
                        <ul class="grid gap-[12px] m-0 p-0 list-none">
                            <?php foreach ($data['alternative_product']['benefits'] as $item): ?>
                                <li class="flex gap-[10px] text-[14px] leading-[1.5]">
                                    <span>→</span>
                                    <?php echo $item['copy']; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <a class="min-h-[38px] px-[18px] text-[12px] border border-solid border-ink text-ink inline-flex items-center justify-center gap-[8px] rounded-full font-semibold tracking-[0.12em] uppercase leading-[1.2] transition-all hover:opacity-[0.88]"
                        href="<?php echo $alternative_product->get_permalink(); ?>">
                        View <?php echo $name; ?>
                    </a>
                </div>
            </article>
        <?php endif; ?>
        <article class="bg-white border-[1.5px] border-solid border-ink flex gap-[28px] p-[32px] rounded-[24px] max-md:flex-wrap" aria-current="true">
            <?php echo $product->get_image('medium', ['class' => 'w-[180px] h-[225px] rounded-[20px] shrink-0 object-cover max-md:w-full', 'alt' => $product_name]); ?>
            <div class="flex flex-col items-start gap-[12px]">
                <?php if ($data['current_product']['badge']): ?>
                    <p class="m-0 flex items-center gap-[8px] text-[12px] text-ink-2">
                        <span class="inline-flex items-center min-h-[22px] px-[10px] rounded-full bg-ink text-white text-[10px] uppercase font-semibold tracking-[0.12em] leading-none whitespace-nowrap"><?php echo $data['current_product']['badge']; ?></span> You’re viewing
                    </p>
                <?php endif; ?>
                <h3 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                    <?php echo $product_name; ?>
                </h3>
                <?php if ($data['current_product']['copy']): ?>
                    <p class="text-[14px] leading-[1.5] text-ink-2">
                        <?php echo $data['current_product']['copy']; ?>
                    </p>
                <?php endif; ?>
                <?php if ($data['current_product']['benefits']): ?>
                    <ul class="grid gap-[12px] m-0 p-0 list-none">
                        <?php foreach ($data['current_product']['benefits'] as $item): ?>
                            <li class="flex gap-[10px] text-[14px] leading-[1.5]">
                                <span>→</span>
                                <?php echo $item['copy']; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </article>
    </div>
</section>