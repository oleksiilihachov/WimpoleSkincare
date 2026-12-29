<?php

use Elementor\Controls_Manager;
use Elementor\Plugin;
use Elementor\Widget_Base;

if (!defined('ABSPATH')) {
	exit;
}

final class Wimpole_Help_Search_Widget extends Widget_Base
{
	public function get_name(): string
	{
		return 'wimpole-help-search';
	}

	public function get_title(): string
	{
		return __('Wimpole Help Search', 'hello-elementor-child');
	}

	public function get_icon(): string
	{
		return 'eicon-search';
	}

	protected function register_controls(): void
	{
		$this->start_controls_section('search_settings', ['label' => __('Search', 'hello-elementor-child')]);
		$this->add_control('mode', [
			'label' => __('Search mode', 'hello-elementor-child'),
			'type' => Controls_Manager::SELECT,
			'options' => [
				'topic' => __('Filter questions on this page', 'hello-elementor-child'),
				'hub' => __('Search FAQs on published child pages', 'hello-elementor-child'),
			],
			'default' => 'topic',
		]);
		$this->add_control('placeholder', [
			'label' => __('Placeholder', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXT,
			'default' => __('Search help', 'hello-elementor-child'),
			'label_block' => true,
		]);
		$this->add_control('search_group', [
			'label' => __('Search group', 'hello-elementor-child'),
			'type' => Controls_Manager::TEXT,
			'default' => 'help',
			'description' => __('Match the search group in the Help accordion.', 'hello-elementor-child'),
			'condition' => ['mode' => 'topic'],
		]);
		$this->end_controls_section();
	}

	protected function render(): void
	{
		$settings = $this->get_settings_for_display();
		$hub = 'hub' === $settings['mode'];
		$group = sanitize_title($settings['search_group'] ?? '') ?: 'help';
		$input_id = wp_unique_id('wimpole-help-query-');
		$results_id = $input_id . '-results';
		?>
		<div data-help-search="<?php echo $hub ? 'hub' : 'topic'; ?>" data-help-group="<?php echo esc_attr($group); ?>" class="w-full font-body <?php echo $hub ? 'mx-auto max-w-[640px]' : 'max-w-[560px]'; ?>">
			<form role="search" class="m-0 flex w-full items-center gap-2.5 rounded-full bg-white pl-5 text-ink focus-within:outline focus-within:outline-2 focus-within:outline-ink <?php echo $hub ? 'py-[9px] pr-2 max-md:min-h-16 max-md:pr-5' : 'py-1.5 pr-1.5 max-md:min-h-[54px] max-[350px]:min-h-16'; ?>">
				<svg aria-hidden="true" class="block shrink-0" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
					<circle cx="8.5" cy="8.5" r="5.5"></circle><path d="m13 13 4 4" stroke-linecap="round"></path>
				</svg>
				<label class="sr-only" for="<?php echo esc_attr($input_id); ?>"><?php esc_html_e('Search help', 'hello-elementor-child'); ?></label>
				<div class="relative min-w-0 flex-1">
					<input id="<?php echo esc_attr($input_id); ?>" type="search" autocomplete="off" class="peer block w-full !border-0 !bg-transparent !p-0 leading-normal text-ink focus:!outline-none placeholder:text-[#8a8b87] placeholder:opacity-100 max-md:placeholder:!text-transparent <?php echo $hub ? 'text-[15px]' : 'text-sm'; ?>"
						placeholder="<?php echo esc_attr($settings['placeholder']); ?>"<?php if ($hub) : ?> aria-controls="<?php echo esc_attr($results_id); ?>"<?php endif; ?>>
					<span aria-hidden="true" class="pointer-events-none absolute left-0 right-0 top-1/2 hidden -translate-y-1/2 text-left text-[#8a8b87] max-md:peer-placeholder-shown:block <?php echo $hub ? 'text-[15px] leading-6' : 'text-sm leading-normal'; ?>">
						<?php echo esc_html($settings['placeholder']); ?>
					</span>
				</div>
				<button type="submit" class="shrink-0 !rounded-full !border-0 !bg-ink !px-[18px] !py-3 !text-xs !font-semibold uppercase tracking-[.12em] !leading-[14px] !text-white hover:!bg-ink-deep focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ink<?php echo $hub ? ' max-md:!hidden' : ''; ?>">
					<?php esc_html_e('Search', 'hello-elementor-child'); ?>
				</button>
			</form>
			<?php if ($hub) : ?>
				<div id="<?php echo esc_attr($results_id); ?>" data-help-results hidden class="mt-2 rounded-[20px] bg-white px-5 text-left text-sm leading-normal text-ink-2
					[&_a]:block [&_a]:border-0 [&_a]:border-b [&_a]:border-solid [&_a]:border-line [&_a]:py-3 [&_a]:text-ink [&_a]:no-underline [&_a:hover]:underline
					[&_a:last-child]:border-b-0 [&_p]:m-0 [&_p]:py-3 [&_span]:block [&_span]:text-xs [&_span]:text-ink-2"></div>
				<span class="sr-only" data-help-results-status aria-live="polite"></span>
				<script type="application/json" data-help-index><?php echo wp_json_encode($this->search_index(), JSON_HEX_TAG | JSON_UNESCAPED_UNICODE); ?></script>
			<?php endif; ?>
		</div>
		<?php
	}

	private function search_index(): array
	{
		$page_id = get_the_ID();
		if (!$page_id || 'page' !== get_post_type($page_id)) {
			return [];
		}

		$index = [];
		foreach (get_pages(['parent' => $page_id, 'post_status' => 'publish']) as $page) {
			if ('' !== $page->post_password) {
				continue;
			}
			$document = Plugin::instance()->documents->get($page->ID);
			if (!$document || !$document->is_built_with_elementor()) {
				continue;
			}

			Plugin::instance()->db->iterate_data($document->get_elements_data(), static function ($element) use (&$index, $page) {
				$settings = $element['settings'] ?? [];
				if ('wimpole_faq' === ($element['widgetType'] ?? '') && 'help' === ($settings['layout'] ?? '')) {
					foreach (Wimpole_Faq_Widget::question_rows($settings['items'] ?? [], $element['id']) as $item) {
						$index[] = [
							'question' => $item['question'],
							'answer' => wp_strip_all_tags(wpautop($item['answer'])),
							'topic' => html_entity_decode(get_the_title($page), ENT_QUOTES, 'UTF-8'),
							'url' => get_permalink($page) . '#' . $item['anchor'],
						];
					}
				}
			});
		}

		return $index;
	}
}
