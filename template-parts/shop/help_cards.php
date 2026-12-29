<?php
$data = $args['data'];
?>
<section class="pt-[120px] px-[24px] grid grid-cols-2 gap-[24px] max-md:grid-cols-1 max-md:px-[8px]" aria-label="Help choosing">
    <div class="bg-[#b8b5a1] rounded-[20px] p-[40px] flex flex-col items-start gap-[14px]">
        <?php if ($data['left_column']['label']): ?>
            <p class="m-0 text-ink text-[15px] leading-[1.6] font-semibold tracking-[0.18em] uppercase">
                <?php echo $data['left_column']['label']; ?>
            </p>
        <?php endif; ?>
        <?php if ($data['left_column']['title']): ?>
            <h2 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                <?php echo $data['left_column']['title']; ?>
            </h2>
        <?php endif; ?>
        <?php if ($data['left_column']['copy']): ?>
            <p class="m-0 text-[15px] leading-[1.6]">
                <?php echo $data['left_column']['copy']; ?>
            </p>
        <?php endif; ?>
        <div class="mt-[6px] flex items-center gap-[20px]">
            <?php if (isset($data['left_column']['link']['url'])): ?>
                <a class="text-ink inline-flex items-center gap-[8px] py-[4px] border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap"
                    href="<?php echo $data['left_column']['link']['url']; ?>">
                    <?php echo $data['left_column']['link']['title']; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="bg-sand rounded-[20px] p-[40px] flex flex-col items-start gap-[14px]">
        <?php if ($data['right_column']['label']): ?>
            <p class="text-ink text-[15px] leading-[1.6] font-semibold tracking-[0.18em] uppercase">
                <?php echo $data['right_column']['label']; ?>
            </p>
        <?php endif; ?>
        <?php if ($data['right_column']['title']): ?>
            <h2 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                <?php echo $data['right_column']['title']; ?>
            </h2>
        <?php endif; ?>
        <?php if ($data['right_column']['copy']): ?>
            <p class="m-0 text-[15px] leading-[1.6]">
                <?php echo $data['right_column']['copy']; ?>
            </p>
        <?php endif; ?>
        <div class="mt-[6px] flex items-center gap-[20px] flex-wrap">
            <?php if (isset($data['right_column']['primary_button']['url'])): ?>
                <a class="min-h-[48px] bg-ink text-white inline-flex items-center justify-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2] whitespace-nowrap hover:opacity-[0.88]"
                    href="<?php echo $data['right_column']['primary_button']['url']; ?>">
                    <?php echo $data['right_column']['primary_button']['title']; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.66667 8H13.3333M9.33333 12L13.3333 8L9.33333 4" stroke-linecap="round" stroke-linejoin="round" stroke="#fff" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
            <?php if (isset($data['right_column']['secondary_button']['url'])): ?>
                <a class="text-ink inline-flex items-center gap-[8px] py-[4px] border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap"
                    href="<?php echo $data['right_column']['secondary_button']['url']; ?>">
                    <?php echo $data['right_column']['secondary_button']['title']; ?>
                    <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                        <g id="Icon">
                            <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                        </g>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>