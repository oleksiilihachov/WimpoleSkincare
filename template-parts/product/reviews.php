<?php
$data = $args['data'];
$reviews = get_field('reviews', 'option');
$items = ($reviews['items'] ?? []) ?: [];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="reviews-title">
    <div class="flex items-center justify-between gap-[24px]">
        <div>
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
        </div>
        <div class="flex shrink-0 max-md:hidden">
            <button class="grid place-items-center w-[44px] h-[44px] p-0 rounded-full border border-solid text-[16px] leading-none cursor-pointer transition-transform hover:scale-105 border-line-2 bg-transparent text-ink hover:bg-transparent hover:text-ink focus:bg-transparent focus:text-ink"
                type="button"
                data-scroll="#review-track"
                data-dir="-1"
                aria-label="Previous reviews">←</button>
            <button class="relative -ml-[8px] grid place-items-center w-[44px] h-[44px] p-0 rounded-full border border-solid text-[16px] leading-none cursor-pointer transition-transform hover:scale-105 border-ink bg-ink text-white hover:bg-ink hover:text-white focus:bg-ink focus:text-white"
                type="button"
                data-scroll="#review-track"
                data-dir="1"
                aria-label="Next reviews">→</button>
        </div>
    </div>

    <div class="mt-[42px] grid grid-cols-[320px_1fr] gap-[16px] max-md:grid-cols-1 max-md:mt-[20px] max-md:gap-[12px]">
        <div class="min-h-[340px] rounded-[20px] bg-ink text-white p-[32px] flex flex-col max-md:min-h-0">
            <?php if ($reviews['global']['title']): ?>
                <p class="m-0 font-display text-[34px] leading-[1.2]">
                    <?php echo $reviews['global']['title']; ?>
                </p>
            <?php endif; ?>
            <?php if ($reviews['global']['stars']): ?>
                <div class="mt-[15px]">
                    <?php $global_rating = min(5, max(0, (float) str_replace(',', '.', (string) $reviews['global']['stars']))); ?>
                    <span class="inline-block text-[32px] leading-none tracking-[2px] bg-clip-text text-transparent bg-[linear-gradient(90deg,#e2a93b_var(--fill),#d9d6cf_var(--fill))]"
                        style="--fill:<?php echo $global_rating * 20; ?>%" role="img" aria-label="Rated <?php echo $global_rating; ?> out of 5">★★★★★</span>
                </div>

                <p class="m-0 mt-[16px] flex items-baseline gap-[18px] text-[14px] text-[#b3b3b1]">
                    <span class="font-numeral font-semibold text-[56px] leading-none text-white"><?php echo $global_rating; ?></span> out of 5
                </p>
            <?php endif; ?>
            <?php if ($reviews['global']['based_on_label']): ?>
                <p class="m-0 mt-[14px] text-[14px] text-[#b3b3b1]">
                    <?php echo $reviews['global']['based_on_label']; ?>
                </p>
            <?php endif; ?>
            <?php if (isset($reviews['global']['link_to_all']['url'])): ?>
                <div class="mt-auto pt-[14px]">
                    <a class="text-white text-[11px] font-semibold tracking-[0.1em] uppercase"
                        href="<?php echo esc_url($reviews['global']['link_to_all']['url']); ?>">
                        <?php echo $reviews['global']['link_to_all']['title']; ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <ul class="min-w-0 m-0 mr-[-24px] p-0 list-none grid grid-flow-col auto-cols-[315px] gap-[16px] overflow-x-auto snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden max-md:mr-[-8px] max-md:auto-cols-[86%] max-md:gap-[12px]" id="review-track">
            <?php foreach ($items as $item): ?>
                <li class="snap-start m-0 min-h-[340px] bg-white border border-solid border-line rounded-[20px] p-[26px] flex flex-col max-md:min-h-0">
                    <div class="flex justify-between items-center text-[11px] font-medium text-ink-2">
                        <?php if ($item['start']): ?>
                            <?php $rating = min(5, max(0, (float) str_replace(',', '.', (string) $item['start']))); ?>
                            <span class="inline-block text-[18px] leading-none tracking-[2px] bg-clip-text text-transparent bg-[linear-gradient(90deg,#e2a93b_var(--fill),#d9d6cf_var(--fill))]"
                                style="--fill:<?php echo $rating * 20; ?>%" role="img" aria-label="Rated <?php echo $rating; ?> out of 5">★★★★★</span>
                        <?php endif; ?>
                        <?php if ($item['is_verified']): ?>
                            <span>Verified</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($item['review_title']): ?>
                        <p class="m-0 mt-[20px] text-[15px] font-semibold">
                            <?php echo $item['review_title']; ?>
                        </p>
                    <?php endif; ?>
                    <?php if ($item['quote']): ?>
                        <p class="m-0 mt-[10px] mb-[20px] font-display text-[19px] leading-[1.35]">
                            <?php echo $item['quote']; ?>
                        </p>
                    <?php endif; ?>
                    <div class="mt-auto pt-[19px] border-0 border-t border-solid border-line flex items-center gap-[12px]">
                        <?php if ($item['author_name']): ?>
                            <?php
                            $words    = preg_split('/\s+/u', trim((string) $item['author_name']), -1, PREG_SPLIT_NO_EMPTY);
                            $initials = '';
                            foreach (array_slice($words, 0, 2) as $word) {
                                $initials .= mb_strtoupper(mb_substr($word, 0, 1));
                            }
                            ?>
                            <span class="w-[40px] h-[40px] rounded-full bg-sand grid place-items-center text-[12px] font-semibold shrink-0" aria-hidden="true">
                                <?php echo esc_html($initials); ?>
                            </span>
                        <?php endif; ?>
                        <span>
                            <?php if ($item['author_name']): ?>
                                <strong class="block text-[13px] font-semibold"><?php echo $item['author_name']; ?></strong>
                            <?php endif; ?>
                            <?php if ($item['date']): ?>
                                <small class="block mt-[3px] text-[12px] text-ink-2"><?php echo $item['date']; ?></small>
                            <?php endif; ?>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="mt-[24px] flex items-center gap-[28px] text-[12px] font-medium text-ink-2 max-md:gap-[14px]" data-pager="review-track">
        <span class="flex gap-[10px]" aria-hidden="true">
            <?php foreach (array_values($items) as $i => $item): ?>
                <i class="w-[8px] h-[6px] rounded-[3px] bg-line-2 transition-all duration-300 [&.is-active]:w-[32px] [&.is-active]:bg-ink <?php echo $i === 0 ? 'is-active' : ''; ?>"></i>
            <?php endforeach; ?>
        </span>
        <span data-pager-count></span>
    </div>
</section>