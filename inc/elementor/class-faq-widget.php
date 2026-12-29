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

        $this->add_control('eyebrow', [
            'label'       => 'Eyebrow',
            'type'        => $c::TEXT,
            'default'     => 'Questions',
            'label_block' => true,
        ]);
        $this->add_control('title', [
            'label'       => 'Title',
            'type'        => $c::TEXTAREA,
            'rows'        => 2,
            'default'     => 'Share & Earn, answered.',
            'description' => 'Press Enter for a line break',
        ]);

        $this->add_control('text', [
            'label'       => 'Text under title',
            'type'        => $c::TEXTAREA,
            'default'     => '',
            'description' => 'Optional. Allowed: links, bold, italic.',
        ]);

        $this->add_control('layout', [
            'label'   => 'Layout',
            'type'    => $c::SELECT,
            'default' => 'default',
            'options' => [
                'default' => 'Default (serif questions, round icon)',
                'simple'  => 'Simple (sans questions, plain icon)',
            ],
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
            'description'  => 'Adds FAQPage structured data for Google. Use it on one FAQ per page only.',
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $s        = $this->get_settings_for_display();
        $allowed  = ['p' => [], 'br' => [], 'ul' => [], 'ol' => [], 'li' => [], 'strong' => [], 'em' => [], 'a' => ['href' => []]];
        $items    = [];
        $entities = [];

        foreach ($s['items'] ?? [] as $item) {
            $question = trim(wp_strip_all_tags($item['question'] ?? ''));
            $answer   = trim(wp_kses($item['answer'] ?? '', $allowed));

            if (! $question || ! $answer) {
                continue;
            }
            $items[]    = ['question' => $question, 'answer' => $answer, 'open' => $item['open'] ?? ''];
            $entities[] = [
                '@type'          => 'Question',
                'name'           => $question,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
            ];
        }

        if (! $items) {
            return;
        }

        $simple = 'simple' === ($s['layout'] ?? 'default');
        $text   = trim(wp_kses($s['text'] ?? '', ['a' => ['href' => []], 'strong' => [], 'em' => [], 'br' => []]));
?>
        <section class="wmp-faq flex gap-[80px] font-body text-ink max-md:flex-col max-md:gap-[16px]">
            <div class="w-[380px] shrink-0 max-md:w-full">
                <?php if ($s['eyebrow']) : ?>
                    <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase leading-[1.3] text-ink-2"><?php echo esc_html($s['eyebrow']); ?></p>
                <?php endif; ?>
                <?php if ($s['title']) : ?>
                    <h2 class="mt-[12px] mb-0 font-['Marcellus',Georgia,serif] font-normal text-ink <?php echo $simple ? 'text-[48px] max-md:text-[32px]' : 'text-[44px] max-md:text-[28px]'; ?> leading-[1.2]"><?php echo nl2br(esc_html($s['title'])); ?></h2>
                <?php endif; ?>
                <?php if ($text) : ?>
                    <p class="mt-[12px] mb-0 text-[14px] leading-[21px] text-ink-2 [&_a]:text-inherit [&_a]:no-underline"><?php echo $text; ?></p>
                <?php endif; ?>
            </div>

            <div class="flex-1 min-w-0">
                <?php foreach ($items as $item) : ?>
                    <details class="group border-0 border-t border-solid border-line last:border-b"<?php echo 'yes' === $item['open'] ? ' open' : ''; ?>>
                        <?php if ($simple) : ?>
                            <summary class="flex items-center justify-between gap-[16px] py-[18px] cursor-pointer list-none [&::-webkit-details-marker]:hidden group-open:pb-[8px]">
                                <span class="text-[17px] font-medium leading-[1.4]"><?php echo esc_html($item['question']); ?></span>
                                <svg class="shrink-0" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                    <path d="M3 8h10" />
                                    <path class="group-open:hidden" d="M8 3v10" />
                                </svg>
                            </summary>
                            <div class="pb-[18px] text-[14px] leading-[21px] text-ink-2 [&_p]:m-0 [&_p+p]:mt-[8px] [&_ul]:my-[8px] [&_ul]:pl-[20px] [&_ol]:my-[8px] [&_ol]:pl-[20px] [&_a]:text-ink [&_a]:underline"><?php echo wpautop($item['answer']); ?></div>
                        <?php else : ?>
                            <summary class="flex items-center justify-between gap-[16px] py-[19px] cursor-pointer list-none [&::-webkit-details-marker]:hidden group-open:pb-[8px]">
                                <span class="font-['Marcellus',Georgia,serif] text-[20px] leading-[26px]"><?php echo esc_html($item['question']); ?></span>
                                <span class="grid place-items-center shrink-0 w-[30px] h-[30px] rounded-full bg-sand text-ink transition-colors group-open:bg-ink group-open:text-white" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                        <path d="M2.5 7h9" />
                                        <path class="group-open:hidden" d="M7 2.5v9" />
                                    </svg>
                                </span>
                            </summary>
                            <div class="pb-[18px] text-[15px] leading-[24px] text-ink-2 [&_p]:m-0 [&_p+p]:mt-[8px] [&_ul]:my-[8px] [&_ul]:pl-[20px] [&_ol]:my-[8px] [&_ol]:pl-[20px] [&_a]:text-ink [&_a]:underline"><?php echo wpautop($item['answer']); ?></div>
                        <?php endif; ?>
                    </details>
                <?php endforeach; ?>
            </div>
        </section>
<?php
        if ('yes' === $s['schema'] && $entities) {
            echo '<script type="application/ld+json">' . wp_json_encode([
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $entities,
            ], JSON_UNESCAPED_UNICODE) . '</script>';
        }
    }
}
