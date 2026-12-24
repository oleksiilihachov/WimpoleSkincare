<?php

if (!defined('ABSPATH')) {
	exit;
}

$surfaces = [
	'stone' => 'bg-[var(--stone)]',
	'sage' => 'bg-[#b8b5a1]',
	'blush' => 'bg-blush',
	'sand' => 'bg-sand',
];
$focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-ink';
?>

<div class="tw">
	<div class="mx-auto flex max-w-[1440px] flex-col gap-14 px-[120px] font-body text-ink max-[1280px]:px-16 max-[1024px]:px-10 max-[760px]:gap-9 max-[760px]:px-5">
		<?php if ($favourites) : ?>
			<section class="flex flex-col gap-5" aria-labelledby="<?php echo esc_attr($widget_id . '-favourites'); ?>">
				<h2 id="<?php echo esc_attr($widget_id . '-favourites'); ?>" class="m-0 font-body text-[11px] font-semibold uppercase leading-[1.35] tracking-[.16em] text-ink">
					<?php esc_html_e('Expert favourites', 'hello-elementor-child'); ?>
				</h2>
				<ul class="m-0 grid list-none grid-cols-4 gap-6 p-0 max-[1024px]:grid-cols-2 max-[760px]:gap-3" role="list">
					<?php foreach ($favourites as $id => $row) :
						$brand = $brands[$id];
						$count = $brand['term']->count;
						$surface = $surfaces[$row['colour'] ?? ''] ?? $surfaces['stone'];
						?>
						<li class="min-w-0">
							<a class="flex h-full flex-col items-start gap-3.5 rounded-3xl px-6 pb-6 pt-7 text-ink no-underline transition duration-200 hover:text-ink hover:shadow-[0_10px_24px_rgba(55,58,54,.08)] motion-safe:hover:-translate-y-0.5 motion-reduce:transition-none max-[760px]:gap-3 max-[760px]:px-4 max-[760px]:py-5 <?php echo esc_attr($surface . ' ' . $focus); ?>"
								href="<?php echo esc_url($brand['url']); ?>">
								<span class="flex h-14 w-full min-w-0 items-center max-[760px]:h-11"><?php echo $this->brand_logo($brand['term'], true); ?></span>
								<?php if (!empty($row['description'])) : ?>
									<p class="m-0 text-sm leading-normal text-ink-2"><?php echo esc_html($row['description']); ?></p>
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
			</section>
		<?php endif; ?>

		<section class="flex flex-col gap-5" aria-labelledby="<?php echo esc_attr($widget_id . '-catalogue'); ?>">
			<div class="flex items-baseline justify-between gap-4">
				<h2 id="<?php echo esc_attr($widget_id . '-catalogue'); ?>" class="m-0 font-display text-[28px] font-normal leading-tight text-ink max-[760px]:text-2xl">
					<?php esc_html_e('All brands', 'hello-elementor-child'); ?>
				</h2>
				<p class="m-0 text-sm text-ink-2">
					<?php
					/* translators: %s: Number of products across the catalogue. */
					echo esc_html(sprintf(_n('A–Z · %s product', 'A–Z · %s products', $product_total, 'hello-elementor-child'), number_format_i18n($product_total)));
					?>
				</p>
			</div>
			<ul class="m-0 grid list-none grid-cols-4 gap-6 p-0 max-[1024px]:grid-cols-3 max-[760px]:grid-cols-2 max-[760px]:gap-3" role="list">
				<?php foreach ($brands as $id => $brand) :
					$count = $brand['term']->count;
					?>
					<li class="min-w-0">
						<a class="group flex h-full flex-col gap-3 rounded-[20px] border border-solid border-line bg-white px-5 pb-[18px] pt-5 text-ink no-underline transition duration-200 hover:border-line-2 hover:text-ink hover:shadow-[0_8px_20px_rgba(55,58,54,.06)] motion-reduce:transition-none max-[760px]:px-3 max-[760px]:py-3.5 <?php echo esc_attr($focus); ?>"
							href="<?php echo esc_url($brand['url']); ?>">
							<span class="flex h-[72px] min-w-0 items-center justify-center text-center max-[760px]:h-14"><?php echo $this->brand_logo($brand['term']); ?></span>
							<span class="mt-auto flex flex-wrap items-center justify-between gap-2 border-0 border-t border-solid border-line pt-3 text-xs leading-[1.45] text-ink-2">
								<span>
									<?php
									/* translators: %s: Number of products. */
									echo esc_html(sprintf(_n('%s product', '%s products', $count, 'hello-elementor-child'), number_format_i18n($count)));
									?>
								</span>
								<?php if (in_array($id, $account_ids, true)) : ?>
									<span class="rounded-full bg-blush px-2 py-0.5 text-ink"><?php esc_html_e('Account holders', 'hello-elementor-child'); ?></span>
								<?php elseif (in_array($id, $professional_ids, true)) : ?>
									<span class="rounded-full bg-[#b8b5a1] px-2 py-0.5 text-ink"><?php esc_html_e('Professional', 'hello-elementor-child'); ?></span>
								<?php else : ?>
									<img class="ml-auto h-3.5 w-3.5 shrink-0 motion-safe:transition-transform motion-safe:group-hover:translate-x-[3px]" src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/icons/arrow-right.svg'); ?>" alt="" width="14" height="14">
								<?php endif; ?>
							</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
</div>
