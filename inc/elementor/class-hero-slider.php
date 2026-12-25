<?php

/**
 * Elementor widget: Wimpole Hero Slider
 */
if (! defined('ABSPATH')) {
    exit;
}

class Wimpole_Hero_Slider_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'wimpole_hero_slider';
    }

    public function get_title()
    {
        return 'Wimpole Hero Slider';
    }

    public function get_icon()
    {
        return 'eicon-slides';
    }

    public function get_categories()
    {
        return ['general'];
    }

    public function get_keywords()
    {
        return ['wimpole', 'hero', 'slider'];
    }

    public function get_script_depends()
    {
        return ['wimpole-hero'];
    }

    protected function register_controls()
    {
        $c = \Elementor\Controls_Manager::class;

        $this->start_controls_section('section_slides', ['label' => 'Slides']);

        $slide = new \Elementor\Repeater();

        $slide->add_control('layout', [
            'label'   => 'Layout',
            'type'    => $c::SELECT,
            'default' => 'photo',
            'options' => [
                'photo' => 'Full photo, white text',
                'offer' => 'Offer: blush background, image on the right',
            ],
        ]);
        $slide->add_control('image', [
            'label'   => 'Image',
            'type'    => $c::MEDIA,
            'default' => ['url' => \Elementor\Utils::get_placeholder_image_src()],
        ]);
        $slide->add_control('position', [
            'label'       => 'Image focus (desktop)',
            'type'        => $c::TEXT,
            'default'     => '50% 50%',
            'description' => 'Horizontal and vertical, e.g. 50% 20%',
        ]);
        $slide->add_control('position_mobile', [
            'label'   => 'Image focus (mobile)',
            'type'    => $c::TEXT,
            'default' => '50% 50%',
        ]);
        $slide->add_control('script', [
            'label'     => 'Script line',
            'type'      => $c::TEXT,
            'condition' => ['layout' => 'offer'],
        ]);
        $slide->add_control('eyebrow', ['label' => 'Eyebrow', 'type' => $c::TEXT, 'label_block' => true]);
        $slide->add_control('title', [
            'label'       => 'Title',
            'type'        => $c::TEXTAREA,
            'rows'        => 2,
            'description' => 'Press Enter for a line break',
        ]);
        $slide->add_control('text', ['label' => 'Text (hidden on mobile)', 'type' => $c::TEXTAREA, 'rows' => 3]);

        foreach ([1, 2] as $n) {
            $slide->add_control("button{$n}_text", [
                'label'     => "Button {$n} text",
                'type'      => $c::TEXT,
                'separator' => 'before',
            ]);
            $slide->add_control("button{$n}_link", ['label' => "Button {$n} link", 'type' => $c::URL]);
        }

        $this->add_control('slides', [
            'type'        => $c::REPEATER,
            'fields'      => $slide->get_controls(),
            'title_field' => '{{{ title }}}',
            'default'     => [
                [
                    'layout'          => 'photo',
                    'position'        => '50% 20%',
                    'position_mobile' => '40% 6%',
                    'eyebrow'         => 'Harley Street · Since 2004',
                    'title'           => "Skin,\nprescribed.",
                    'text'            => 'Professional skincare, from the people who supply the professionals.',
                    'button1_text'    => 'Find your routine  →',
                    'button1_link'    => ['url' => '#'],
                    'button2_text'    => 'Shop bestsellers',
                    'button2_link'    => ['url' => '#'],
                ],
                [
                    'layout'          => 'photo',
                    'position'        => '50% 33%',
                    'position_mobile' => '62% 20%',
                    'eyebrow'         => 'New · Free',
                    'title'           => "Meet\nSkin AI.",
                    'text'            => 'Upload a selfie and get a skin analysis, plus a expert-approved routine, in under a minute.',
                    'button1_text'    => 'Analyse my skin  →',
                    'button1_link'    => ['url' => '#'],
                    'button2_text'    => 'How it works',
                    'button2_link'    => ['url' => '#'],
                ],
                [
                    'layout'       => 'offer',
                    'script'       => 'New Year offer',
                    'eyebrow'      => 'Until midnight, 15 January',
                    'title'        => "10% off\neverything.",
                    'text'         => 'Our New Year offer on every professional brand, with free UK delivery on orders over £200.',
                    'button1_text' => 'Shop the sale  →',
                    'button1_link' => ['url' => '#'],
                    'button2_text' => 'Gift sets',
                    'button2_link' => ['url' => '#'],
                ],
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_settings', ['label' => 'Settings']);

        $this->add_control('autoplay', [
            'label'        => 'Autoplay',
            'type'         => $c::SWITCHER,
            'default'      => 'yes',
            'return_value' => 'yes',
        ]);
        $this->add_control('delay', [
            'label'     => 'Seconds per slide',
            'type'      => $c::NUMBER,
            'default'   => 7,
            'min'       => 2,
            'max'       => 30,
            'condition' => ['autoplay' => 'yes'],
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $slides   = $settings['slides'] ?? [];

        if (! $slides) {
            return;
        }

        $total = count($slides);
        $delay = 'yes' === $settings['autoplay'] ? max(2, (int) $settings['delay']) * 1000 : 0;
?>
        <section class="wmp-hero relative w-[calc(100%-48px)] max-w-[1440px] mx-auto mt-[16px] h-[700px] rounded-[24px] overflow-hidden bg-[#c9bdb1] max-md:w-[calc(100%-16px)] max-md:h-[560px] max-md:mt-[12px] max-md:rounded-[20px]"
            aria-roledescription="carousel"
            aria-label="Featured"
            data-delay="<?php echo (int) $delay; ?>">
            <div class="wmp-hero__slides absolute inset-0">
                <?php foreach ($slides as $i => $slide) : ?>
                    <?php
                    $offer  = 'offer' === $slide['layout'];
                    $layout = $offer ? 'offer' : 'photo';
                    $tag    = 0 === $i ? 'h1' : 'h2';
                    ?>
                    <article class="wmp-slide absolute inset-0 m-0 opacity-0 invisible transition-[opacity,visibility] duration-700 ease-[ease] [&.is-active]:visible [&.is-active]:opacity-100 <?php echo $offer ? 'wmp-slide--offer bg-[#e8c4b8]' : 'wmp-slide--photo'; ?><?php echo 0 === $i ? ' is-active' : ''; ?>"
                        aria-roledescription="slide" aria-label="<?php echo ($i + 1) . ' of ' . $total; ?>"
                        <?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>>

                        <?php $this->render_image($slide, $i, $layout); ?>
                        <?php if ('photo' === $layout) : ?>
                            <div class="wmp-slide__shade absolute inset-0 bg-[linear-gradient(180deg,transparent_30%,rgba(20,20,18,.62)_100%),linear-gradient(90deg,transparent_35%,rgba(20,20,18,.35)_100%)] max-md:bg-[linear-gradient(180deg,transparent_30%,rgba(20,20,18,.65)_100%)]"></div>
                        <?php endif; ?>

                        <div class="wmp-slide__content absolute left-[56px] max-md:left-[20px] max-md:right-[20px] max-md:bottom-[70px] <?php echo $offer ? 'bottom-[130px] text-[#232523]' : 'bottom-[60px] text-white'; ?>">
                            <?php if ($offer && $slide['script']) : ?>
                                <p class="m-0 mb-[16px] font-script text-[56px] leading-none max-md:mb-[6px] max-md:text-[34px]"><?php echo esc_html($slide['script']); ?></p>
                            <?php endif; ?>
                            <?php if ($slide['eyebrow']) : ?>
                                <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase max-md:text-[10px] max-md:tracking-[0.16em]"><?php echo esc_html($slide['eyebrow']); ?></p>
                            <?php endif; ?>
                            <?php if ($slide['title']) : ?>
                                <<?php echo $tag; ?> class="mr-0 ml-[-4px] font-numeral font-semibold text-inherit leading-[0.9] tracking-[-.01em] uppercase max-md:ml-[-2px] max-md:tracking-normal <?php echo $offer ? 'mt-[12px] mb-[22px] text-[92px] max-md:text-[44px]' : 'mt-[14px] mb-[20px] text-[120px] md:max-[1360px]:text-[104px] max-md:mt-[8px] max-md:mb-[16px] max-md:text-[52px]'; ?>"><?php echo nl2br(esc_html($slide['title'])); ?></<?php echo $tag; ?>>
                            <?php endif; ?>
                            <?php if ($slide['text']) : ?>
                                <p class="m-0 max-w-[440px] text-[17px] leading-[1.4] max-md:hidden"><?php echo esc_html($slide['text']); ?></p>
                            <?php endif; ?>

                            <div class="flex gap-[16px] max-md:mt-0 max-md:[&_a+a]:hidden <?php echo $offer ? 'mt-[26px]' : 'mt-[50px]'; ?>">
                                <?php
                                foreach ([1 => 'solid', 2 => 'outline'] as $n => $style) {
                                    if (empty($slide["button{$n}_text"]) || empty($slide["button{$n}_link"]['url'])) {
                                        continue;
                                    }
                                    $key = "button_{$i}_{$n}";

                                    $class = 'inline-flex items-center justify-center gap-[8px] px-[26px] py-[15px] rounded-full border border-solid text-[12px] font-semibold tracking-[0.12em] uppercase leading-[1.2] no-underline whitespace-nowrap transition-opacity hover:opacity-[0.88] max-md:flex-1 max-md:px-[20px] max-md:py-[14px] max-md:text-[11px]';
                                    if ('outline' === $style) {
                                        $class .= $offer ? ' !border-[#232523] !text-[#232523] hover:!text-[#232523]' : ' !border-white !text-white hover:!text-white';
                                    } else {
                                        $class .= $offer ? ' !border-transparent !bg-[#232523] !text-white hover:!text-white' : ' !border-transparent !bg-white !text-ink hover:!text-ink';
                                    }
                                    $this->add_link_attributes($key, $slide["button{$n}_link"]);
                                    $this->add_render_attribute($key, 'class', $class);
                                    echo '<a ' . $this->get_render_attribute_string($key) . '>' . esc_html($slide["button{$n}_text"]) . '</a>';
                                }
                                ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($total > 1) : ?>
                <?php $theme = 'offer' === $slides[0]['layout'] ? 'dark' : 'light'; ?>
                <div class="group wmp-hero__controls absolute top-[56px] right-[56px] flex items-center gap-0 text-white data-[theme=dark]:text-[#232523] text-[13px] z-[2] max-md:hidden"
                    data-theme="<?php echo $theme; ?>">
                    <span class="wmp-hero__current font-semibold mr-[15px]">01</span>
                    <span class="wmp-hero__bars flex gap-[8px]" aria-hidden="true">
                        <?php for ($i = 0; $i < $total; $i++) : ?>
                            <i class="<?php echo 0 === $i ? 'is-active' : ''; ?> w-[44px] h-[2px] bg-white/[0.4] transition-all group-data-[theme=dark]:bg-[rgba(36,36,36,.3)] [&.is-active]:bg-white group-data-[theme=dark]:[&.is-active]:bg-[#242424]"></i>
                        <?php endfor; ?>
                    </span>
                    <span class="wmp-hero__total font-medium opacity-[0.7] mx-[16px]"><?php echo sprintf('%02d', $total); ?></span>
                    <button class="wmp-hero__arrow wmp-hero__prev inline-grid place-items-center w-[44px] h-[44px] !p-0 !rounded-full !border !border-solid !border-white/80 !bg-transparent !text-white hover:!bg-transparent hover:!text-white focus:!bg-transparent focus:!text-white group-data-[theme=dark]:!border-[#232523] group-data-[theme=dark]:!text-[#232523] text-[16px] leading-none cursor-pointer transition-transform hover:scale-[1.05]"
                        type="button"
                        aria-label="Previous slide">←</button>
                    <button class="wmp-hero__arrow wmp-hero__next inline-grid place-items-center w-[44px] h-[44px] ml-[-8px] !p-0 !rounded-full !border !border-solid !border-white !bg-white !text-ink hover:!bg-white hover:!text-ink focus:!bg-white focus:!text-ink group-data-[theme=dark]:!border-[#232523] text-[16px] leading-none cursor-pointer transition-transform hover:scale-[1.05]"
                        type="button"
                        aria-label="Next slide">→</button>
                </div>
                <div class="group wmp-hero__dots hidden max-md:flex absolute left-[20px] bottom-[26px] z-[2] gap-[6px]" data-theme="<?php echo $theme; ?>" aria-hidden="true">
                    <?php for ($i = 0; $i < $total; $i++) : ?>
                        <i class="<?php echo 0 === $i ? 'is-active' : ''; ?> w-[8px] h-[4px] rounded-[2px] bg-white/50 transition-all [&.is-active]:w-[24px] [&.is-active]:bg-white group-data-[theme=dark]:bg-[rgba(36,36,36,.3)] group-data-[theme=dark]:[&.is-active]:bg-[#232523]"></i>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </section>
<?php
    }

    private function render_image(array $slide, int $i, string $layout)
    {
        $size = 'offer' === $layout ? 'w-[46%] h-full max-md:w-full max-md:h-1/2' : 'w-full h-full';

        $attr = [
            'class'         => 'wmp-slide__img absolute top-0 right-0 m-0 object-cover object-[var(--pos,50%_50%)] max-md:object-[var(--pos-m,50%_50%)] ' . $size,
            'loading'       => 0 === $i ? 'eager' : 'lazy',
            'fetchpriority' => 0 === $i ? 'high' : 'auto',
            'sizes'         => 'offer' === $layout ? '(max-width: 760px) 100vw, 660px' : '(max-width: 1440px) 100vw, 1392px',
            'style'         => sprintf(
                '--pos:%s;--pos-m:%s',
                $slide['position'] ?: '50% 50%',
                $slide['position_mobile'] ?: '50% 50%'
            ),
        ];

        if (! empty($slide['image']['id'])) {
            echo wp_get_attachment_image($slide['image']['id'], 'full', false, $attr);
            return;
        }

        if (! empty($slide['image']['url'])) {
            printf(
                '<img class="%s" src="%s" alt="" style="%s">',
                esc_attr($attr['class']),
                esc_url($slide['image']['url']),
                esc_attr($attr['style'])
            );
        }
    }
}
