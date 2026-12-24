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
$footer_social_labels = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'tiktok' => 'TikTok'];
$footer_social_urls = [];
$announcement = function_exists('get_field') ? get_field('anonce', 'option') : [];
$social_links = $announcement['socials'] ?? [];
foreach ((is_array($social_links) ? $social_links : []) as $social) {
	$url = esc_url_raw($social['url'] ?? '', ['http', 'https']);
	$host = (string) wp_parse_url($url, PHP_URL_HOST);
	if (!preg_match('/(?:^|\.)(facebook|fb|instagram|tiktok)\.com$/i', $host, $matches)) {
		continue;
	}

	$network = strtolower($matches[1]);
	$network = $network === 'fb' ? 'facebook' : $network;
	$footer_social_urls[$network] = $footer_social_urls[$network] ?? $url;
}
$footer_socials = array_intersect_key($footer_social_labels, $footer_social_urls);

$footer_assets = get_stylesheet_directory_uri() . '/assets/images/footer/';
$newsletter_shortcode = function_exists('get_field') ? trim((string) get_field('wimpole_footer_newsletter', 'option')) : '';
$newsletter_form = $newsletter_shortcode && shortcode_exists('gravityform') ? trim(do_shortcode($newsletter_shortcode)) : '';
if ($newsletter_form === $newsletter_shortcode) {
	$newsletter_form = '';
}
?>

<div class="wimpole-footer-wrap">
	<footer id="colophon" class="wimpole-footer">
		<?php if ($newsletter_form || $footer_menus) : ?>
			<div class="wimpole-footer__top<?php echo $newsletter_form && $footer_menus ? ' wimpole-footer__top--split' : ''; ?>">
				<?php if ($newsletter_form) : ?>
					<section class="wimpole-footer__newsletter" aria-labelledby="footer-newsletter-title">
						<p class="wimpole-footer__eyebrow"><?php esc_html_e('Newsletter', 'hello-elementor-child'); ?></p>
						<h2 id="footer-newsletter-title"><?php esc_html_e('Skin notes from Harley Street', 'hello-elementor-child'); ?></h2>
						<p class="wimpole-footer__newsletter-copy"><?php esc_html_e('Expert advice, new arrivals and 10% off your first order.', 'hello-elementor-child'); ?></p>
						<div class="wimpole-footer__form">
							<?php echo $newsletter_form; // WordPress form shortcode output. ?>
						</div>
					</section>
				<?php endif; ?>
				<?php if ($footer_menus) : ?>
					<nav class="wimpole-footer__menus" aria-label="<?php esc_attr_e('Footer navigation', 'hello-elementor-child'); ?>">
						<?php foreach ($footer_menus as $location => $label) : ?>
							<div>
								<p class="wimpole-footer__eyebrow"><?php echo esc_html($label); ?></p>
								<?php wp_nav_menu([
									'theme_location' => $location,
									'menu_class' => 'wimpole-footer__links',
									'depth' => 1,
									'fallback_cb' => false,
								]); ?>
							</div>
						<?php endforeach; ?>
					</nav>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="wimpole-footer__brand">
			<a class="wimpole-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
				<img src="<?php echo esc_url($footer_assets . 'logo-vertical-white.svg'); ?>" alt="Wimpole Skincare" width="84" height="65">
			</a>
			<p class="wimpole-footer__tagline"><?php esc_html_e('Professional skincare, from the people who supply the professionals.', 'hello-elementor-child'); ?></p>
			<?php if ($footer_socials) : ?>
				<div class="wimpole-footer__social">
					<p class="wimpole-footer__eyebrow"><?php esc_html_e('Follow us', 'hello-elementor-child'); ?></p>
					<?php foreach ($footer_socials as $network => $label) : ?>
						<a href="<?php echo esc_url($footer_social_urls[$network]); ?>" aria-label="<?php echo esc_attr($label); ?>">
							<img src="<?php echo esc_url($footer_assets . 'social-' . $network . '.svg'); ?>" alt="" width="18" height="18">
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<ul class="wimpole-footer__payments" aria-label="<?php esc_attr_e('Ways to pay', 'hello-elementor-child'); ?>">
				<li><img src="<?php echo esc_url($footer_assets . 'pay-visa.svg'); ?>" alt="Visa" width="52" height="34"></li>
				<li><img src="<?php echo esc_url($footer_assets . 'pay-mastercard.svg'); ?>" alt="Mastercard" width="52" height="34"></li>
				<li class="wimpole-footer__amex"><abbr title="American Express">AMEX</abbr></li>
				<li><img src="<?php echo esc_url($footer_assets . 'pay-applepay.svg'); ?>" alt="Apple Pay" width="52" height="34"></li>
				<li><img src="<?php echo esc_url($footer_assets . 'pay-googlepay.svg'); ?>" alt="Google Pay" width="52" height="34"></li>
				<li class="wimpole-footer__super"><img src="<?php echo esc_url($footer_assets . 'pay-super.svg'); ?>" alt="Super" width="40" height="10"></li>
			</ul>
		</div>

		<div class="wimpole-footer__legal">
			<p>
				<?php
				printf(
					/* translators: %s: Current year. */
					esc_html__('© %s Wimpole Skincare, a trading name of Wimpole Medical Clinic Ltd.', 'hello-elementor-child'),
					esc_html(wp_date('Y'))
				);
				?>
				<span class="wimpole-footer__registration"><?php esc_html_e('Registered in England', 'hello-elementor-child'); ?></span>
				<span class="wimpole-footer__registration-short"><?php esc_html_e('Reg.', 'hello-elementor-child'); ?></span>
				<?php esc_html_e('No. 12607998.', 'hello-elementor-child'); ?>
			</p>
			<?php if (has_nav_menu('footer-legal')) : ?>
				<nav aria-label="<?php esc_attr_e('Legal', 'hello-elementor-child'); ?>">
					<?php wp_nav_menu([
						'theme_location' => 'footer-legal',
						'menu_class' => 'wimpole-footer__legal-links',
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
