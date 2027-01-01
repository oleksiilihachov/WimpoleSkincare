<?php
$data = $args['data'];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="faq-title">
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
    <div class="mt-[12px]">
        <?php foreach ($data['items'] as $item): ?>
            <details class="group py-[24px] border-0 border-b border-solid border-line">
                <summary class="flex items-center justify-between gap-[24px] cursor-pointer list-none font-display text-[20px] leading-[1.3]">
                    <?php if ($item['question']): ?>
                        <span><?php echo $item['question']; ?></span>
                    <?php endif; ?>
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
                <?php if ($item['answer']): ?>
                    <div class="mt-[10px] text-[15px] leading-[1.6] text-ink-2">
                        <?php echo $item['answer']; ?>
                    </div>
                <?php endif; ?>
            </details>
        <?php endforeach; ?>
    </div>
</section>