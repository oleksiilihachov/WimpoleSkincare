<?php

/**
 * The template for displaying the header
 *
 * This is the template that displays all of the <head> section, opens the <body> tag and adds the site's header.
 *
 * @package HelloElementor
 */
if (! defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

$viewport_content = apply_filters('hello_elementor_viewport_content', 'width=device-width, initial-scale=1');
$enable_skip_link = apply_filters('hello_elementor_enable_skip_link', true);
$skip_link_url = apply_filters('hello_elementor_skip_link_url', '#content');

$anonce = get_field('anonce', 'option');
$mega_menu = get_field('mega_menu', 'option');
$drawer_tools = get_field('drawer_tools', 'option');
$drawer_promo = get_field('drawer_promo', 'option');
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="<?php echo esc_attr($viewport_content); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class('tw'); ?>>

	<?php if ($anonce['items']): ?>
		<div class="max-w-[1440px] mx-auto">
			<div class="mt-[12px] mx-[24px] h-[44px] rounded-[22px] bg-ink text-white flex items-center text-[14px] overflow-hidden max-md:h-[40px] max-md:mt-[8px] max-md:mx-[8px] max-md:text-[13px] max-md:rounded-[20px]"
				role="region" aria-label="Announcements">
				<div class="announce__ticker flex-1 min-w-0 h-full ml-[24px] overflow-hidden">
					<div class="announce__track flex w-max h-full ">
						<p class="m-0 announce__group flex items-center gap-[20px] pr-[20px] whitespace-nowrap max-md:gap-[12px] max-md:pr-[12px]">
							<?php foreach ($anonce['items'] as $item): ?>
								<span class="announce__item inline-flex items-center whitespace-pre"><?php echo $item['text']; ?></span>
								<span class="announce__sep opacity-[0.4] text-[14px] font-semibold" aria-hidden="true">✦</span>
							<?php endforeach; ?>
						</p>
						<p class="m-0 announce__group flex items-center gap-[20px] pr-[20px] whitespace-nowrap max-md:gap-[12px] max-md:pr-[12px]" aria-hidden="true">
							<?php foreach ($anonce['items'] as $item): ?>
								<span class="announce__item inline-flex items-center whitespace-pre"><?php echo $item['text']; ?></span>
								<span class="announce__sep opacity-[0.4] text-[14px] font-semibold" aria-hidden="true">✦</span>
							<?php endforeach; ?>
						</p>
					</div>
				</div>
				<?php if ($anonce['socials']): ?>
					<div class="announce__social relative flex items-center h-full gap-[16px] pl-[26px] pr-[16px] before:absolute before:left-[12px] before:top-[12px] before:w-[1px] before:h-[20px] before:bg-ink-2 max-md:gap-[12px] max-md:pl-[12px] max-md:pr-[16px] max-md:before:hidden">
						<?php foreach ($anonce['socials'] as $item): ?>
							<a href="<?php echo $item['url']; ?>"
								target="_blank"
								class="block opacity-[0.95] max-md:[&_svg]:w-[16px] max-md:[&_svg]:h-[16px]">
								<?php echo $item['svg_icon']; ?>
							</a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

		</div>
	<?php endif; ?>

	<header class="header max-w-[1440px] mx-auto max-lg:pb-[56px] max-lg:relative">
		<div class="header__top relative h-[112px] flex items-center justify-between px-[64px] max-lg:h-[84px] max-lg:px-[16px]">
			<button class="header__menu border-none p-0 !bg-transparent hidden max-lg:grid max-lg:place-items-center max-lg:w-[44px] max-lg:h-[44px] max-lg:ml-[-10px]"
				type="button"
				aria-label="Open menu"
				aria-controls="mobile-nav"
				aria-expanded="false">
				<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="24" height="24" viewBox="0 0 24 24" fill="none">
					<g id="Icon/menu">
						<path id="Vector" d="M4 7H20M4 12H20M4 17H20" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
					</g>
				</svg>
			</button>

			<form class="search-pill flex items-center gap-[8px] m-0 w-[300px] h-[44px] px-[16px] rounded-full border border-solid border-line-2 focus-within:border-ink max-lg:absolute max-lg:inset-x-[16px] max-lg:top-[88px] max-lg:w-auto max-lg:h-[40px]"
				role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
				data-endpoint="<?php echo esc_url(rest_url('wimpole/v1/search')); ?>">
				<svg class="flex-none" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="#232523" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
					<circle cx="8.25" cy="8.25" r="4.875" />
					<path d="M12 12L15.375 15.375" />
				</svg>
				<label class="sr-only" for="site-search">Search</label>
				<input id="site-search" type="search" name="s" placeholder="Search products, brands or concerns"
					class="flex-1 min-w-0 h-full !p-0 !border-none bg-transparent outline-none text-[13px] max-lg:text-[16px] [&::-webkit-search-cancel-button]:appearance-none"
					autocomplete="off" role="combobox" aria-autocomplete="list" aria-controls="suggestions" aria-expanded="false">
				<input type="hidden" name="post_type" value="product">
				<button type="button" class="search-pill__clear p-0 border-none !bg-transparent text-ink hover:!text-ink focus:!text-ink" aria-label="Clear search" hidden>✕</button>
			</form>
			<div class="suggest absolute z-50 left-[64px] top-[86px] w-[420px] max-h-[70vh] overflow-y-auto overscroll-contain p-[16px] rounded-[18px] bg-white border border-solid border-line shadow-[0_24px_40px_rgba(35,37,35,0.12)] max-lg:left-[16px] max-lg:right-[16px] max-lg:top-[134px] max-lg:w-auto"
				id="suggestions" role="region" aria-label="Search suggestions" hidden></div>

			<a class="header__logo absolute left-2/4 top-2/4 -translate-x-2/4 -translate-y-2/4"
				href="<?php echo home_url('/'); ?>"
				aria-label="Wimpole Skincare home">
				<img class="w-[92px] h-auto max-lg:w-[80px]"
					src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo-vertical-colour.svg"
					alt="Wimpole Skincare" width="92" height="71">
			</a>

			<div class="header__actions flex items-center gap-[4px]">
				<a class="ask-pill inline-flex items-center gap-[8px] w-[140px] h-[44px] pl-[15px] border border-solid text-inherit border-line-2 rounded-full text-[13px] font-medium whitespace-nowrap max-lg:hidden"
					href="#">
					<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="18" height="18" viewBox="0 0 18 18" fill="none">
						<g id="Icon/chat">
							<path id="Vector" d="M3.375 14.625L4.275 11.925C3.62655 10.8596 3.35061 9.60882 3.49055 8.36945C3.63049 7.13007 4.17838 5.97235 5.04807 5.07833C5.91777 4.18431 7.05993 3.6047 8.29498 3.43062C9.53002 3.25655 10.7879 3.49789 11.8708 4.1167C12.9537 4.73551 13.8003 5.69669 14.2773 6.84911C14.7544 8.00152 14.8349 9.27981 14.5062 10.483C14.1775 11.6861 13.4582 12.7459 12.4615 13.4957C11.4648 14.2455 10.2471 14.6427 9 14.625C7.9683 14.6198 6.95737 14.3346 6.075 13.8L3.375 14.625Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
						</g>
					</svg>
					Ask Emilia
				</a>
				<a class="hidden w-[44px] h-[44px] rounded-full place-items-center transition-all max-lg:grid"
					href="#"
					aria-label="Ask Emilia">
					<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="24" height="24" viewBox="0 0 24 24" fill="none">
						<g id="Icon/chat">
							<path id="Vector" d="M4.5 19.5L5.7 15.9C4.83541 14.4794 4.46748 12.8118 4.65407 11.1593C4.84065 9.50676 5.57118 7.96314 6.73077 6.77111C7.89036 5.57908 9.41324 4.80626 11.06 4.57416C12.7067 4.34207 14.3839 4.66386 15.8278 5.48894C17.2716 6.31402 18.4004 7.59559 19.0364 9.13214C19.6725 10.6687 19.7798 12.3731 19.3416 13.9773C18.9033 15.5815 17.9443 16.9946 16.6153 17.9943C15.2864 18.994 13.6628 19.5237 12 19.5C10.6244 19.493 9.27649 19.1129 8.1 18.4L4.5 19.5Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
						</g>
					</svg>
				</a>
				<a class="w-[44px] h-[44px] rounded-full grid place-items-center transition-all hover:bg-sand max-lg:hidden"
					href="<?php echo home_url('/my-account/'); ?>"
					aria-label="Your account">
					<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="22" height="22" viewBox="0 0 22 22" fill="none">
						<g id="Icon/account">
							<path id="Vector" d="M14.2083 7.79167C14.2083 9.56358 12.7719 11 11 11C9.22809 11 7.79167 9.56358 7.79167 7.79167C7.79167 6.01975 9.22809 4.58333 11 4.58333C12.7719 4.58333 14.2083 6.01975 14.2083 7.79167Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
							<path id="Vector_2" d="M4.58333 18.3333C5.5 15.125 8.06667 13.2917 11 13.2917C13.9333 13.2917 16.5 15.125 17.4167 18.3333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
						</g>
					</svg>
				</a>
				<a class="w-[44px] h-[44px] rounded-full grid place-items-center transition-all hover:bg-sand max-lg:hidden"
					href="<?php echo home_url('/my-account/'); ?>" aria-label="Your wishlist">
					<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="22" height="22" viewBox="0 0 22 22" fill="none">
						<g id="Icon/heart">
							<path id="Vector" d="M11 17.875C11 17.875 4.58333 13.9333 4.58333 9.25833C4.63107 8.53108 4.89994 7.83578 5.35392 7.26562C5.8079 6.69545 6.4253 6.27767 7.12339 6.06824C7.82148 5.85882 8.5669 5.86776 9.25976 6.09386C9.95262 6.31997 10.5598 6.75245 11 7.33333C11.4402 6.75245 12.0474 6.31997 12.7402 6.09386C13.4331 5.86776 14.1785 5.85882 14.8766 6.06824C15.5747 6.27767 16.1921 6.69545 16.6461 7.26562C17.1001 7.83578 17.3689 8.53108 17.4167 9.25833C17.4167 13.9333 11 17.875 11 17.875Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="#232523" />
						</g>
					</svg>
				</a>
				<a class="relative w-[44px] h-[44px] rounded-full bg-ink grid place-items-center"
					href="<?php echo home_url('/cart/'); ?>"
					aria-label="Your bag, 2 items">
					<svg xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" overflow="visible" style="display: block;" width="22" height="22" viewBox="0 0 22 22" fill="none">
						<g id="Icon/bag">
							<path id="Vector" d="M4.58333 7.33333H17.4167L16.5 18.3333H5.5L4.58333 7.33333Z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="white" />
							<path id="Vector_2" d="M8.25 7.33333V5.95833C8.25 5.22899 8.53973 4.52951 9.05546 4.01379C9.57118 3.49806 10.2707 3.20833 11 3.20833C11.7293 3.20833 12.4288 3.49806 12.9445 4.01379C13.4603 4.52951 13.75 5.22899 13.75 5.95833V7.33333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="white" />
						</g>
					</svg>
					<span class="absolute top-[-6px] right-[-6px] w-[20px] h-[20px] rounded-full bg-blush text-ink text-[10px] font-semibold grid place-items-center"
						aria-hidden="true">2</span>
				</a>
			</div>
		</div>

		<nav class="header__nav relative z-40 h-[52px] border border-solid border-line border-l-0 border-r-0 max-lg:hidden" aria-label="Main">
			<ul class="h-full flex items-center justify-center gap-[44px]">
				<?php foreach ($mega_menu['menus'] as $m_menu): ?>
					<?php if ($m_menu['enable_dropdown']): ?>
						<?php $dropdown = $m_menu['dropdown']; ?>
						<li class="flex items-center">
							<button class="nav__trigger relative h-[52px] inline-flex items-center gap-[4px] text-[13px] font-medium tracking-[0.08em] uppercase text-inherit p-0 border-none !bg-transparent"
								type="button"
								aria-expanded="false"
								aria-controls="mm-<?php echo sanitize_title($dropdown['label']); ?>">
								<?php echo $dropdown['label']; ?> <span class="w-[5.5px] inline-flex justify-center text-[10px] tracking-normal transition-all" aria-hidden="true">▾</span>
							</button>
						</li>
					<?php elseif (isset($m_menu['top_link']['url']) && $m_menu['is_button']): ?>
						<li class="flex items-center">
							<a class="inline-flex items-center justify-center gap-[8px] px-[16px] py-[8px] rounded-full border border-solid border-transparent text-[11px] font-semibold tracking-[0.12em] uppercase leading-[13px] whitespace-nowrap transition-all bg-ink text-white hover:opacity-[0.88]"
								href="<?php echo $m_menu['top_link']['url']; ?>">
								<?php echo $m_menu['top_link']['title']; ?>
							</a>
						</li>
					<?php elseif (isset($m_menu['top_link']['url'])): ?>
						<li class="flex items-center">
							<a class="text-[13px] font-medium tracking-[0.08em] uppercase text-inherit transition-all hover:underline hover:underline-offset-[6px]"
								href="<?php echo $m_menu['top_link']['url']; ?>">
								<?php echo $m_menu['top_link']['title']; ?>
							</a>
						</li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php foreach ($mega_menu['menus'] as $m_menu): ?>
				<?php if ($m_menu['enable_dropdown']): ?>
					<?php $dropdown = $m_menu['dropdown']; ?>
					<?php $promobox = $dropdown['promo_box']; ?>
					<div class="mega" id="mm-<?php echo sanitize_title($dropdown['label']) ?>" hidden="">
						<div class="mega__main flex flex-col pt-[4px]">
							<p class="mega__label ml-[12px] text-[11px] font-semibold tracking-[0.16em] uppercase text-ink-2">
								<?php echo $dropdown['label']; ?>
							</p>
							<ul class="mt-[11px] grid grid-cols-[repeat(4,232px)] gap-y-[10px] list-none p-0 max-[1360px]:grid-cols-4">
								<?php foreach ($dropdown['menu_items'] as $item): ?>
									<?php if (isset($item['link']['url'])): ?>
										<li>
											<a class="flex gap-[10px] h-full px-[12px] pt-[8px] pb-[10px] rounded-[14px] transition-all hover:bg-sand"
												href="<?php echo $item['link']['url']; ?>">
												<?php if ($item['color_badge']): ?>
													<span class="flex-none w-[22px] h-[22px] mt-[4px] rounded-full [background:var(--sw)]" style="--sw:<?php echo $item['color_badge']; ?>"></span>
												<?php endif; ?>
												<span>
													<span class="block text-[19px] leading-[1.25] text-ink font-display"><?php echo $item['link']['title']; ?></span>
													<?php if ($item['desc']): ?>
														<span class="max-w-[180px] block mt-[4px] text-[12px] leading-[1.25] text-ink-2"><?php echo $item['desc']; ?></span>
													<?php endif; ?>
												</span>
											</a>
										</li>
									<?php endif; ?>
								<?php endforeach; ?>
							</ul>
							<?php if (isset($dropdown['all_link']['url'])): ?>
								<a class="mt-[24px] self-start ml-[12px] pt-[17px] border border-b-0 text-inherit border-x-0 border-solid border-line w-[calc(100%-24px)] text-[11px] font-semibold tracking-[0.12em] uppercase hover:underline"
									href="<?php echo $dropdown['all_link']['url']; ?>">

									<?php echo $dropdown['all_link']['title']; ?>
								</a>
							<?php endif; ?>
						</div>
						<?php if ($promobox['label']): ?>
							<aside class="min-h-[292px] flex flex-col px-[12px] pt-[12px] pb-[24px] rounded-[18px] text-ink [background:var(--asw)]" style="--asw:<?php echo $promobox['color']; ?>">
								<?php if (isset($promobox['image']['url'])): ?>
									<span class="block h-[113px] rounded-[14px] overflow-hidden mb-[18px]">
										<img class="w-full h-full block object-cover"
											src="<?php echo $promobox['image']['url']; ?>"
											alt="<?php echo $promobox['image']['alt']; ?>"
											loading="lazy">
									</span>
								<?php endif; ?>
								<p class="text-[10px] font-semibold tracking-[0.14em] uppercase px-[12px] m-0">
									<?php echo $promobox['label']; ?>
								</p>
								<?php if ($promobox['title']): ?>
									<p class="mt-[8px] mb-0 font-display text-[24px] leading-[1.2] px-[12px]">
										<?php echo $promobox['title']; ?>
									</p>
								<?php endif; ?>
								<?php if ($promobox['copy']): ?>
									<p class="mt-[8px] mb-0 text-[13px] leading-[1.35] px-[12px]">
										<?php echo $promobox['copy']; ?>
									</p>
								<?php endif; ?>
								<?php if (isset($promobox['buttton']['url'])): ?>
									<a class="inline-flex items-center justify-center gap-[8px] px-[16px] py-[8px] rounded-full border border-solid border-transparent text-[11px] font-semibold tracking-[0.12em] uppercase leading-[13px] whitespace-nowrap bg-ink text-white mt-auto ml-[12px] mb-[3px] self-start transition-all hover:opacity-[0.88]"
										href="<?php echo $promobox['buttton']['url']; ?>">
										<?php echo $promobox['buttton']['title']; ?>
									</a>
								<?php endif; ?>
							</aside>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
	</header>

	<div class="drawer fixed inset-0 z-[60] bg-[rgba(35,37,35,0.45)] " id="mobile-nav" hidden>
		<div class="drawer__panel absolute inset-[0_auto_0_0] w-[390px] max-w-full bg-[#f9f8f6] overflow-x-hidden overflow-y-auto overscroll-contain max-sm:w-full"
			role="dialog" aria-modal="true" aria-label="Menu">
			<div class="drawer__view px-[16px] pb-[24px]" data-view="main">
				<div class="drawer__top relative h-[92px]">
					<button class="drawer__close p-0 border-none !bg-transparent absolute left-[3px] top-[13px] w-[44px] h-[44px] grid place-items-center text-[20px] leading-[24px] text-ink ml-[-16px]"
						type="button" data-menu-close="" aria-label="Close menu">✕</button>
					<a class="drawer__logo absolute left-2/4 top-[12px] w-[64px] ml-[-32px]"
						href="<?php echo home_url('/'); ?>" aria-label="Wimpole Skincare home">
						<img class="block w-[64px] h-auto"
							src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/logo-vertical-colour.svg" alt="" width="64" height="49"></a>
				</div>
				<a class="relative flex items-center justify-center h-[28px] rounded-full bg-ink text-white text-[11px] font-semibold tracking-[0.12em] leading-[13px] uppercase"
					href="<?php echo home_url('/nutritionist/'); ?>">
					Book a consultation
				</a>
				<ul class="drawer__links mt-[35px] p-0 list-none">
					<?php foreach ($mega_menu['menus'] as $m_menu): ?>
						<?php if ($m_menu['enable_dropdown']): ?>
							<?php $dropdown = $m_menu['dropdown']; ?>
							<li class="border border-solid border-line border-t-0 border-x-0">
								<button type="button"
									class="border-none p-0 !bg-transparent flex justify-between w-full h-[61px] pt-[12px] pb-[21px] pr-[9px] font-display text-[22px] leading-[28px] text-ink"
									data-menu-open="mm-<?php echo sanitize_title($dropdown['label']); ?>">
									<?php echo $dropdown['label']; ?><span class="relative top-[2px] font-body leading-[27px]" aria-hidden="true">›</span>
								</button>
							</li>
						<?php elseif (isset($m_menu['top_link']['url']) && !$m_menu['is_button']): ?>
							<li class="border border-solid border-line border-t-0 border-x-0">
								<a href="<?php echo $m_menu['top_link']['url']; ?>"
									class="flex justify-between w-full h-[61px] pt-[12px] pb-[21px] pr-[9px] font-display text-[22px] leading-[28px] text-ink">
									<?php echo $m_menu['top_link']['title']; ?>
								</a>
							</li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<?php if ($drawer_tools['items']): ?>
					<ul class="mt-[31px] px-[18px] pt-[18px] pb-[21px] grid gap-[21px] rounded-[16px] bg-[#b8b5a1] list-none">
						<?php foreach ($drawer_tools['items'] as $item): ?>
							<li>
								<?php if (isset($item['link']['url'])): ?>
									<a href="<?php echo $item['link']['url']; ?>"
										class="block text-ink-2 text-[12px] leading-[1.25]">
										<b class="block mb-[3px] text-[14px] font-semibold leading-[17px] text-ink"><?php echo $item['link']['title']; ?></b>
										<span><?php echo $item['desc']; ?></span>
									</a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if (isset($drawer_promo['link']['url'])): ?>
					<a class="block h-[72px] mt-[12px] px-[18px] pt-[16px] rounded-[16px] bg-[#e8c4b8] text-ink "
						href="<?php echo $drawer_promo['link']['url']; ?>">
						<?php if ($drawer_promo['label']): ?>
							<span class="block text-[10px] font-semibold leading-[1.2] tracking-[0.14em] uppercase"><?php echo $drawer_promo['label']; ?></span>
						<?php endif; ?>
						<span class="relative top-[-2px] block mt-[6px] font-display text-[20px] leading-[1.25]"><?php echo $drawer_promo['link']['title']; ?></span>
					</a>
				<?php endif; ?>


				<?php if ($anonce['socials']): ?>
					<p class="mt-[28px] mb-[8px] tracking-[0.16em] text-ink-2 block text-[10px] font-semibold leading-[1.2] uppercase">
						Follow us
					</p>
					<ul class="flex gap-[10px] m-0 p-0 list-none">
						<?php foreach ($anonce['socials'] as $item): ?>
							<li>
								<a class="grid place-items-center w-[42px] h-[42px] rounded-full bg-ink"
									href="<?php echo $item['url']; ?>"
									target="_blank">
									<?php echo $item['svg_icon']; ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<ul class="flex gap-[24px] mt-[14px] p-0 list-none">
					<li>
						<a class="block py-[10px] text-[14px] leading-[20px] text-ink underline underline-offset-[3px]"
							href="<?php echo home_url('/my-account/'); ?>">Your account</a>
					</li>
					<li>
						<a class="block py-[10px] text-[14px] leading-[20px] text-ink underline underline-offset-[3px]"
							href="<?php echo home_url('/my-account/'); ?>">Your wishlist</a>
					</li>
				</ul>
			</div>
			<?php foreach ($mega_menu['menus'] as $m_menu): ?>
				<?php if (!$m_menu['enable_dropdown']) continue; ?>
				<?php $dropdown = $m_menu['dropdown']; ?>
				<div class="drawer__view px-[16px] pb-[24px]" data-view="mm-<?php echo sanitize_title($dropdown['label']); ?>" hidden>
					<div class="drawer__top relative h-[92px]">
						<button class="drawer__close p-0 border-none !bg-transparent absolute left-[-13px] top-[13px] w-[44px] h-[44px] grid place-items-center text-[20px] text-ink hover:!text-ink focus:!text-ink"
							type="button" data-menu-close aria-label="Close menu">✕</button>
						<button class="absolute right-0 top-[13px] h-[44px] p-0 border-none !bg-transparent text-[14px] underline text-ink hover:!text-ink focus:!text-ink"
							type="button" data-menu-back>Back to menu</button>
					</div>

					<h2 class="m-0 mb-[12px] font-display text-[28px] leading-[1.2] text-ink"><?php echo $dropdown['label']; ?></h2>

					<ul class="p-0 list-none">
						<?php foreach ($dropdown['menu_items'] as $item): ?>
							<?php if (!isset($item['link']['url'])) continue; ?>
							<li class="border-0 border-b border-solid border-line">
								<a class="flex gap-[14px] items-center py-[11px] text-ink-2" href="<?php echo esc_url($item['link']['url']); ?>">
									<?php if ($item['color_badge']): ?>
										<span class="flex-none w-[28px] h-[28px] rounded-full [background:var(--sw)]" style="--sw:<?php echo esc_attr($item['color_badge']); ?>"></span>
									<?php endif; ?>
									<span>
										<span class="block mb-[3px] text-[14px] font-semibold leading-[17px] text-ink"><?php echo $item['link']['title']; ?></span>
										<?php if ($item['desc']): ?>
											<span class="block mt-[2px] text-[12px] leading-[1.25] text-ink-2"><?php echo $item['desc']; ?></span>
										<?php endif; ?>
									</span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>

					<?php if (isset($dropdown['all_link']['url'])): ?>
						<a class="flex items-center justify-center h-[44px] mt-[24px] rounded-full bg-ink text-white text-[11px] font-semibold tracking-[0.12em] uppercase"
							href="<?php echo esc_url($dropdown['all_link']['url']); ?>"><?php echo $dropdown['all_link']['title']; ?></a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php wp_body_open(); ?>

	<?php if ($enable_skip_link) { ?>
		<a class="skip-link screen-reader-text" href="<?php echo esc_url($skip_link_url); ?>"><?php echo esc_html__('Skip to content', 'hello-elementor'); ?></a>
	<?php } ?>