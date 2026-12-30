<?php
defined('ABSPATH') || exit;

get_header();

$term = is_product_taxonomy() ? get_queried_object() : null; // на /shop/ буде null

$parent_term = ($term && $term->parent) ? get_term($term->parent, $term->taxonomy) : null;

// "Parent page" is taken from the top term
$parent_page = $term ? get_field('parent_page', $parent_term ?: $term) : null;
$parent_page = $parent_page ? get_post($parent_page) : null;

$head_fields = get_field('head', $term);
$image_term = $parent_term ?: $term;
$image      = $image_term ? get_field('image', $image_term) : null;
$is_logo    = false;

if (! $image && $image_term && $image_term->taxonomy === 'product_cat') {
    $thumb_id = (int) get_term_meta($image_term->term_id, 'thumbnail_id', true);
    $url      = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'large') : '';

    if ($url) {
        $image   = ['url' => $url, 'alt' => $image_term->name];
        $is_logo = true;
    }
}

$builder = get_field('builder', $parent_term ?: $term);
?>

<main id="content" class="max-w-[1440px] mx-auto">

    <nav class="py-[20px] px-[24px] text-[12px] max-md:px-[8px]" aria-label="Breadcrumb">
        <ol class="flex flex-wrap gap-[10px] text-ink-2 list-none p-0">
            <li>
                <a href="<?php echo home_url('/'); ?>" class="text-inherit transition-all hover:text-ink hover:underline hover:underline-offset-[3px]">
                    Home
                </a>
            </li>

            <?php if ($parent_page) : ?>
                <li aria-hidden="true" class="text-line-2">/</li>
                <li>
                    <a href="<?php echo esc_url(get_permalink($parent_page)); ?>" class="text-inherit transition-all hover:text-ink hover:underline hover:underline-offset-[3px]">
                        <?php echo esc_html(get_the_title($parent_page)); ?>
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($parent_term) : ?>
                <li aria-hidden="true" class="text-line-2">/</li>
                <li>
                    <a href="<?php echo esc_url(get_term_link($parent_term)); ?>" class="text-inherit transition-all hover:text-ink hover:underline hover:underline-offset-[3px]">
                        <?php echo esc_html($parent_term->name); ?>
                    </a>
                </li>
            <?php endif; ?>

            <li aria-hidden="true" class="text-line-2">/</li>
            <li aria-current="page" class="text-ink">
                <?php echo esc_html($term ? $term->name : woocommerce_page_title(false)); ?>
            </li>
        </ol>
    </nav>


    <section class="pt-[16px] px-[24px] pb-[56px] flex items-center gap-[64px] max-md:px-[8px] max-md:flex-col" aria-labelledby="cat-title">
        <div class="flex-1 min-w-0 flex flex-col items-start gap-[18px]" id="cat-title">
            <?php if ($head_fields['label']): ?>
                <p class="text-[12px] font-semibold tracking-[0.18em] uppercase text-ink-2 leading-[1.3] ">
                    <?php echo $head_fields['label']; ?>
                </p>
            <?php endif; ?>
            <h1 class="font-display font-normal text-[64px] leading-[1.2] m-0 max-lg:text-[42px] max-md:text-[36px]">
                <?php echo ! empty($head_fields['override_title']) ? $head_fields['override_title'] : ($term ? $term->name : woocommerce_page_title(false)); ?>
            </h1>
            <?php if ($head_fields['copy']): ?>
                <p class="text-[17px] leading-[1.6] text-ink-2">
                    <?php echo $head_fields['copy']; ?>
                </p>
            <?php endif; ?>
            <?php get_template_part('template-parts/shop/quick-filters'); ?>
            <?php if ($head_fields['links']): ?>
                <div class="flex items-center gap-[28px] flex-wrap">
                    <?php foreach ($head_fields['links'] as $link): ?>
                        <a class="inline-flex items-center gap-[8px] py-[4px] text-ink border border-solid border-transparent border-b-ink text-[12px] font-semibold tracking-[0.12em] uppercase leading-none"
                            href="<?php echo $link['item']['url']; ?>">
                            <?php echo $link['item']['title']; ?>
                            <svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <g id="Icon">
                                    <path id="Vector" d="M2.33333 7H11.6667M8.16667 10.5L11.6667 7L8.16667 3.5" stroke-width="0.875" stroke-linecap="round" stroke-linejoin="round" stroke="#373A36" />
                                </g>
                            </svg>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <?php if ($image && isset($image['url'])): ?>
            <div class="w-[560px] h-[360px] shrink-0 rounded-[24px] overflow-hidden max-xl:w-[44%] max-xl:h-auto max-xl:aspect-[560/360] max-md:w-full max-md:h-[360px]">
                <img class="w-full h-full object-cover"
                    src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>" width="560" height="360">
            </div>
        <?php endif; ?>
    </section>


    <?php get_template_part('template-parts/shop/listing'); ?>

    <?php echo get_category_builder_html($builder); ?>
</main>

<?php
get_footer();
