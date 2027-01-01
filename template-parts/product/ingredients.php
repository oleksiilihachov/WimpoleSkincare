<?php
$data = $args['data'];
$brand = $args['brand'];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="ing-title">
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
    <div class="mt-[40px] grid grid-cols-[1fr_520px] gap-[64px] items-start max-xl:grid-cols-[1fr_420px] max-xl:gap-[48px] max-lg:grid-cols-1 max-lg:gap-[32px]">
        <div>
            <?php if ($data['key_ingredients_label']): ?>
                <h3 class="m-0 mb-[16px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
                    <?php echo $data['key_ingredients_label']; ?>
                </h3>
            <?php endif; ?>
            <dl class="my-[15px] p-0">
                <?php foreach ($data['key_ingredients'] as $item): ?>
                    <div class="grid grid-cols-[240px_1fr_auto] gap-[24px] py-[22px] border-0 border-t border-solid border-line-2 items-baseline max-xl:grid-cols-[180px_1fr_auto] max-md:grid-cols-1 max-md:gap-[12px]">
                        <?php if ($item['name']): ?>
                            <dt class="font-display text-[20px] leading-[1.3]">
                                <?php echo $item['name']; ?>
                            </dt>
                        <?php endif; ?>
                        <?php if ($item['description']): ?>
                            <dd class="m-0 text-[15px] leading-[1.6] text-ink-2">
                                <?php echo $item['description']; ?>
                            </dd>
                        <?php endif; ?>
                        <?php if ($item['percent']): ?>
                            <dd class="m-0 text-[13px] font-medium text-ink whitespace-nowrap">
                                <?php echo $item['percent']; ?>
                            </dd>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>
        <div class="ing__side">
            <?php if ($data['full_ingredients_label']): ?>
                <h3 class="m-0 mb-[16px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
                    <?php echo $data['full_ingredients_label']; ?>
                </h3>
            <?php endif; ?>
            <?php foreach ($data['full_ingredients_tabs'] as $item): ?>
                <details class="group py-[24px] border-0 border-b border-solid border-line first:pt-0">
                    <summary class="flex items-center justify-between gap-[24px] cursor-pointer list-none font-display text-[20px] leading-[1.3]">
                        <?php if ($item['title']): ?>
                            <span>
                                <?php echo $item['title']; ?>
                            </span>
                        <?php endif; ?>

                        <svg class="hidden group-open:block" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g id="Icon/minus">
                                <path id="Vector" d="M4.16667 10H15.8333" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            </g>
                        </svg>
                        <svg class="group-open:hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g id="Icon/plus">
                                <path id="Vector" d="M10 4.16667V15.8333M4.16667 10H15.8333" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            </g>
                        </svg>
                    </summary>
                    <?php if ($item['description']): ?>
                        <div class="mt-[10px] text-[15px] leading-[1.6] text-ink-2">
                            <?php echo $item['description']; ?>
                        </div>
                    <?php endif; ?>
                </details>
            <?php endforeach; ?>
            <?php if ($data['note']): ?>
                <p class="m-0 mt-[24px] bg-sand rounded-[14px] px-[20px] py-[16px] flex items-center gap-[12px] text-[13px] leading-[1.5]">
                    <svg class="shrink-0" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g id="Icon/shield">
                            <path id="Vector" d="M10 2.91667L15.8333 5V9.58333C15.8333 13.3333 13.3333 16.0833 10 17.0833C6.66667 16.0833 4.16667 13.3333 4.16667 9.58333V5L10 2.91667Z" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                            <path id="Vector_2" d="M7.5 10L9.16667 11.6667L12.5 8.33333" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                    <?php echo str_replace('[brand]', $brand, $data['note']); ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>