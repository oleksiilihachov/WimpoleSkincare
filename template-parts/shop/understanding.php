<?php
$data = $args['data'];
?>
<section class="pt-[140px] px-[24px] flex items-start gap-[96px] max-md:px-[8px] max-xl:gap-[56px] max-lg:flex-col max-md:gap-[32px]" id="understanding" aria-labelledby="pts-title">
    <div class="w-[460px] shrink-0 flex flex-col items-start gap-[16px] max-xl:w-[360px] max-lg:w-full">
        <?php if ($data['label']): ?>
            <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
                <?php echo $data['label']; ?>
            </p>
        <?php endif; ?>
        <?php if ($data['title']): ?>
            <h2 id="pts-title" class="m-0 font-display font-normal text-[48px] leading-[1.2] max-md:text-[32px]">
                <?php echo $data['title']; ?>
            </h2>
        <?php endif; ?>
        <?php if ($data['copy']): ?>
            <p class="m-0 text-[17px] leading-[1.6] text-ink-2">
                <?php echo $data['copy']; ?>
            </p>
        <?php endif; ?>
        <?php if (isset($data['link']['url'])): ?>
            <a class="mt-[8px] text-ink inline-flex items-center gap-[8px] py-[4px] border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap"
                href="<?php echo $data['link']['url']; ?>">
                <?php echo $data['link']['title']; ?>
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <g id="Icon">
                        <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                    </g>
                </svg>
            </a>
        <?php endif; ?>
    </div>
    <dl class="m-0 flex-1 min-w-0">
        <?php foreach ($data['points'] as $point): ?>
            <div class="border-0 border-t border-solid border-line py-[26px] flex items-start gap-[32px] max-md:flex-col max-md:py-[16px] max-md:gap-[12px]">
                <dt class="w-[220px] shrink-0 font-display text-[20px] leading-[1.3]">
                    <?php echo $point['title']; ?>
                </dt>
                <dd class="m-0 flex-1 text-[15px] leading-[1.6] text-ink-2">
                    <?php echo $point['copy']; ?>
                </dd>
            </div>
        <?php endforeach; ?>
    </dl>
</section>