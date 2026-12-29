<?php

/** Drawer shell. The list and totals are loaded by cart-drawer.js, so page caching can't show someone else's bag. */
if (! defined('ABSPATH')) {
    exit;
}
?>
<div data-cart-drawer hidden class="fixed inset-0 z-[200]">
    <div data-cart-close class="absolute inset-0 bg-[rgba(35,37,35,0.45)] opacity-0 transition-opacity duration-300 [[data-open]_&]:opacity-100"></div>

    <aside data-cart-panel role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title" tabindex="-1"
        class="absolute top-0 right-0 bottom-0 w-[520px] max-w-full flex flex-col bg-[#f9f8f6] text-ink outline-none translate-x-full transition-transform duration-300 ease-out [[data-open]_&]:translate-x-0">

        <header class="flex items-center justify-between gap-[16px] pl-[32px] pr-[24px] py-[14px] border-0 border-b border-solid border-line">
            <h2 id="cart-drawer-title" class="m-0 font-display text-[22px] font-normal leading-[1.3]">
                Your bag <span data-cart-title-count class="text-[13px] text-ink-2 font-body"></span>
            </h2>
            <button type="button" data-cart-close aria-label="Close bag"
                class="grid place-items-center w-[44px] h-[44px] p-0 border-0 rounded-full bg-transparent text-ink cursor-pointer hover:bg-sand">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M5 5L15 15M15 5L5 15" stroke="#373A36" stroke-width="1.5" stroke-linecap="round" />
                </svg>
            </button>
        </header>

        <p data-cart-added hidden class="mt-[12px] mb-0 mx-[32px] max-md:mx-[16px] px-[14px] py-[12px] rounded-[12px] bg-[#b8b5a1] text-[14px] leading-[1.4] [&[hidden]]:hidden">
            <span class="w-[24px] h-[24px] rounded-full bg-white flex items-center justify-center">
                
            </span>
        </p>

        <div data-cart-content class="flex-1 min-h-0 flex flex-col">
            <p class="m-0 px-[32px] py-[24px] text-[14px] text-ink-2">Loading…</p>
        </div>

        <p data-cart-status class="sr-only" aria-live="polite"></p>
    </aside>
</div>