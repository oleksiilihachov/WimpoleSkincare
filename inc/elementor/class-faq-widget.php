<?php

if (! defined('ABSPATH')) {
    exit;
}

class Wimpole_Faq_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'wimpole_faq';
    }

    public function get_title()
    {
        return 'Wimpole FAQ';
    }

    public function get_icon()
    {
        return 'eicon-accordion';
    }

    public function get_categories()
    {
        return ['general'];
    }

    public function get_keywords()
    {
        return ['wimpole', 'faq', 'questions', 'accordion'];
    }

    protected function register_controls()
    {
        $c = \Elementor\Controls_Manager::class;

        $this->start_controls_section('section_heading', ['label' => 'Heading']);

        $this->add_control('layout', [
            'label' => __('Layout', 'hello-elementor-child'),
            'type' => $c::SELECT,
            'options' => [
                'split' => __('Heading beside accordion', 'hello-elementor-child'),
                'help' => __('Help accordion', 'hello-elementor-child'),
            ],
            'default' => 'split',
        ]);
        $this->add_control('search_group', [
            'label' => __('Search group', 'hello-elementor-child'),
            'type' => $c::TEXT,
            'default' => 'help',
            'description' => __('Match the search group in the Help search widget on this page.', 'hello-elementor-child'),
            'condition' => ['layout' => 'help'],
        ]);
        $this->add_control('show_count', [
            'label' => __('Show question count', 'hello-elementor-child'),
            'type' => $c::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
            'condition' => ['layout' => 'help'],
        ]);
        $this->add_control('compact', [
            'label' => __('Compact accordion', 'hello-elementor-child'),
            'type' => $c::SWITCHER,
            'return_value' => 'yes',
        ]);

        $this->add_control('eyebrow', [
            'label'       => 'Eyebrow',
            'type'        => $c::TEXT,
            'default'     => 'Questions',
            'label_block' => true,
            'condition' => ['layout' => 'split'],
        ]);
        $this->add_control('title', [
            'label'       => 'Title',
            'type'        => $c::TEXTAREA,
            'rows'        => 2,
            'default'     => 'Share & Earn, answered.',
            'description' => 'Press Enter for a line break',
            'condition'   => ['layout' => 'split'],
        ]);
        $this->add_control('text', [
            'label'       => __('Text under title', 'hello-elementor-child'),
            'type'        => $c::TEXTAREA,
            'rows'        => 2,
            'description' => __('Optional. Allowed: links, bold, italic.', 'hello-elementor-child'),
            'condition'   => ['layout' => 'split'],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_items', ['label' => 'Questions']);

        $item = new \Elementor\Repeater();

        $item->add_control('question', [
            'label'       => 'Question',
            'type'        => $c::TEXT,
            'label_block' => true,
        ]);
        $item->add_control('answer', [
            'label'       => 'Answer',
            'type'        => $c::TEXTAREA,
            'description' => 'Allowed: links, bold, italic, lists. Empty answers are hidden.',
            'rows'  => 4,
        ]);
        $item->add_control('open', [
            'label'        => 'Open on page load',
            'type'         => $c::SWITCHER,
            'return_value' => 'yes',
        ]);
        $item->add_control('anchor', [
            'label' => __('Question anchor', 'hello-elementor-child'),
            'type' => $c::TEXT,
            'description' => __('Optional stable ID for links to this question.', 'hello-elementor-child'),
        ]);

        $this->add_control('items', [
            'type'        => $c::REPEATER,
            'fields'      => $item->get_controls(),
            'title_field' => '{{{ question }}}',
            'default'     => [
                [
                    'question' => 'Who can join?',
                    'answer'   => 'Anyone: customers, practitioners, health professionals and content creators. We approve every application by hand.',
                    'open'     => 'yes',
                ],
                [
                    'question' => 'When do I get my credit?',
                    'answer'   => 'Credit is added to your account 14 days after the order is delivered, once the return window has closed. [To confirm]',
                ],
                [
                    'question' => 'Do professional products count?',
                    'answer'   => 'Yes. Orders for professional brands such as IMAGE Skincare earn credit too, once your friend has been approved to buy them. [To confirm]',
                ],
                [
                    'question' => 'Is there a limit on referrals?',
                    'answer'   => 'No. There’s no cap on how many people you refer or how much credit you earn.',
                ],
                [
                    'question' => 'How do I track what I’ve earned?',
                    'answer'   => 'Your affiliate dashboard shows every order placed with your link and the credit it earned. [To confirm]',
                ],
                [
                    'question' => 'What does my friend get?',
                    'answer'   => '[To confirm]',
                ],
            ],
        ]);

        $this->add_control('schema', [
            'label'        => 'Include schema',
            'type'         => $c::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
            'separator'    => 'before',
            'description'  => 'Adds Schema.org FAQPage structured data. Use it on one FAQ per page only.',
        ]);

        $this->end_controls_section();
    }

    public static function question_rows(array $rows, string $widget_id): array
    {
        $allowed = ['p' => [], 'br' => [], 'ul' => [], 'ol' => [], 'li' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'a' => ['href' => []]];
        $items = [];

        foreach ($rows as $index => $item) {
            $question = trim(wp_strip_all_tags($item['question'] ?? ''));
            $answer   = trim(wp_kses($item['answer'] ?? '', $allowed));

            if (! $question || ! $answer) {
                continue;
            }
            $items[] = [
                'question' => $question,
                'answer' => $answer,
                'open' => $item['open'] ?? '',
                'anchor' => sanitize_title($item['anchor'] ?? '') ?: 'faq-' . $widget_id . '-' . ($index + 1),
            ];
        }
        return $items;
    }

    protected function render()
    {
        $s = $this->get_settings_for_display();
        $items = self::question_rows($s['items'] ?? [], $this->get_id());
        if (! $items) {
            return;
        }
        $help = 'help' === ($s['layout'] ?? '');
        $compact = 'yes' === ($s['compact'] ?? '');
        $summary_spacing = $compact ? 'py-4 group-open:pb-2' : ($help ? 'py-5 group-open:pb-2.5 group-first:pt-4' : 'py-[19px] group-open:pb-[8px]');
        $question_style = $compact ? 'font-body text-[17px] font-medium leading-6' : "font-['Marcellus',Georgia,serif] text-[20px] leading-[26px]";
        $icon_style = $compact
            ? 'h-4 w-4 text-ink'
            : 'h-[30px] w-[30px] rounded-full bg-sand text-ink transition-colors group-open:bg-ink group-open:text-white';
        $answer_style = $compact ? 'pb-4 text-sm leading-normal' : ($help ? 'pb-5' : 'pb-[18px]') . ' text-[15px] leading-[24px]';
        $item_style = ! $help ? 'last:border-b' : ($compact ? 'scroll-mt-8' : 'scroll-mt-8 first:border-t-0');
        $group = sanitize_title($s['search_group'] ?? '') ?: 'help';
        $count = count($items);
        $text = trim(wp_kses($s['text'] ?? '', ['a' => ['href' => []], 'strong' => [], 'em' => [], 'br' => []]));
        $title_size = $compact ? 'text-[48px] max-md:text-[32px]' : 'text-[44px] max-md:text-[28px]';
?>
        <section class="wmp-faq font-body text-ink <?php echo $help ? 'min-w-0' : 'flex gap-[80px] max-md:flex-col max-md:gap-[16px]'; ?>"<?php if ($help) : ?> data-help-accordion="<?php echo esc_attr($group); ?>" aria-label="<?php esc_attr_e('Frequently asked questions', 'hello-elementor-child'); ?>"<?php endif; ?>>
            <?php if (!$help) : ?>
            <div class="w-[380px] shrink-0 max-md:w-full">
                <?php if ($s['eyebrow']) : ?>
                    <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase leading-[1.3] text-ink-2"><?php echo esc_html($s['eyebrow']); ?></p>
                <?php endif; ?>
                <?php if ($s['title']) : ?>
                    <h2 class="mt-[12px] mb-0 font-['Marcellus',Georgia,serif] font-normal text-ink leading-[1.2] <?php echo esc_attr($title_size); ?>"><?php echo nl2br(esc_html($s['title'])); ?></h2>
                <?php endif; ?>
                <?php if ($text) : ?>
                    <p class="mt-[12px] mb-0 text-[14px] leading-[21px] text-ink-2 [&_a]:text-inherit [&_a]:no-underline"><?php echo $text; ?></p>
                <?php endif; ?>
            </div>
            <?php elseif ('yes' === ($s['show_count'] ?? '')) : ?>
                <p data-help-count class="m-0 text-xs font-semibold uppercase tracking-[.18em] text-ink-2" aria-live="polite"><?php
                    /* translators: %s: number of questions. */
                    echo esc_html(sprintf(_n('%s question', '%s questions', $count, 'hello-elementor-child'), number_format_i18n($count)));
                ?></p>
            <?php endif; ?>

            <div class="flex-1 min-w-0">
                <?php foreach ($items as $item) : ?>
                    <details class="group border-0 border-t border-solid border-line <?php echo esc_attr($item_style); ?>"<?php if ($help) : ?> data-help-question id="<?php echo esc_attr($item['anchor']); ?>"<?php endif; ?><?php echo 'yes' === $item['open'] ? ' open' : ''; ?>>
                        <summary class="flex items-center justify-between gap-[16px] cursor-pointer list-none [&::-webkit-details-marker]:hidden <?php echo esc_attr($summary_spacing); ?>">
                            <span class="<?php echo esc_attr($question_style); ?>"><?php echo esc_html($item['question']); ?></span>
                            <span class="grid place-items-center shrink-0 <?php echo esc_attr($icon_style); ?>" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                    <path d="M2.5 7h9" />
                                    <path class="group-open:hidden" d="M7 2.5v9" />
                                </svg>
                            </span>
                        </summary>
                        <div class="text-ink-2 [&_p]:m-0 [&_p+p]:mt-[8px] [&_ul]:my-[8px] [&_ul]:pl-[20px] [&_ol]:my-[8px] [&_ol]:pl-[20px] [&_a]:text-ink [&_a]:underline <?php echo esc_attr($answer_style); ?>"><?php echo wpautop($item['answer']); ?></div>
                    </details>
                <?php endforeach; ?>
            </div>
            <?php if ($help) : ?>
                <p data-help-empty hidden role="status" class="m-0 py-6 text-sm text-ink-2"><?php esc_html_e('No questions match that search.', 'hello-elementor-child'); ?></p>
            <?php endif; ?>
        </section>
<?php
        if ('yes' === ($s['schema'] ?? '')) {
            $entities = array_map(static function ($item) {
                return [
                    '@type' => 'Question',
                    'name' => $item['question'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => wpautop($item['answer'])],
                ];
            }, $items);
            echo '<script type="application/ld+json">' . wp_json_encode([
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $entities,
            ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . '</script>';
        }
    }
}
