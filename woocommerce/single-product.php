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

    $builder = get_field('builder');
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

        <?php
        echo get_product_builder_html($builder, $brand, $product);
        ?>

    </main>
<?php
    do_action('woocommerce_after_single_product');
endwhile;

get_footer();
