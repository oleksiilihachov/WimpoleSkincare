<?php
$data = $args['data'];
?>
<section class="pt-[140px] px-[24px] flex items-start gap-[96px] max-xl:gap-[56px] max-md:px-[8px] max-lg:flex-col max-lg:gap-[32px]" aria-labelledby="faq-title">
    <div class="w-[460px] shrink-0 flex flex-col items-start gap-[16px] max-xl:w-[360px] max-lg:w-full">
        <?php if ($data['label']): ?>
            <p class="m-0 text-ink-2 text-[12px] font-semibold tracking-[0.18em] uppercase">
                <?php echo $data['label']; ?>
            </p>
        <?php endif; ?>
        <?php if ($data['title']): ?>
            <h2 id="faq-title" class="font-display font-normal text-[48px] leading-[1.2] m-0 text-ink max-md:text-[32px]">
                <?php echo $data['title']; ?>
            </h2>
        <?php endif; ?>
    </div>
    <div class="flex-1 min-w-0 w-full">
        <?php foreach ($data['items'] as $item): ?>
            <details class="group py-[24px] border-0 border-t border-solid border-line">
                <summary class="text-[20px] flex items-center justify-between gap-[24px] cursor-pointer list-none font-display leading-[1.3]">
                    <span><?php echo $item['question']; ?></span>

                    <svg class="w-[18px] h-[18px] group-open:hidden" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g id="Icon/plus">
                            <path id="Vector" d="M10 4.16667V15.8333M4.16667 10H15.8333" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>

                    <svg class="w-[18px] h-[18px] hidden group-open:block" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <g id="Icon/minus">
                            <path id="Vector" d="M4.16667 10H15.8333" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                </summary>
                <div class="mt-[12px] text-[15px] leading-[1.6] text-ink-2">
                    <?php echo $item['answer']; ?>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
</section>