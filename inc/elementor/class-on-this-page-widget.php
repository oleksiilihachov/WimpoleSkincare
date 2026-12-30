<?php

use Elementor\Controls_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Lists the H2 headings of the page it is placed on.
 *
 * The widget renders before the content next to it exists, so it only leaves a marker.
 * fill() runs on the finished Elementor HTML, gives every H2 an ID and replaces the marker.
 * Add the CSS class "toc-skip" to a widget or container to leave its headings out.
 */
final class Wimpole_On_This_Page_Widget extends Widget_Base
{
	// Tags that can carry toc-skip: Elementor wrappers and the heading itself. All of them have a closing tag.
	private const SKIP_TAGS = ['DIV', 'SECTION', 'ARTICLE', 'ASIDE', 'HEADER', 'FOOTER', 'MAIN', 'NAV', 'A', 'H2'];

	public function get_name(): string
	{
		return 'wimpole-on-this-page';
	}

	public function get_title(): string
	{
		return __('Wimpole On This Page', 'hello-elementor-child');
	}

	public function get_icon(): string
	{
		return 'eicon-table-of-contents';
	}

	protected function get_html_wrapper_class(): string
	{
		// Sticky has to sit on the Elementor wrapper: the nav fills it and has no room to move inside.
		return parent::get_html_wrapper_class() . ' !sticky top-6 max-[1024px]:hidden';
	}

	protected function register_controls(): void
	{
		$this->start_controls_section('toc_settings', ['label' => __('On this page', 'hello-elementor-child')]);
		$this->add_control('title', [
			'label' => __('Title', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXT,
			'default' => __('On this page', 'hello-elementor-child'),
			'description' => __('The list is built from the H2 headings of the page. Add the CSS class toc-skip to a widget or container to leave its headings out.', 'hello-elementor-child'),
		]);
		$this->end_controls_section();
	}

	protected function render(): void
	{
		$title = (string) $this->get_settings_for_display('title');

		if (Plugin::$instance->editor->is_edit_mode()) {
			echo self::nav($title, [['id' => '', 'text' => __('H2 headings are listed here on the live page', 'hello-elementor-child')]]);
			return;
		}

		printf('<div data-toc-marker="%s"></div>', esc_attr($title));
	}

	public static function fill($html)
	{
		if (!is_string($html) || !str_contains($html, 'data-toc-marker="')) {
			return $html;
		}

		[$html, $headings] = self::collect($html);

		return preg_replace_callback(
			'~<div data-toc-marker="([^"]*)"></div>~',
			static fn($match) => $headings ? self::nav(html_entity_decode($match[1], ENT_QUOTES, 'UTF-8'), $headings) : '',
			$html
		);
	}

	private static function collect(string $html): array
	{
		$used = [];
		$tags = new WP_HTML_Tag_Processor($html);
		while ($tags->next_tag()) {
			$id = $tags->get_attribute('id');
			if (is_string($id)) {
				$used[$id] = true;
			}
		}

		$headings = [];
		$skip_tag = '';
		$skip_depth = 0;
		$tags = new WP_HTML_Tag_Processor($html);
		while ($tags->next_tag(['tag_closers' => 'visit'])) {
			$tag = $tags->get_tag();
			$closer = $tags->is_tag_closer();

			if ($skip_depth) {
				if ($tag === $skip_tag) {
					$skip_depth += $closer ? -1 : 1;
				}
				continue;
			}
			if ($closer) {
				continue;
			}
			if (in_array($tag, self::SKIP_TAGS, true) && $tags->has_class('toc-skip')) {
				$skip_tag = $tag;
				$skip_depth = 1;
				continue;
			}
			if ('H2' !== $tag) {
				continue;
			}

			$tags->set_bookmark('heading');
			$text = '';
			while ($tags->next_token() && !('H2' === $tags->get_tag() && $tags->is_tag_closer())) {
				if ('#text' === $tags->get_token_type()) {
					$text .= $tags->get_modifiable_text();
				} elseif ('BR' === $tags->get_tag()) {
					$text .= ' ';
				}
			}
			$tags->seek('heading');

			$text = trim(preg_replace('/\s+/u', ' ', $text));
			if ('' === $text) {
				continue;
			}

			$id = $tags->get_attribute('id');
			if (!is_string($id) || '' === $id) {
				$base = sanitize_title($text) ?: 'section';
				$id = $base;
				for ($i = 2; isset($used[$id]); $i++) {
					$id = $base . '-' . $i;
				}
				$used[$id] = true;
				$tags->set_attribute('id', $id);
			}
			$tags->add_class('scroll-mt-6');
			$headings[] = ['id' => $id, 'text' => $text];
		}

		return [$tags->get_updated_html(), $headings];
	}

	private static function nav(string $title, array $headings): string
	{
		$title_id = wp_unique_id('wimpole-toc-');
		ob_start();
		?>
		<nav data-toc aria-labelledby="<?php echo esc_attr($title_id); ?>" class="box-border flex max-h-[calc(100vh-48px)] flex-col gap-2 rounded-[22px] border border-solid border-line bg-white px-6 py-[22px] font-body">
			<p id="<?php echo esc_attr($title_id); ?>" class="m-0 text-xs font-semibold uppercase leading-[1.3] tracking-[.18em] text-ink-2"><?php echo esc_html($title); ?></p>
			<ol class="relative m-0 flex list-none flex-col gap-2 overflow-y-auto p-0 [scrollbar-width:thin]">
				<?php foreach ($headings as $heading) : ?>
					<li class="m-0 text-xs leading-[1.45]"><a href="#<?php echo esc_attr($heading['id']); ?>" class="text-ink-2 no-underline underline-offset-[3px] hover:text-ink hover:underline [&[aria-current]]:text-ink [&[aria-current]]:underline"><?php echo esc_html($heading['text']); ?></a></li>
				<?php endforeach; ?>
			</ol>
		</nav>
		<?php
		return trim(ob_get_clean());
	}
}
