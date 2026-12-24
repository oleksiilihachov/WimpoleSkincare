<?php
/**
 * Global footer for the Hello Elementor child theme.
 *
 * @package HelloElementorChild
 */

if (!defined('ABSPATH')) {
	exit;
}

$footer_menus = [
	'footer-shop' => __('Shop', 'hello-elementor-child'),
	'footer-help' => __('Help', 'hello-elementor-child'),
	'footer-wimpole' => __('Wimpole', 'hello-elementor-child'),
	'footer-skin-tools' => __('Skin tools', 'hello-elementor-child'),
];
$footer_menus = array_filter($footer_menus, 'has_nav_menu', ARRAY_FILTER_USE_KEY);
$anonce = function_exists('get_field') ? get_field('anonce', 'option') : [];
$socials = $anonce['socials'] ?? [];
$footer_socials = [];
$svg_paint_attributes = array_fill_keys(['fill', 'fill-rule', 'clip-rule', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'transform'], true);
$svg_tags = [
	'svg' => array_fill_keys(['xmlns', 'width', 'height', 'viewbox', 'preserveaspectratio', 'overflow'], true) + $svg_paint_attributes,
	'g' => $svg_paint_attributes,
	'path' => ['d' => true] + $svg_paint_attributes,
];
foreach ((is_array($socials) ? $socials : []) as $social) {
	$icon = wp_kses((string) ($social['svg_icon'] ?? ''), $svg_tags);
	if (strpos($icon, '<svg') === false) {
		continue;
	}

	$url = esc_url_raw($social['url'] ?? '', ['http', 'https']);
	$host = (string) wp_parse_url($url, PHP_URL_HOST);
	$footer_socials[] = [
		'url' => $host ? $url : '',
		'label' => preg_replace('/^www\./i', '', $host),
		'icon' => $icon,
	];
}

$footer_assets = get_stylesheet_directory_uri() . '/assets/images/footer/';
$newsletter_shortcode = function_exists('get_field') ? trim((string) get_field('wimpole_footer_newsletter', 'option')) : '';
$newsletter_form = $newsletter_shortcode && shortcode_exists('gravityform') ? trim(do_shortcode($newsletter_shortcode)) : '';
if ($newsletter_form === $newsletter_shortcode) {
	$newsletter_form = '';
}
$footer_eyebrow_classes = 'm-0 text-[11px] font-semibold uppercase leading-[13px] tracking-[.16em] text-blush max-[760px]:text-[10px] max-[760px]:leading-3';
$footer_menu_link_classes = '[&_a]:font-body [&_a]:font-normal [&_a]:text-inherit [&_a]:[font-size:inherit] [&_a]:leading-[inherit] '
	. '[&_a]:no-underline [&_a]:[overflow-wrap:anywhere] [&_a]:hover:underline [&_a]:underline-offset-[3px]';
?>

