<?php

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
	exit;
}

final class Wimpole_Brand_Favourites_Widget extends Widget_Base
{
	use Wimpole_Brand_Categories;

	public function get_name(): string
	{
		return 'wimpole-brand-favourites';
	}

	public function get_title(): string
	{
		return __('Brand favourites', 'hello-elementor-child');
	}

	public function get_icon(): string
	{
		return 'eicon-info-box';
	}

	public function get_keywords(): array
	{
		return ['wimpole', 'brands', 'favourites', 'categories'];
	}

	protected function register_controls(): void
	{
		$this->start_controls_section('content', ['label' => __('Content', 'hello-elementor-child')]);
		$this->add_control('heading', [
			'label' => __('Heading', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXT,
			'default' => __('Expert favourites', 'hello-elementor-child'),
			'label_block' => true,
		]);

		$cards = new Repeater();
		$cards->add_control('category', [
			'label' => __('Category', 'hello-elementor-child'),
			'description' => __('The image, product count and link come from the category.', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT2,
			'options' => $this->brand_options(),
			'label_block' => true,
		]);
		$cards->add_control('description', [
			'label' => __('Description', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXTAREA,
		]);
		$cards->add_control('colour', [
			'label' => __('Card colour', 'hello-elementor-child'),
			'type' => Controls_Manager::COLOR,
			'selectors' => ['{{WRAPPER}} {{CURRENT_ITEM}}' => 'background-color: {{VALUE}};'],
		]);
		$this->add_control('cards', [
			'label' => __('Cards', 'hello-elementor-child'),
			'type' => Controls_Manager::REPEATER,
			'fields' => $cards->get_controls(),
			'title_field' => '{{{ description }}}',
		]);
		$this->end_controls_section();
	}

	protected function render(): void
	{
		$settings = $this->get_settings_for_display();
		$cards = [];
		foreach ($settings['cards'] ?: [] as $card) {
			$term = get_term((int) ($card['category'] ?? 0), 'product_cat');
			if ($term instanceof WP_Term) {
				$cards[] = $card + ['term' => $term];
			}
		}

		if (!$cards) {
			if (\Elementor\Plugin::instance()->editor->is_edit_mode()) {
				echo '<p>' . esc_html__('Add a card and choose its category.', 'hello-elementor-child') . '</p>';
			}

			return;
		}
		?>
		<div class="flex flex-col gap-5 font-body text-ink">
			<?php if ($settings['heading']) : ?>
				<h2 class="m-0 font-body text-[11px] font-semibold uppercase leading-[1.35] tracking-[.16em] text-ink"><?php echo esc_html($settings['heading']); ?></h2>
			<?php endif; ?>
			<ul class="m-0 grid list-none grid-cols-4 gap-6 p-0 max-[1024px]:grid-cols-2 max-[760px]:gap-3">
				<?php foreach ($cards as $card) :
					$count = $card['term']->count;
					?>
					<li class="min-w-0">
						<a class="elementor-repeater-item-<?php echo esc_attr($card['_id']); ?> flex h-full flex-col items-start gap-3.5 rounded-3xl bg-sand px-6 pb-6 pt-7 text-ink no-underline transition duration-200 hover:-translate-y-0.5 hover:text-ink hover:shadow-[0_10px_24px_rgba(55,58,54,.08)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-ink max-[760px]:gap-3 max-[760px]:px-4 max-[760px]:py-5"
							href="<?php echo esc_url(get_term_link($card['term'])); ?>">
							<span class="flex h-14 w-full min-w-0 items-center max-[760px]:h-11"><?php echo $this->brand_logo($card['term'], 'max-h-14 mix-blend-multiply max-[760px]:max-h-11'); ?></span>
							<?php if ($card['description']) : ?>
								<span class="text-sm leading-normal text-ink-2"><?php echo esc_html($card['description']); ?></span>
							<?php endif; ?>
							<span class="mt-auto text-sm leading-normal underline underline-offset-[3px] max-[760px]:text-[13px]">
								<?php
								/* translators: %s: Number of products. */
								echo esc_html(sprintf(_n('Shop %s product', 'Shop %s products', $count, 'hello-elementor-child'), number_format_i18n($count)));
								?>
								<span aria-hidden="true">→</span>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
}
