<?php
if (!defined('ABSPATH')) {
    exit;
}

class IT_FAQ_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'it_faq_widget';
    }

    public function get_title() {
        return __('IT FAQ', 'textdomain');
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {

        // Content Section
        $this->start_controls_section(
            'faq_content_section',
            [
                'label' => __('FAQ Items', 'textdomain'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'faq_question',
            [
                'label' => __('Question', 'textdomain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'label_block' => true,
                'default' => __('Your question here?', 'textdomain'),
            ]
        );

        $repeater->add_control(
            'faq_answer',
            [
                'label' => __('Answer', 'textdomain'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => __('Your answer here. You can add HTML and images.', 'textdomain'),
            ]
        );

        $this->add_control(
            'faq_list',
            [
                'label' => __('FAQ Items', 'textdomain'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ faq_question }}}',
                'default' => [
                    [
                        'faq_question' => __('What is your refund policy?', 'textdomain'),
                        'faq_answer' => __('You can request a refund within 30 days of purchase.', 'textdomain'),
                    ],
                    [
                        'faq_question' => __('How do I contact support?', 'textdomain'),
                        'faq_answer' => __('Email us at support@example.com or call +1 234 567 890.', 'textdomain'),
                    ],
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Question
        $this->start_controls_section(
            'faq_style_question',
            [
                'label' => __('Question Style', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'question_bg_color',
            [
                'label' => __('Background Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#f5f5f5',
                'selectors' => [
                    '{{WRAPPER}} .it-faq-question' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'question_text_color',
            [
                'label' => __('Text Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .it-faq-question' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'question_typography',
                'selector' => '{{WRAPPER}} .it-faq-question',
                'default' => [
                    'font_size' => ['unit' => 'px', 'size' => 18],
                    'font_weight' => '600',
                ],
            ]
        );

        $this->add_control(
            'question_padding',
            [
                'label' => __('Padding', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .it-faq-question' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => 15,
                    'right' => 20,
                    'bottom' => 15,
                    'left' => 20,
                    'unit' => 'px',
                ],
            ]
        );

        $this->add_control(
            'question_border_radius',
            [
                'label' => __('Border Radius', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .it-faq-question' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => ['top' => 8, 'right' => 8, 'bottom' => 8, 'left' => 8, 'unit' => 'px'],
            ]
        );

        $this->end_controls_section();

        // Style Section - Answer
        $this->start_controls_section(
            'faq_style_answer',
            [
                'label' => __('Answer Style', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'answer_bg_color',
            [
                'label' => __('Background Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .it-faq-answer' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'answer_text_color',
            [
                'label' => __('Text Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#555555',
                'selectors' => [
                    '{{WRAPPER}} .it-faq-answer' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'answer_typography',
                'selector' => '{{WRAPPER}} .it-faq-answer',
                'default' => [
                    'font_size' => ['unit' => 'px', 'size' => 16],
                ],
            ]
        );

        $this->add_control(
            'answer_padding',
            [
                'label' => __('Padding', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors' => [
                    '{{WRAPPER}} .it-faq-answer' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'default' => [
                    'top' => 15,
                    'right' => 20,
                    'bottom' => 15,
                    'left' => 20,
                    'unit' => 'px',
                ],
            ]
        );

        $this->end_controls_section();

        // Icon Style
        $this->start_controls_section(
            'faq_style_icon',
            [
                'label' => __('Icon Style', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => __('Icon Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#333333',
                'selectors' => [
                    '{{WRAPPER}} .it-faq-icon' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_size',
            [
                'label' => __('Icon Size (px)', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => ['px' => ['min' => 12, 'max' => 36]],
                'default' => ['unit' => 'px', 'size' => 20],
                'selectors' => [
                    '{{WRAPPER}} .it-faq-icon' => 'font-size: {{SIZE}}{{UNIT}}; width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Spacing
        $this->start_controls_section(
            'faq_style_spacing',
            [
                'label' => __('Spacing', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'items_spacing',
            [
                'label' => __('Space Between FAQ Items', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => ['px' => ['min' => 0, 'max' => 50]],
                'default' => ['unit' => 'px', 'size' => 15],
                'selectors' => [
                    '{{WRAPPER}} .it-faq-item:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        if (empty($settings['faq_list'])) {
            echo '<p>' . __('No FAQ items added.', 'textdomain') . '</p>';
            return;
        }

        $widget_id = $this->get_id();
        ?>
        <div class="it-faq-wrapper" id="it-faq-<?php echo esc_attr($widget_id); ?>">
            <?php foreach ($settings['faq_list'] as $index => $item) : ?>
                <div class="it-faq-item">
                    <div class="it-faq-question">
                        <span class="it-faq-icon it-faq-icon-closed">+</span>
                        <span class="it-faq-icon it-faq-icon-open" style="display: none;">−</span>
                        <span class="it-faq-question-text"><?php echo esc_html($item['faq_question']); ?></span>
                    </div>
                    <div class="it-faq-answer" style="display: none;">
                        <div class="it-faq-answer-content">
                            <?php echo wp_kses_post($item['faq_answer']); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <style>
            .it-faq-item {
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                overflow: hidden;
            }
            .it-faq-question {
                display: flex;
                align-items: center;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .it-faq-icon {
                margin-right: 15px;
                font-weight: bold;
                text-align: center;
                line-height: 1;
            }
            .it-faq-question-text {
                flex: 1;
            }
            .it-faq-answer {
                border-top: 1px solid #e0e0e0;
                transition: all 0.3s ease;
            }
        </style>

        <script>
        (function() {
            function initITFAQ() {
                var container = document.getElementById('it-faq-<?php echo esc_js($widget_id); ?>');
                if (!container) return;
                var questions = container.querySelectorAll('.it-faq-question');
                questions.forEach(function(question) {
                    question.addEventListener('click', function() {
                        var answer = this.nextElementSibling;
                        var isOpen = answer.style.display === 'block';
                        var closedIcon = this.querySelector('.it-faq-icon-closed');
                        var openIcon = this.querySelector('.it-faq-icon-open');
                        if (isOpen) {
                            answer.style.display = 'none';
                            if (closedIcon) closedIcon.style.display = 'inline';
                            if (openIcon) openIcon.style.display = 'none';
                        } else {
                            answer.style.display = 'block';
                            if (closedIcon) closedIcon.style.display = 'none';
                            if (openIcon) openIcon.style.display = 'inline';
                        }
                    });
                });
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initITFAQ);
            } else {
                initITFAQ();
            }
            if (window.elementorFrontend) {
                elementorFrontend.hooks.addAction('frontend/element_ready/it_faq_widget.default', initITFAQ);
            }
        })();
        </script>
        <?php
    }
}