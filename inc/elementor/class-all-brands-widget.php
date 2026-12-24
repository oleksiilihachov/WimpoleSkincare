<?php

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
	exit;
}

final class Wimpole_All_Brands_Widget extends Widget_Base
{
	use Wimpole_Brand_Categories;

	public function get_name(): string
	{
		return 'wimpole-all-brands';
	}

	public function get_title(): string
	{
		return __('All brands', 'hello-elementor-child');
	}

	public function get_icon(): string
	{
		return 'eicon-product-categories';
	}

	public function get_keywords(): array
	{
		return ['wimpole', 'brands', 'categories'];
	}

	protected function register_controls(): void
	{
		$options = $this->brand_options();

		$this->start_controls_section('content', ['label' => __('Content', 'hello-elementor-child')]);
		$this->add_control('heading', [
			'label' => __('Heading', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXT,
			'default' => __('All brands', 'hello-elementor-child'),
			'label_block' => true,
		]);
		$this->add_control('professional', [
			'label' => __('Show “Professional” label on', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT2,
			'multiple' => true,
			'options' => $options,
			'label_block' => true,
		]);
		$this->add_control('account', [
			'label' => __('Show “Account holders” label on', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT2,
			'multiple' => true,
			'options' => $options,
			'label_block' => true,
		]);
		$this->end_controls_section();
	}

	protected function render(): void
	{
		$settings = $this->get_settings_for_display();
		$brands = $this->brand_categories();
		if (!$brands) {
			return;
		}

		$professional = array_map('intval', $settings['professional'] ?: []);
		$account = array_map('intval', $settings['account'] ?: []);

		// Count products once, even when they belong to several brands.
		$products = new WP_Query([
			'post_type' => 'product',
			'post_status' => 'publish',
			'posts_per_page' => 1,
			'fields' => 'ids',
			'tax_query' => [[
				'taxonomy' => 'product_cat',
				'terms' => array_column($brands, 'term_id'),
			]],
		]);
		$total = $products->found_posts;
		?>
		<div class="flex flex-col gap-5 font-body text-ink">
			<div class="flex items-baseline justify-between gap-4">
				<h2 class="m-0 font-display text-[28px] font-normal leading-tight text-ink max-[760px]:text-2xl"><?php echo esc_html($settings['heading']); ?></h2>
				<p class="m-0 text-sm text-ink-2">
					<?php
					/* translators: %s: Number of products across all brands. */
					echo esc_html(sprintf(_n('A–Z · %s product', 'A–Z · %s products', $total, 'hello-elementor-child'), number_format_i18n($total)));
					?>
				</p>
			</div>
			<ul class="m-0 grid list-none grid-cols-4 gap-6 p-0 max-[1024px]:grid-cols-3 max-[760px]:grid-cols-2 max-[760px]:gap-3">
				<?php foreach ($brands as $term) : ?>
					<li class="min-w-0">
						<a class="group flex h-full flex-col gap-3 rounded-[20px] border border-solid border-line bg-white px-5 pb-[18px] pt-5 text-ink no-underline transition duration-200 hover:border-line-2 hover:text-ink hover:shadow-[0_8px_20px_rgba(55,58,54,.06)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-ink max-[760px]:px-3 max-[760px]:py-3.5"
							href="<?php echo esc_url(get_term_link($term)); ?>">
							<span class="flex h-[72px] min-w-0 items-center justify-center text-center max-[760px]:h-14"><?php echo $this->brand_logo($term, 'max-h-[72px] max-[760px]:max-h-14'); ?></span>
							<span class="mt-auto flex flex-wrap items-center justify-between gap-2 border-0 border-t border-solid border-line pt-3 text-xs leading-[1.45] text-ink-2">
								<span>
									<?php
									/* translators: %s: Number of products. */
									echo esc_html(sprintf(_n('%s product', '%s products', $term->count, 'hello-elementor-child'), number_format_i18n($term->count)));
									?>
								</span>
								<?php if (in_array($term->term_id, $account, true)) : ?>
									<span class="rounded-full bg-blush px-2 py-0.5 text-ink"><?php esc_html_e('Account holders', 'hello-elementor-child'); ?></span>
								<?php elseif (in_array($term->term_id, $professional, true)) : ?>
									<span class="rounded-full bg-[#b8b5a1] px-2 py-0.5 text-ink"><?php esc_html_e('Professional', 'hello-elementor-child'); ?></span>
								<?php else : ?>
									<img class="ml-auto h-3.5 w-3.5 shrink-0 transition-transform group-hover:translate-x-[3px]" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icons/arrow-right.svg'); ?>" alt="" width="14" height="14">
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
}
