<?php


if (! defined('ABSPATH')) {
    exit;
}

class Wimpole_Earnings_Calculator_Widget extends \Elementor\Widget_Base
{
    public function get_name()
    {
        return 'wimpole_earnings_calculator';
    }

    public function get_title()
    {
        return 'Wimpole Earnings Calculator';
    }

    public function get_icon()
    {
        return 'eicon-number-field';
    }

    public function get_categories()
    {
        return ['general'];
    }

    public function get_keywords()
    {
        return ['wimpole', 'calculator', 'share', 'earn', 'affiliate'];
    }

    protected function register_controls()
    {
        $c = \Elementor\Controls_Manager::class;
        $this->start_controls_section('section_text', ['label' => 'Text']);

        $this->add_control('eyebrow', [
            'label'       => 'Eyebrow',
            'type'        => $c::TEXT,
            'default'     => 'Earnings calculator',
            'label_block' => true,
        ]);
        $this->add_control('title', [
            'label'   => 'Title',
            'type'    => $c::TEXTAREA,
            'rows'    => 2,
            'default' => 'See what your circle is worth.',
        ]);
        $this->add_control('note', [
            'label'   => 'Note',
            'type'    => $c::TEXTAREA,
            'rows'    => 2,
            'default' => 'Based on a £150 average order, once a month. [Average to confirm]',
        ]);
        $this->add_control('slider_label', [
            'label'       => 'Slider label',
            'type'        => $c::TEXT,
            'default'     => 'Active referrals',
            'label_block' => true,
        ]);
        $this->add_control('count_suffix', [
            'label'       => 'Text after the number',
            'type'        => $c::TEXT,
            'default'     => 'friends or clients',
            'label_block' => true,
        ]);
        $this->add_control('result_label', [
            'label'       => 'Result label',
            'type'        => $c::TEXT,
            'default'     => 'You could earn',
            'separator'   => 'before',
            'label_block' => true,
        ]);
        $this->add_control('month_text', [
            'label'   => 'Text after the monthly sum',
            'type'    => $c::TEXT,
            'default' => 'a month',
        ]);
        $this->add_control('year_text', [
            'label'   => 'Text after the yearly sum',
            'type'    => $c::TEXT,
            'default' => 'a year',
        ]);

        $this->end_controls_section();
        $this->start_controls_section('section_numbers', ['label' => 'Calculation']);

        $this->add_control('average_order', [
            'label'   => 'Average order, £',
            'type'    => $c::NUMBER,
            'default' => 150,
            'min'     => 1,
        ]);
        $this->add_control('rate', [
            'label'   => 'Reward, %',
            'type'    => $c::NUMBER,
            'default' => 7.5,
            'min'     => 0,
            'max'     => 100,
            'step'    => 0.1,
        ]);
        $this->add_control('min', [
            'label'     => 'Slider minimum',
            'type'      => $c::NUMBER,
            'default'   => 1,
            'min'       => 0,
            'separator' => 'before',
        ]);
        $this->add_control('max', [
            'label'   => 'Slider maximum',
            'type'    => $c::NUMBER,
            'default' => 25,
            'min'     => 1,
        ]);
        $this->add_control('start', [
            'label'   => 'Starting value',
            'type'    => $c::NUMBER,
            'default' => 5,
            'min'     => 0,
        ]);

        $this->end_controls_section();
    }

