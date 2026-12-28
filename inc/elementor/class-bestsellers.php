<?php

/**
 * Elementor widget: Wimpole Bestsellers
 */
if (! defined('ABSPATH')) {
    exit;
}

class Wimpole_Bestsellers_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'wimpole_bestsellers';
    }

    public function get_title()
    {
        return 'Wimpole Bestsellers';
    }

    public function get_icon()
    {
        return 'eicon-products';
    }

    public function get_categories()
    {
        return ['general'];
    }

    protected function register_controls()
    {
        $c = \Elementor\Controls_Manager::class;

        $this->start_controls_section('section_content', ['label' => 'Content']);

        $this->add_control('button', ['label' => 'Button text', 'type' => $c::TEXT, 'default' => 'Proceed']);

        $this->end_controls_section();

        $this->start_controls_section('section_products', ['label' => 'Products']);

        $this->add_control('days', ['label' => 'Sales period (days)', 'type' => $c::NUMBER, 'default' => 7, 'min' => 1, 'max' => 365]);
        $this->add_control('limit', ['label' => 'Number of products', 'type' => $c::NUMBER, 'default' => 3, 'min' => 1, 'max' => 10]);
        $this->add_control('pinned', [
            'label'       => 'Pinned product IDs',
            'type'        => $c::TEXT,
            'placeholder' => '125, 98',
            'description' => 'Optional. Shown first, the rest is filled by sales.',
            'label_block' => true,
        ]);

        $terms = get_terms(['taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false]);
        $this->add_control('brand_parent', [
            'label'       => 'Brands parent category',
            'type'        => $c::SELECT,
            'default'     => 0,
            'options'     => [0 => '— none —'] + (is_wp_error($terms) ? [] : wp_list_pluck($terms, 'name', 'term_id')),
            'label_block' => true,
        ]);

        $this->end_controls_section();
    }

    /** Product IDs sold most in the last $days days, cached for an hour */
    private function sold_recently(int $days): array
    {
        $key = 'wmp_bestsellers_' . $days;
        $ids = get_transient($key);

        if (false === $ids) {
            global $wpdb;
            $since = gmdate('Y-m-d H:i:s', current_time('timestamp') - $days * DAY_IN_SECONDS);

            // refunded orders are counted together with their negative refund rows, so they add up to zero
            $ids = $wpdb->get_col($wpdb->prepare(
                "SELECT l.product_id
                 FROM {$wpdb->prefix}wc_order_product_lookup l
                 INNER JOIN {$wpdb->prefix}wc_order_stats s ON s.order_id = l.order_id
                 WHERE l.date_created >= %s AND s.status IN ('wc-processing', 'wc-completed', 'wc-refunded')
                 GROUP BY l.product_id
                 HAVING SUM(l.product_qty) > 0
                 ORDER BY SUM(l.product_qty) DESC
                 LIMIT 30",
                $since
            ));

            set_transient($key, $ids, HOUR_IN_SECONDS);
        }

        return array_map('intval', $ids);
    }

    /** Best sellers of all time, used when the period has too few sales */
    private function sold_ever(): array
    {
        return get_posts([
            'post_type'      => 'product',
            'post_status'    => 'publish',
            'posts_per_page' => 30,
            'fields'         => 'ids',
            'meta_key'       => 'total_sales',
            'orderby'        => 'meta_value_num',
            'order'          => 'DESC',
        ]);
    }

    private function get_bestsellers(array $settings): array
    {
        $limit  = max(1, (int) $settings['limit']);
        $pinned = wp_parse_id_list($settings['pinned']);
        $ids    = array_unique(array_merge($pinned, $this->sold_recently(max(1, (int) $settings['days'])), $this->sold_ever()));

        $products = [];
        foreach ($ids as $id) {
            $product = wc_get_product($id);

            if (! $product || 'publish' !== $product->get_status() || ! $product->is_visible() || ! $product->is_in_stock()) {
                continue;
            }

            $products[] = $product;
            if (count($products) === $limit) {
                break;
            }
        }

        return $products;
    }

    private function brand_name(int $product_id, int $parent_id): string
    {
        // WooCommerce Brands, if the shop moves to it
        if (taxonomy_exists('product_brand')) {
            $brands = get_the_terms($product_id, 'product_brand');
            if ($brands && ! is_wp_error($brands)) {
                return $brands[0]->name;
            }
        }

        if ($parent_id) {
            $terms = get_the_terms($product_id, 'product_cat');
            foreach (($terms && ! is_wp_error($terms)) ? $terms : [] as $term) {
                if ((int) $term->parent === $parent_id) {
                    return $term->name;
                }
            }
        }

        return '';
    }

    protected function render()
    {
        if (! function_exists('wc_get_product')) {
            return;
        }

        $settings = $this->get_settings_for_display();
        $products = $this->get_bestsellers($settings);

        if (! $products) {
            return;
        }
?>
        <ul class="grid gap-[12px] list-none m-0 p-0 max-md:gap-[8px]">
            <?php foreach ($products as $product) : ?>
                <?php $brand = $this->brand_name($product->get_id(), (int) $settings['brand_parent']); ?>
                <li class="flex items-center gap-[16px] m-0 min-h-[92px] bg-white rounded-[16px] py-[10px] pl-[12px] pr-[27px] max-md:min-h-[76px] max-md:gap-[10px] max-md:py-[6px] max-md:px-[10px]">
                    <?php
                    echo $product->get_image('woocommerce_thumbnail', [
                        'class' => 'loved__img shrink-0 w-[64px] h-[72px] object-contain rounded-[10px] max-md:w-[48px] max-md:h-[60px]',
                        'alt'   => $product->get_name(),
                    ]);
                    ?>
                    <div class="flex-1 min-w-0">
                        <?php if ($brand) : ?>
                            <p class="tiny-brand m-0 text-[10px] font-semibold tracking-[0.14em] uppercase text-ink-2"><?php echo esc_html($brand); ?></p>
                        <?php endif; ?>
                        <a class="block mt-[4px] text-[15px] font-medium leading-[1.25] text-ink no-underline max-md:text-[13px]"
                            href="<?php echo esc_url($product->get_permalink()); ?>"><?php echo esc_html($product->get_name()); ?></a>
                        <p class="m-0 mt-[4px] text-[13px] text-ink-2 max-md:text-[12px] [&_del]:opacity-60 [&_ins]:no-underline">
                            <?php echo wp_kses_post($product->get_price_html()); ?>
                        </p>
                    </div>
                    <a class="shrink-0 inline-flex items-center justify-center px-[18px] py-[11px] rounded-full bg-ink text-white hover:opacity-[0.88] text-[11px] font-semibold tracking-[0.12em] uppercase leading-[1.2] no-underline transition-opacity aria-busy:opacity-50"
                        href="<?php echo esc_url($product->get_permalink()); ?>"
                        <?php if ($product->supports('ajax_add_to_cart') && $product->is_purchasable()) : ?>
                            data-add-to-cart="<?php echo (int) $product->get_id(); ?>" data-name="<?php echo esc_attr($product->get_name()); ?>" rel="nofollow"
                        <?php endif; ?>><?php echo esc_html($settings['button']); ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
<?php
    }
}