<div class="mx-auto max-w-[1440px]">
	<footer id="colophon" class="mx-6 mb-6 mt-[120px] rounded-[32px] bg-ink px-8 pb-[33px] pt-8 font-body text-white
		max-[760px]:mx-2 max-[760px]:mb-2 max-[760px]:mt-14 max-[760px]:rounded-3xl max-[760px]:px-6 max-[760px]:pb-[31px] max-[760px]:pt-0
		[&_a:focus-visible]:outline [&_a:focus-visible]:outline-2 [&_a:focus-visible]:outline-offset-2 [&_a:focus-visible]:outline-blush">
		<?php if ($newsletter_form || $footer_menus) : ?>
			<div class="grid border-0 border-b border-solid border-ink-2 pb-10 max-[760px]:gap-[60px] max-[760px]:pb-12 max-[760px]:pt-8 <?php echo $newsletter_form && $footer_menus
				? 'grid-cols-[500px_minmax(0,1fr)] gap-[68px] max-[1360px]:grid-cols-[420px_minmax(0,1fr)] max-[1360px]:gap-8 max-[1180px]:grid-cols-1'
				: 'gap-8'; ?>">
				<?php if ($newsletter_form) : ?>
					<section class="min-h-[300px] px-8 py-8 max-[1360px]:pl-0 max-[1360px]:pr-4
						max-[1180px]:min-h-0 max-[1180px]:px-0 max-[1180px]:pb-2 max-[1180px]:pt-4 max-[760px]:px-2 max-[760px]:py-0" aria-labelledby="footer-newsletter-title">
						<p class="<?php echo esc_attr($footer_eyebrow_classes); ?>"><?php esc_html_e('Newsletter', 'hello-elementor-child'); ?></p>
						<h2 id="footer-newsletter-title" class="mb-0 mt-2 font-display text-[28px] font-normal leading-[36px] text-white
							max-[760px]:mt-[5px] max-[760px]:text-[min(22px,5.65vw)] max-[760px]:leading-7"><?php esc_html_e('Skin notes from Harley Street', 'hello-elementor-child'); ?></h2>
						<p class="m-0 mt-[45px] text-sm leading-[17px] text-[var(--muted)]
							max-[760px]:mt-[35px] max-[760px]:max-w-[300px] max-[760px]:text-[13px] max-[760px]:leading-4"><?php esc_html_e('Expert advice, new arrivals and 10% off your first order.', 'hello-elementor-child'); ?></p>
						<div class="wimpole-footer__form mt-[53px] max-[760px]:mt-[38px]">
							<?php echo $newsletter_form; // WordPress form shortcode output. ?>
						</div>
					</section>
				<?php endif; ?>
				<?php if ($footer_menus) : ?>
					<nav class="grid grid-cols-4 pt-2 max-[760px]:grid-cols-2 max-[760px]:gap-x-6 max-[760px]:gap-y-[46px] max-[760px]:pt-0" aria-label="<?php esc_attr_e('Footer navigation', 'hello-elementor-child'); ?>">
						<?php foreach ($footer_menus as $location => $label) : ?>
							<div>
								<p class="<?php echo esc_attr($footer_eyebrow_classes); ?>"><?php echo esc_html($label); ?></p>
								<?php wp_nav_menu([
									'theme_location' => $location,
									'menu_class' => 'm-0 mt-[23px] grid list-none gap-[15px] p-0 text-sm leading-[17px] max-[760px]:mt-3.5 max-[760px]:gap-3 max-[760px]:text-[13px] max-[760px]:leading-4 ' . $footer_menu_link_classes,
									'depth' => 1,
									'fallback_cb' => false,
								]); ?>
							</div>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="flex min-h-[116px] items-start border-0 border-b border-solid border-ink-2
			max-[1180px]:min-h-0 max-[1180px]:flex-wrap max-[1180px]:items-center max-[1180px]:gap-x-7 max-[1180px]:gap-y-5 max-[1180px]:py-[25px]
			max-[760px]:justify-between max-[760px]:gap-x-0 max-[760px]:gap-y-[11px] max-[760px]:border-0 max-[760px]:pb-0 max-[760px]:pt-[19px]">
			<a class="mr-[43px] mt-[25px] block w-[84px] shrink-0 max-[1360px]:mr-7 max-[1180px]:m-0 max-[760px]:w-[72px]" href="<?php echo esc_url(home_url('/')); ?>">
				<img class="block h-auto w-full" src="<?php echo esc_url($footer_assets . 'logo-vertical-white.svg'); ?>" alt="Wimpole Skincare" width="84" height="65">
			</a>
			<p class="m-0 mr-[17px] mt-[47px] w-[320px] text-[13px] leading-4 text-[var(--muted)] max-[1360px]:w-[240px] max-[1180px]:m-0 max-[760px]:hidden"><?php esc_html_e('Professional skincare, from the people who supply the professionals.', 'hello-elementor-child'); ?></p>
			<?php if ($footer_socials) : ?>
				<div class="mt-[31px] flex items-center gap-2.5 max-[1180px]:m-0 max-[760px]:gap-2">
					<p class="w-[94px] whitespace-nowrap max-[1360px]:w-[84px] max-[760px]:hidden <?php echo esc_attr($footer_eyebrow_classes); ?>"><?php esc_html_e('Follow us', 'hello-elementor-child'); ?></p>
					<?php foreach ($footer_socials as $social) : ?>
						<?php $tag = $social['url'] ? 'a' : 'span'; ?>
						<<?php echo $tag; ?> class="grid h-11 w-11 place-items-center rounded-full border border-solid border-ink-2 [&_svg]:block [&_svg]:h-[18px] [&_svg]:w-[18px]"
							<?php if ($social['url']) : ?>
								href="<?php echo esc_url($social['url']); ?>" aria-label="<?php echo esc_attr(sprintf(__('Follow us on %s', 'hello-elementor-child'), $social['label'])); ?>"
							<?php endif; ?>>
							<span aria-hidden="true"><?php echo $social['icon']; // Sanitized SVG from the announcement settings. ?></span>
						</<?php echo $tag; ?>>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<ul class="m-0 ml-auto mt-[35px] flex list-none gap-2 p-0 max-[1180px]:m-0 max-[760px]:w-full max-[760px]:max-w-[324px] max-[760px]:gap-1.5
				[&>li]:h-[34px] [&>li]:w-[52px] [&>li]:shrink-0
				max-[760px]:[&>li]:aspect-[52/34] max-[760px]:[&>li]:h-auto max-[760px]:[&>li]:min-w-0 max-[760px]:[&>li]:flex-1" aria-label="<?php esc_attr_e('Ways to pay', 'hello-elementor-child'); ?>">
				<li><img class="block h-full w-full" src="<?php echo esc_url($footer_assets . 'pay-visa.svg'); ?>" alt="Visa" width="52" height="34"></li>
				<li><img class="block h-full w-full" src="<?php echo esc_url($footer_assets . 'pay-mastercard.svg'); ?>" alt="Mastercard" width="52" height="34"></li>
				<li class="grid place-items-center rounded-md bg-[#2e77bc] text-[13px] font-bold tracking-[.04em] max-[760px]:text-xs"><abbr class="no-underline" title="American Express">AMEX</abbr></li>
				<li><img class="block h-full w-full" src="<?php echo esc_url($footer_assets . 'pay-applepay.svg'); ?>" alt="Apple Pay" width="52" height="34"></li>
				<li><img class="block h-full w-full" src="<?php echo esc_url($footer_assets . 'pay-googlepay.svg'); ?>" alt="Google Pay" width="52" height="34"></li>
				<li class="grid place-items-center rounded-md border border-solid border-[#e6e2dc] bg-white"><img class="block h-auto w-[77%]" src="<?php echo esc_url($footer_assets . 'pay-super.svg'); ?>" alt="Super" width="40" height="10"></li>
			</ul>
		</div>

		<div class="flex justify-between gap-6 pt-[23px] text-xs leading-[15px] text-[var(--muted)] max-[1180px]:flex-col max-[760px]:block max-[760px]:pt-4 max-[760px]:text-[11px] max-[760px]:leading-[13px]">
			<p class="m-0 max-[760px]:inline">
				<?php
				printf(
					/* translators: %s: Current year. */
					esc_html__('© %s Wimpole Skincare, a trading name of Wimpole Medical Clinic Ltd.', 'hello-elementor-child'),
					esc_html(wp_date('Y'))
				);
				?>
				<span class="max-[760px]:hidden"><?php esc_html_e('Registered in England', 'hello-elementor-child'); ?></span>
				<span class="hidden max-[760px]:inline"><?php esc_html_e('Reg.', 'hello-elementor-child'); ?></span>
				<?php esc_html_e('No. 12607998.', 'hello-elementor-child'); ?>
			</p>
			<?php if (has_nav_menu('footer-legal')) : ?>
				<nav class="max-[760px]:inline max-[760px]:[&>div]:inline" aria-label="<?php esc_attr_e('Legal', 'hello-elementor-child'); ?>">
					<?php wp_nav_menu([
						'theme_location' => 'footer-legal',
						'menu_class' => 'm-0 flex list-none flex-wrap gap-y-1 p-0 max-[760px]:inline max-[760px]:[&>li]:inline-block '
							. "[&>li:not(:last-child)]:after:mx-[9.5px] [&>li:not(:last-child)]:after:content-['·'] "
							. 'max-[760px]:[&>li:not(:last-child)]:after:mx-0 max-[760px]:[&>li:not(:last-child)]:after:px-[3px] '
							. $footer_menu_link_classes,
						'depth' => 1,
						'fallback_cb' => false,
						'item_spacing' => 'discard',
					]); ?>
				</nav>
			<?php endif; ?>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