    protected function render()
    {
        $s = $this->get_settings_for_display();
        $min   = max(0, (int) $s['min']);
        $max   = max($min + 1, (int) $s['max']);
        $start = min($max, max($min, (int) $s['start']));
        $order = max(0, (float) $s['average_order']);
        $rate  = max(0, (float) $s['rate']);
        $month = $start * $order * $rate / 100;
        $id    = 'wmp-calc-' . $this->get_id();
?>
        <section class="wmp-calc flex items-center justify-between gap-[64px] p-[72px] rounded-[24px] bg-blush text-ink font-body max-md:flex-col max-md:items-stretch max-md:gap-[24px] max-md:px-[22px] max-md:py-[32px] max-md:rounded-[20px]"
            data-order="<?php echo esc_attr($order); ?>"
            data-rate="<?php echo esc_attr($rate); ?>">

            <div class="w-[592px] max-w-full min-w-0 max-md:w-full">
                <?php if ($s['eyebrow']) : ?>
                    <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase leading-[1.3] text-ink-2"><?php echo esc_html($s['eyebrow']); ?></p>
                <?php endif; ?>
                <?php if ($s['title']) : ?>
                    <h2 class="mt-[16px] mb-0 font-['Marcellus',Georgia,serif] font-normal text-ink text-[48px] leading-[1.2] max-md:text-[28px]"><?php echo nl2br(esc_html($s['title'])); ?></h2>
                <?php endif; ?>
                <?php if ($s['note']) : ?>
                    <p class="mt-[16px] mb-0 text-[14px] leading-[1.5] text-ink-2"><?php echo esc_html($s['note']); ?></p>
                <?php endif; ?>

                <?php if ($s['slider_label']) : ?>
                    <label class="block mt-[16px] text-[12px] font-semibold tracking-[0.18em] uppercase leading-[1.3] text-ink-2" for="<?php echo esc_attr($id); ?>"><?php echo esc_html($s['slider_label']); ?></label>
                <?php endif; ?>

                <input id="<?php echo esc_attr($id); ?>"
                    class="wmp-calc__range block w-full h-[6px] mt-[16px] mb-0 p-0 rounded-full cursor-pointer appearance-none border-0 outline-none bg-[linear-gradient(to_right,var(--ink)_var(--p,0%),#fff_var(--p,0%))]
                    [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:w-[24px] [&::-webkit-slider-thumb]:h-[24px] [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-ink [&::-webkit-slider-thumb]:border-[4px] [&::-webkit-slider-thumb]:border-solid [&::-webkit-slider-thumb]:border-white
                    [&::-moz-range-thumb]:w-[16px] [&::-moz-range-thumb]:h-[16px] [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:bg-ink [&::-moz-range-thumb]:border-[4px] [&::-moz-range-thumb]:border-solid [&::-moz-range-thumb]:border-white
                    focus-visible:[&::-webkit-slider-thumb]:shadow-[0_0_0_3px_rgba(55,58,54,.35)]"
                    type="range"
                    min="<?php echo $min; ?>"
                    max="<?php echo $max; ?>"
                    step="1"
                    value="<?php echo $start; ?>"
                    style="--p:<?php echo round(($start - $min) / ($max - $min) * 100, 2); ?>%">

                <p class="flex items-baseline gap-[10px] mt-[16px] mb-0">
                    <span class="wmp-calc__count font-numeral text-[56px] leading-none max-md:text-[40px]"><?php echo $start; ?></span>
                    <?php if ($s['count_suffix']) : ?>
                        <span class="text-[14px] text-ink-2"><?php echo esc_html($s['count_suffix']); ?></span>
                    <?php endif; ?>
                </p>
            </div>

            <div class="w-[400px] shrink-0 px-[24px] pt-[36px] pb-[36px] rounded-[20px] bg-ink text-white text-center max-md:w-full max-md:px-[16px]" aria-live="polite">
                <?php if ($s['result_label']) : ?>
                    <p class="m-0 text-[12px] font-semibold tracking-[0.18em] uppercase leading-[1.3] text-[#b3b3b1]"><?php echo esc_html($s['result_label']); ?></p>
                <?php endif; ?>
                <p class="wmp-calc__month mt-[8px] mb-0 font-numeral font-normal text-[72px] leading-[84px] max-md:text-[52px] max-md:leading-[60px]">£<?php echo esc_html($this->money($month)); ?></p>
                <p class="mt-[8px] mb-0 text-[13px] leading-[21px] text-[#b3b3b1]">
                    <?php echo esc_html($s['month_text']); ?> ·
                    <span class="wmp-calc__year">£<?php echo esc_html($this->money($month * 12)); ?></span>
                    <?php echo esc_html($s['year_text']); ?>
                </p>
            </div>
        </section>
<?php
    }

    private function money(float $value): string
    {
        $decimals = abs($value - round($value)) < 0.005 ? 0 : 2;
        return number_format($value, $decimals);
    }
}
