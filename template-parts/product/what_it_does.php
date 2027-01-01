<?php
$data = $args['data'];
?>

<section class="pt-[96px] px-[24px] scroll-mt-[80px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="wid-title">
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
    <?php if ($data['good_for']): ?>
        <div class="mt-[40px] flex items-center flex-wrap gap-[8px]">
            <span class="mr-[8px] text-[13px] font-medium text-ink-2">Good for</span>
            <?php foreach ($data['good_for'] as $item): ?>
                <?php
                $term = get_term($item['concern'][0], 'concern');
                if (! $term || is_wp_error($term)) {
                    continue;
                }
                ?>
                <a class="inline-flex items-center gap-[8px] min-h-[36px] pl-[14px] pr-[16px] rounded-full bg-white text-[13px] font-medium text-ink transition-all hover:shadow-[0_0_0_1px_var(--line-2)]"
                    href="<?php echo esc_url(get_term_link($term)); ?>">
                    <?php if ($item['circle_color']): ?>
                        <i class="w-[10px] h-[10px] rounded-full [background:var(--sw)]" style="--sw:<?php echo esc_attr($item['circle_color']); ?>"></i>
                    <?php endif; ?>
                    <?php echo esc_html($term->name); ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?php if ($data['cards']): ?>
        <ol class="mt-[40px] list-none p-0 grid grid-cols-4 gap-[24px] max-lg:grid-cols-2 max-md:grid-cols-1">
            <?php foreach ($data['cards'] as $item): ?>
                <li class="h-[300px] gap-[24px] p-[28px] bg-white rounded-[24px] flex flex-col justify-between max-md:h-auto">
                    <?php if ($item['label']): ?>
                        <span class="font-numeral text-[44px] leading-none text-line-2">
                            <?php echo $item['label']; ?>
                        </span>
                    <?php endif; ?>
                    <div>
                        <?php if ($item['title']): ?>
                            <h3 class="m-0 font-display font-normal text-[22px] leading-[1.25]">
                                <?php echo $item['title']; ?>
                            </h3>
                        <?php endif; ?>
                        <?php if ($item['copy']): ?>
                            <p class="m-0 mt-[10px]  text-[14px] leading-[1.5] text-ink-2">
                                <?php echo $item['copy']; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>

        </ol>
    <?php endif; ?>
</section>