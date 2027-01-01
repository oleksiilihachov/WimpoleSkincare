<?php
$data = $args['data'];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" <?php echo $data['label'] ? 'id="section-' . sanitize_title($data['label']) . '"' : '';  ?> aria-labelledby="res-title">
    <div class="bg-sand rounded-[32px] p-[64px] max-lg:p-[24px] max-lg:rounded-[20px]">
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
        <?php if ($data['number_cards']): ?>
            <ul class="mt-[48px] p-0 list-none grid grid-cols-3 gap-[24px] max-lg:mt-[24px] max-md:grid-cols-1 max-md:gap-[16px]">
                <?php foreach ($data['number_cards'] as $item): ?>
                    <li class="bg-white rounded-[20px] p-[32px] flex flex-col gap-[8px] max-md:p-[24px]">
                        <?php if ($item['number']): ?>
                            <strong class="font-numeral font-semibold text-[80px] leading-[0.9] max-lg:text-[48px]">
                                <?php echo $item['number']; ?>
                            </strong>
                        <?php endif; ?>
                        <?php if ($item['description']): ?>
                            <span class="text-[17px] leading-[1.6] text-ink-2 max-lg:text-[15px]">
                                <?php echo $item['description']; ?>
                            </span>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <div class="mt-[48px] grid grid-cols-2 gap-[24px] max-lg:grid-cols-1">
            <?php foreach ($data['image_groups'] as $group): ?>
                <figure class="m-0">
                    <div class="flex gap-[8px] max-md:flex-wrap">
                        <?php foreach ($group['group'] as $item): ?>
                            <div class="relative w-[300px] h-[360px] rounded-[20px] overflow-hidden max-lg:w-full">
                                <?php if (isset($item['image']['url'])): ?>
                                    <img class="w-full h-full object-cover"
                                        src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>" loading="lazy">
                                <?php endif; ?>
                                <?php if ($item['chip']): ?>
                                    <span class="absolute left-[16px] bottom-[16px] rounded-full bg-white text-ink inline-flex items-center min-h-[22px] px-[10px] text-[10px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap"><?php echo $item['chip']; ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if ($group['group_label']): ?>
                        <figcaption class="m-0 mt-[12px] text-[12px] text-ink-2">
                            <?php echo $group['group_label']; ?>
                        </figcaption>
                    <?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
        <?php if ($data['note']): ?>
            <p class="mt-[48px] max-w-[900px] text-[12px] leading-[1.45] text-ink-2 max-lg:mt-[24px]">
                <?php echo $data['note']; ?>
            </p>
        <?php endif; ?>
    </div>
</section>