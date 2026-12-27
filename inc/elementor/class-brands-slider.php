<?php

/**
 * Elementor widget: Wimpole Brands Slider
 */
if (! defined('ABSPATH')) {
    exit;
}

class Wimpole_Brands_Slider_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'wimpole_brands_slider';
    }

    public function get_title()
    {
        return 'Wimpole Brands Slider';
    }

    public function get_icon()
    {
        return 'eicon-logo';
    }

    public function get_categories()
    {
        return ['general'];
    }

    public function get_script_depends()
    {
        return ['wimpole-brands'];
    }

    protected function register_controls()
    {
        $c = \Elementor\Controls_Manager::class;

        $this->start_controls_section('section_brands', ['label' => 'Brands']);

        $this->add_control('title', [
            'label'       => 'Title',
            'type'        => $c::TEXT,
            'label_block' => true,
            'default'     => 'Authorised stockist of professional brands',
        ]);

        $brand = new \Elementor\Repeater();
        $brand->add_control('name', ['label' => 'Name', 'type' => $c::TEXT, 'label_block' => true]);
        $brand->add_control('logo', ['label' => 'Logo', 'type' => $c::MEDIA]);
        $brand->add_control('link', ['label' => 'Link', 'type' => $c::URL]);

        $names = ['SkinCeuticals', 'Avène', 'ZO Skin Health', 'Medik8', 'Dermalogica', 'Obagi Medical', 'Heliocare', 'Bioderma'];

        $this->add_control('brands', [
            'type'        => $c::REPEATER,
            'fields'      => $brand->get_controls(),
            'title_field' => '{{{ name }}}',
            'default'     => array_map(function ($name) {
                return ['name' => $name, 'link' => ['url' => '#']];
            }, $names),
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
        $brands   = $settings['brands'] ?? [];

        if (! $brands) {
            return;
        }

        $pill  = 'grid place-items-center w-[190px] h-[80px] rounded-full bg-white border border-solid border-line text-ink no-underline max-md:w-[130px] max-md:h-[64px]';
        $arrow = 'inline-grid place-items-center w-[44px] h-[44px] p-0 rounded-full border border-solid text-[16px] leading-none cursor-pointer transition-transform hover:scale-[1.05]';
?>
        <section class="wmp-brands w-full max-w-[1440px] mx-auto" aria-label="Brands we stock">
            <div class="flex items-start justify-between h-[52px] px-[64px] max-lg:px-[40px] max-md:px-[16px] max-md:h-auto">
                <p class="m-0 pt-[12px] text-[11px] font-semibold tracking-[0.16em] uppercase text-ink-2 max-md:pt-0 max-md:text-[9px]"><?php echo esc_html($settings['title']); ?></p>

                <div class="flex shrink-0 max-md:hidden">
                    <button class="wmp-brands__prev <?php echo $arrow; ?> border-[#cfc6bd] !bg-transparent text-ink"
                        type="button"
                        aria-label="Previous brands">←</button>
                    <button class="wmp-brands__next <?php echo $arrow; ?> ml-[-8px] !border-ink bg-ink text-white"
                        type="button"
                        aria-label="Next brands">→</button>
                </div>
            </div>

            <div class="wmp-brands__viewport relative mt-[12px] overflow-clip [mask-image:linear-gradient(90deg,transparent,#000_180px,#000_calc(100%_-_180px),transparent)] max-md:mt-[16px] max-md:[mask-image:linear-gradient(90deg,transparent,#000_48px,#000_calc(100%_-_48px),transparent)] [&:has(:focus-visible)]:[mask-image:none]">
                <ul class="wmp-brands__track flex gap-[12px] w-max m-0 px-0 py-[4px] list-none will-change-transform">
                    <?php foreach ($brands as $i => $brand) : ?>
                        <?php
                        $url = $brand['link']['url'] ?? '';
                        $tag = $url ? 'a' : 'span';
                        $key = "brand_{$i}";

                        $this->add_render_attribute($key, 'class', $pill);
                        if ($url) {
                            $this->add_link_attributes($key, $brand['link']);
                        }
                        ?>
                        <li class="shrink-0 m-0">
                            <<?php echo $tag; ?> <?php echo $this->get_render_attribute_string($key); ?>>
                                <?php if (! empty($brand['logo']['url'])) : ?>
                                    <img class="block w-[120px] h-[44px] object-contain max-md:scale-[0.8]" src="<?php echo esc_url($brand['logo']['url']); ?>" alt="<?php echo esc_attr($brand['name']); ?>">
                                <?php else : ?>
                                    <span class="px-[12px] text-center text-[13px] font-semibold tracking-[0.04em] uppercase max-md:text-[10px]"><?php echo esc_html($brand['name']); ?></span>
                                <?php endif; ?>
                            </<?php echo $tag; ?>>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
<?php
    }
}
