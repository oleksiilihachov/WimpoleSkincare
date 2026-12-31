<?php
$data = $args['data'];
?>
<section class="pt-[96px] scroll-mt-[80px] px-[24px] max-md:px-[8px]" aria-labelledby="ctr-title">
    <div class="flex items-end justify-between gap-[24px]">
        <div>
            <?php if ($data['label']): ?>
                <p class="m-0 flex items-center gap-[10px] text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 max-md:text-[10px] max-md:tracking-[0.16em]">
                    <?php echo $data['label']; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['title']): ?>
                <h2 class="font-display font-normal text-[48px] leading-[1.2] m-0 mt-[12px] text-ink max-md:text-[28px]">
                    <?php echo $data['title']; ?>
                </h2>
            <?php endif; ?>
        </div>
        <?php if (isset($data['routine_link']['url'])): ?>
            <a class="inline-flex text-ink items-center gap-[8px] py-[4px] border-0 border-b border-solid border-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none whitespace-nowrap transition-all hover:opacity-[0.88]"
                href="<?php echo $data['routine_link']['url']; ?>">
                <?php echo $data['routine_link']['title']; ?>
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <g id="Icon">
                        <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                    </g>
                </svg>
            </a>
        <?php endif; ?>
    </div>
    <div class="mt-[40px] flex gap-[24px] items-stretch">
        <ul class="m-0 p-0 list-none flex gap-[24px]">
            <li class="pcard">
                <div class="pcard__plinth">
                    <img class="pcard__img" src="assets/product-obagi-clenziderm.jpg" alt="Obagi Medical CLENZIderm MD Foaming Cleanser" width="230" height="290" loading="lazy">
                    <button class="pcard__heart" type="button" aria-label="Save CLENZIderm MD Foaming Cleanser" aria-pressed="false"><img src="assets/icons/heart.svg" alt="" width="18" height="18"></button>
                </div>
                <div class="pcard__info">
                    <p class="pcard__brand">Obagi Medical</p>
                    <a class="pcard__name" href="#">CLENZIderm MD Foaming Cleanser</a>
                    <p class="pcard__meta">Step 1 · Cleanse · 118ml</p>
                </div>
                <div class="pcard__buy">
                    <p class="pcard__price">£31.63 ex VAT</p>
                    <a class="btn btn--dark pcard__btn" href="#">Proceed</a>
                </div>
            </li>
            <li class="pcard">
                <div class="pcard__plinth">
                    <img class="pcard__img" src="assets/product-hydropeptide-aquaboost.png" alt="HydroPeptide AquaBoost Oil-Free Moisturiser" width="230" height="290" loading="lazy">
                    <button class="pcard__heart" type="button" aria-label="Save AquaBoost Oil-Free Moisturiser" aria-pressed="false"><img src="assets/icons/heart.svg" alt="" width="18" height="18"></button>
                </div>
                <div class="pcard__info">
                    <p class="pcard__brand">HydroPeptide</p>
                    <a class="pcard__name" href="#">AquaBoost Oil-Free Moisturiser</a>
                    <p class="pcard__meta">Step 3 · Moisturise · 30ml</p>
                </div>
                <div class="pcard__buy">
                    <p class="pcard__price">£48.29 ex VAT</p>
                    <a class="btn btn--dark pcard__btn" href="#">Proceed</a>
                </div>
            </li>
            <li class="pcard">
                <div class="pcard__plinth">
                    <img class="pcard__img" src="assets/product-heliocare-360.png" alt="Heliocare 360° A-R Emulsion SPF50+" width="230" height="290" loading="lazy">
                    <button class="pcard__heart" type="button" aria-label="Save 360° A-R Emulsion SPF50+" aria-pressed="false"><img src="assets/icons/heart.svg" alt="" width="18" height="18"></button>
                </div>
                <div class="pcard__info">
                    <p class="pcard__brand">Heliocare</p>
                    <a class="pcard__name" href="#">360° A-R Emulsion SPF50+</a>
                    <p class="pcard__meta">Step 4 · Protect · 50ml</p>
                </div>
                <div class="pcard__buy">
                    <p class="pcard__price">£24.96 ex VAT</p>
                    <a class="btn btn--dark pcard__btn" href="#">Proceed</a>
                </div>
            </li>
        </ul>
        <aside class="flex-1 min-w-0 bg-blush rounded-[20px] p-[32px] flex flex-col gap-[20px]">
            <?php if ($data['sidebar']['label']): ?>
                <p class="m-0 text-ink text-[12px] font-semibold tracking-[0.18em] uppercase">
                    <?php echo $data['sidebar']['label']; ?>
                </p>
            <?php endif; ?>
            <?php if ($data['sidebar']['title']): ?>
                <h3 class="m-0 font-display font-normal text-[28px] leading-[1.25]">
                    <?php echo $data['sidebar']['title']; ?>
                </h3>
            <?php endif; ?>
            <ol class="m-0 p-0 grid list-none gap-[20px]">
                <li class="text-[14px] leading-[1.5]">Obagi Medical CLENZIderm cleanser</li>
            </ol>
            <p class="mt-auto text-[18px] font-semibold leading-[1.3]">£239.78 ex VAT for all four &nbsp;·&nbsp; free UK delivery</p>
            <a class="min-h-[48px] bg-ink text-white w-full inline-flex items-center justify-center gap-[8px] px-[26px] py-[15px] rounded-full text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2]"
                href="#">
                Proceed with all 4
                <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <g id="Icon">
                        <path id="Vector" d="M2.66667 8H13.3333M9.33333 12L13.3333 8L9.33333 4" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                    </g>
                </svg>
            </a>
        </aside>
    </div>
</section>