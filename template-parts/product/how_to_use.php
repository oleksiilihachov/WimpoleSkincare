<?php
$data = $args['data'];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="htu-title">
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
    <div class="mt-[40px] flex gap-[24px] items-stretch max-lg:flex-wrap max-md:mt-[24px]">
        <div class="fle-1 bg-white rounded-[24px] p-[40px] flex flex-col gap-[28px]">
            <?php if ($data['chips']): ?>
                <p class="m-0 flex gap-[8px]">
                    <?php foreach ($data['chips'] as $item): ?>
                        <span class="inline-flex items-center min-h-[36px] px-[16px] rounded-full bg-ink text-white text-[13px] font-medium">
                            <?php echo $item['copy']; ?>
                        </span>
                    <?php endforeach; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['steps']): ?>
                <ol class="m-0 p-0 list-none grid gap-[28px]">
                    <?php foreach ($data['steps'] as $item): ?>
                        <li class="flex gap-[24px]">
                            <?php if ($item['number']): ?>
                                <span class="shrink-0 min-w-[64px] font-numeral text-[44px] leading-none text-line-2 max-md:min-w-0 max-md:text-[32px]">
                                    <?php echo $item['number']; ?>
                                </span>
                            <?php endif; ?>
                            <div>
                                <?php if ($item['title']): ?>
                                    <h3 class="m-0 font-display font-normal text-[20px] leading-[1.3]">
                                        <?php echo $item['title']; ?>
                                    </h3>
                                <?php endif; ?>
                                <?php if ($item['description']): ?>
                                    <p class="m-0 mt-[6px] text-[15px] leading-[1.6] text-ink-2">
                                        <?php echo $item['description']; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
            <?php if ($data['note']): ?>
                <p class="m-0 text-[12px] leading-[1.45] text-ink-2">
                    <?php echo $data['note']; ?>
                </p>
            <?php endif; ?>
        </div>
        <aside class="w-[480px] shrink-0 bg-[#b8b5a1] rounded-[20px] p-[28px] flex flex-col justify-between gap-[24px] text-ink max-xl:w-[360px] max-lg:w-full">
            <div>
                <?php if ($data['side_card']['label']): ?>
                    <p class="m-0 mt-[10px] text-[14px] leading-[1.5] font-semibold tracking-[0.18em] uppercase">
                        <?php echo $data['side_card']['label']; ?>
                    </p>
                <?php endif; ?>
                <?php if ($data['side_card']['title']): ?>
                    <h3 class="m-0 mt-[10px] font-display font-normal text-[28px] leading-[1.25]">
                        <?php echo $data['side_card']['title']; ?>
                    </h3>
                <?php endif; ?>
                <?php if ($data['side_card']['copy']): ?>
                    <p class="m-0 mt-[10px] text-[14px] leading-[1.5]">
                        <?php echo $data['side_card']['copy']; ?>
                    </p>
                <?php endif; ?>
            </div>
            <?php if (isset($data['side_card']['link']['url'])): ?>
                <a class="self-start inline-flex items-center gap-[8px] py-[4px] text-ink border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap"
                    href="<?php echo $data['side_card']['link']['url']; ?>">
                    <?php echo $data['side_card']['link']['title']; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
        </aside>
    </div>
</section>