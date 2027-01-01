<?php
defined('ABSPATH') || exit;

get_header();

while (have_posts()) :
    the_post();

    $product = wc_get_product(get_the_ID());

    // Notices ("added to your basket", errors). Plugins listen to these hooks too.
    ob_start();
    do_action('woocommerce_before_single_product');
    $notices = trim(ob_get_clean());

    if (post_password_required()) {
        echo get_the_password_form();
        continue;
    }

    // Data for Google (price, stock). WooCommerce normally adds it from a hook this template does not use.
    WC()->structured_data->generate_product_data($product);

    $brand = wimpole_brand_name($product->get_id());

    // Home / Shop by concern / first concern / product
    $crumbs = [['Home', home_url('/')]];

    $top_term = function (string $taxonomy) use ($product): ?WP_Term {
        $terms = get_the_terms($product->get_id(), $taxonomy);

        if (! $terms || is_wp_error($terms)) {
            return null;
        }

        $ancestors = get_ancestors($terms[0]->term_id, $taxonomy, 'taxonomy');

        return $ancestors ? get_term(end($ancestors), $taxonomy) : $terms[0];
    };

    if ($concern = $top_term('concern')) {
        $page = get_field('parent_page', $concern);
        $page = $page ? get_post($page) : null;

        if ($page) {
            $crumbs[] = [html_entity_decode(get_the_title($page)), get_permalink($page)];
        }

        $crumbs[] = [html_entity_decode($concern->name), get_term_link($concern)];
    } else {
        $crumbs[] = ['Shop', wc_get_page_permalink('shop')];

        if ($type = $top_term('product_kind')) {
            $crumbs[] = [html_entity_decode($type->name), get_term_link($type)];
        }
    }

    $builder = get_field('builder') ?: [];
?>
    <main id="content" <?php wc_product_class('max-w-[1440px] mx-auto', $product); ?>>

        <nav class="py-[20px] px-[24px] text-[12px] max-md:px-[8px]" aria-label="Breadcrumb">
            <ol class="flex flex-wrap gap-[10px] m-0 p-0 list-none text-ink-2">
                <?php foreach ($crumbs as [$label, $link]) : ?>
                    <li><a class="text-inherit hover:text-ink hover:underline underline-offset-[3px]" href="<?php echo esc_url($link); ?>"><?php echo esc_html($label); ?></a></li>
                    <li aria-hidden="true" class="text-line-2">/</li>
                <?php endforeach; ?>
                <li aria-current="page" class="text-ink"><?php echo $product->get_name(); ?></li>
            </ol>
        </nav>

        <?php if ($notices) : ?>
            <div class="px-[24px] max-md:px-[8px]"><?php echo $notices; ?></div>
        <?php endif; ?>

        <section class="flex items-start gap-[48px] px-[24px] py-[8px] max-xl:gap-[32px] max-md:flex-col max-md:items-stretch max-md:gap-[20px] max-md:px-[8px]" aria-label="Product">
            <?php
            get_template_part('template-parts/product/gallery', null, ['product' => $product]);
            get_template_part('template-parts/product/buybox', null, ['product' => $product, 'brand' => $brand,]);
            ?>
        </section>

        <div class="bg-[#f9f8f6] sticky top-0 z-40 mt-[56px] py-[14px] px-[24px] border-0 border-b border-solid border-line flex items-center justify-between gap-[24px] max-md:px-[8px]"
            id="jump">
            <nav class="flex gap-[8px] overflow-x-auto [scrollbar-width:none]" aria-label="Jump to">
                <?php foreach ($builder as $section): ?>
                    <?php
                    $label = '';
                    if ($section['label']) {
                        $label = $section['label'];
                    }

                    if (!$label) {
                        continue;
                    }

                    if (!$section['include_in_tabs']) {
                        continue;
                    }
                    ?>
                    <a class="inline-flex text-ink items-center min-h-[38px] px-[18px] border border-solid border-line-2 rounded-full text-[13px] font-medium whitespace-nowrap transition-all hover:border-ink hover:text-ink focus:text-ink [&.is-active]:bg-ink [&.is-active]:border-ink [&.is-active]:text-white"
                        href="#section-<?php echo sanitize_title($label); ?>">
                        <?php echo $label; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <?php if ($product->is_in_stock() && $product->get_price() !== '') : ?>
                <div class="flex items-center gap-[14px] shrink-0 opacity-0 invisible transition-all [&.is-visible]:opacity-100 [&.is-visible]:visible max-lg:hidden" data-jump-buy inert>
                    <?php echo $product->get_image('woocommerce_gallery_thumbnail', ['class' => 'w-[36px] h-[44px] rounded-[8px] bg-white object-contain']); ?>
                    <span class="text-[15px] font-medium whitespace-nowrap">
                        <?php echo esc_html(wimpole_card_name($product, $brand)); ?> &nbsp;·&nbsp;
                        <span data-jump-price><?php echo wp_kses_post(wc_price(wc_get_price_excluding_tax($product))); ?></span> ex VAT
                    </span>
                    <button class="min-h-[38px] px-[18px] border-0 rounded-full bg-ink text-white text-[12px] font-semibold tracking-[0.12em] uppercase cursor-pointer hover:opacity-90 hover:bg-ink hover:text-white focus:bg-ink focus:text-white [&[hidden]]:hidden"
                        type="button"
                        data-jump-proceed>Proceed</button>
                </div>
            <?php endif; ?>
        </div>

        <?php
        echo get_product_builder_html($builder, $brand, $product);
        ?>

    </main>
<?php
    do_action('woocommerce_after_single_product');
endwhile;

get_footer();
