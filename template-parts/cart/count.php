<?php

/** Number on the bag icon in the header. */
if (! defined('ABSPATH')) {
    exit;
}

$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<span data-cart-count <?php echo $count ? '' : 'hidden'; ?> aria-hidden="true"
    class="absolute top-[-6px] right-[-6px] min-w-[20px] h-[20px] px-[4px] box-border rounded-full bg-blush text-ink text-[10px] font-semibold grid place-items-center [&[hidden]]:hidden"><?php echo (int) $count; ?></span>