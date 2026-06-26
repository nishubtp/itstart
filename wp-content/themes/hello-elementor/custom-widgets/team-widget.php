<?php
if (!defined('ABSPATH')) {
    exit;
}

class Team_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'team_widget';
    }

    public function get_title() {
        return __('Team Widget', 'textdomain');
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return ['general'];
    }

    protected function register_controls() {

        $this->start_controls_section(
            'team_section',
            [
                'label' => __('Team Members', 'textdomain'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'member_image',
            [
                'label' => __('Image', 'textdomain'),
                'type' => \Elementor\Controls_Manager::MEDIA,
            ]
        );

        $repeater->add_control(
            'member_name',
            [
                'label' => __('Name', 'textdomain'),
                'type' => \Elementor\Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'member_position',
            [
                'label' => __('Position', 'textdomain'),
                'type' => \Elementor\Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'member_description',
            [
                'label' => __('Description', 'textdomain'),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
            ]
        );

        $this->add_control(
            'team_members',
            [
                'label' => __('Team Members', 'textdomain'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ member_name }}}',
            ]
        );

        $this->add_control(
            'layout_type',
            [
                'label' => __('Layout Type', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'grid',
                'options' => [
                    'grid' => 'Static Grid',
                    'slider' => 'Slider',
                ],
            ]
        );

        $this->add_control(
            'columns',
            [
                'label' => __('Columns', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '2' => '2 Columns',
                    '3' => '3 Columns',
                    '4' => '4 Columns',
                ],
                'condition' => [
                    'layout_type' => 'grid',
                ],
            ]
        );

        $this->end_controls_section();

        // ========== SLIDER SETTINGS SECTION ==========
        $this->start_controls_section(
            'slider_settings_section',
            [
                'label' => __('Slider Settings', 'textdomain'),
                'condition' => [
                    'layout_type' => 'slider',
                ],
            ]
        );

        // Navigation Type
        $this->add_control(
            'navigation_type',
            [
                'label' => __('Navigation', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'both',
                'options' => [
                    'both' => __('Arrows & Dots', 'textdomain'),
                    'arrows' => __('Arrows Only', 'textdomain'),
                    'dots' => __('Dots Only', 'textdomain'),
                    'none' => __('None', 'textdomain'),
                ],
            ]
        );

        // Previous Arrow Image (MEDIA control)
        $this->add_control(
            'prev_arrow_image',
            [
                'label' => __('Previous Arrow Image', 'textdomain'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => __('Upload an SVG or PNG for the previous arrow.', 'textdomain'),
                'condition' => [
                    'navigation_type' => ['both', 'arrows'],
                ],
            ]
        );

        // Next Arrow Image (MEDIA control)
        $this->add_control(
            'next_arrow_image',
            [
                'label' => __('Next Arrow Image', 'textdomain'),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'description' => __('Upload an SVG or PNG for the next arrow.', 'textdomain'),
                'condition' => [
                    'navigation_type' => ['both', 'arrows'],
                ],
            ]
        );

        // Autoplay
        $this->add_control(
            'autoplay',
            [
                'label' => __('Autoplay', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        // Pause on Hover
        $this->add_control(
            'pause_on_hover',
            [
                'label' => __('Pause on Hover', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
                'condition' => ['autoplay' => 'yes'],
            ]
        );

        // Autoplay Speed
        $this->add_control(
            'autoplay_speed',
            [
                'label' => __('Autoplay Speed (ms)', 'textdomain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
                'min' => 500,
                'max' => 10000,
                'condition' => ['autoplay' => 'yes'],
            ]
        );

        // Infinite Loop
        $this->add_control(
            'infinite_loop',
            [
                'label' => __('Infinite Loop', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        // Animation Speed
        $this->add_control(
            'animation_speed',
            [
                'label' => __('Animation Speed (ms)', 'textdomain'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 300,
                'min' => 100,
                'max' => 2000,
            ]
        );

        // Direction
        $this->add_control(
            'direction',
            [
                'label' => __('Direction', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'ltr',
                'options' => [
                    'ltr' => __('Left to Right', 'textdomain'),
                    'rtl' => __('Right to Left', 'textdomain'),
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'slider_style_section',
            [
                'label' => __('Navigation Style', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'layout_type' => 'slider',
                    'navigation_type' => ['both', 'arrows'],
                ],
            ]
        );

        $this->add_control(
            'arrow_width',
            [
                'label' => __('Arrow Width', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range' => [
                    'px' => ['min' => 20, 'max' => 100],
                ],
                'default' => ['unit' => 'px', 'size' => 40],
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'arrow_bg_color',
            [
                'label' => __('Arrow Background', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-button-prev, {{WRAPPER}} .swiper-button-next' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'dot_color',
            [
                'label' => __('Dot Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
                ],
                'condition' => ['navigation_type' => ['both', 'dots']],
            ]
        );

        $this->add_control(
            'dot_active_color',
            [
                'label' => __('Active Dot Color', 'textdomain'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
                ],
                'condition' => ['navigation_type' => ['both', 'dots']],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['team_members'])) {
            echo '<p>' . __('No team members added.', 'textdomain') . '</p>';
            return;
        }

        if ($settings['layout_type'] === 'slider') {
            $this->render_slider($settings);
        } else {
            $this->render_grid($settings);
        }
    }

    private function render_slider($settings) {
        $show_arrows = in_array($settings['navigation_type'], ['both', 'arrows']);
        $show_dots = in_array($settings['navigation_type'], ['both', 'dots']);

        $container_id = 'team-slider-' . $this->get_id();
        
        // Get arrow image URLs
        $prev_arrow_url = !empty($settings['prev_arrow_image']['url']) ? $settings['prev_arrow_image']['url'] : '';
        $next_arrow_url = !empty($settings['next_arrow_image']['url']) ? $settings['next_arrow_image']['url'] : '';
        
        // Fallback default arrows (simple SVG chevrons)
        $default_prev_svg = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"%3E%3Cpath d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"%3E%3C/path%3E%3C/svg%3E';
        $default_next_svg = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white"%3E%3Cpath d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"%3E%3C/path%3E%3C/svg%3E';
        
        $prev_arrow_url = empty($prev_arrow_url) ? $default_prev_svg : $prev_arrow_url;
        $next_arrow_url = empty($next_arrow_url) ? $default_next_svg : $next_arrow_url;
        ?>
        <div id="<?php echo esc_attr($container_id); ?>" class="swiper team-slider-wrapper" dir="<?php echo $settings['direction'] === 'rtl' ? 'rtl' : 'ltr'; ?>">
            <div class="swiper-wrapper">
                <?php foreach ($settings['team_members'] as $member) : ?>
                    <div class="swiper-slide">
                        <div class="team-card">
                            <?php if (!empty($member['member_image']['url'])) : ?>
                                <img class="team-image" src="<?php echo esc_url($member['member_image']['url']); ?>" alt="<?php echo esc_attr($member['member_name']); ?>">
                            <?php endif; ?>
                            <h3><?php echo esc_html($member['member_name']); ?></h3>
                            <div class="team-position"><?php echo esc_html($member['member_position']); ?></div>
                            <div class="team-description"><?php echo wp_kses_post($member['member_description']); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($show_arrows) : ?>
                <div class="swiper-button-prev">
                    <img src="<?php echo esc_url($prev_arrow_url); ?>" alt="Previous">
                </div>
                <div class="swiper-button-next">
                    <img src="<?php echo esc_url($next_arrow_url); ?>" alt="Next">
                </div>
            <?php endif; ?>

            <?php if ($show_dots) : ?>
                <div class="swiper-pagination"></div>
            <?php endif; ?>
        </div>

        <style>
            #<?php echo esc_attr($container_id); ?> {
                overflow: hidden;
                padding-bottom: 50px;
                position: relative;
            }
            #<?php echo esc_attr($container_id); ?> .swiper-button-prev,
            #<?php echo esc_attr($container_id); ?> .swiper-button-next {
                position: absolute;
                top: 50%;
                transform: translateY(-50%);
                width: 40px;
                height: 40px;
                background: rgba(0,0,0,0.5);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                z-index: 10;
                transition: all 0.3s;
            }

/* Hide Swiper default arrows */
#<?php echo esc_attr($container_id); ?> .swiper-button-prev::after,
#<?php echo esc_attr($container_id); ?> .swiper-button-next::after {
    display: none !important;
    content: none !important;
}

/* Uploaded SVG/Image */
#<?php echo esc_attr($container_id); ?> .swiper-button-prev img,
#<?php echo esc_attr($container_id); ?> .swiper-button-next img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

            #<?php echo esc_attr($container_id); ?> .swiper-button-prev img,
            #<?php echo esc_attr($container_id); ?> .swiper-button-next img {
                width: 20px;
                height: 20px;
                display: block;
            }
            #<?php echo esc_attr($container_id); ?> .swiper-button-prev {
                left: 10px;
            }
            #<?php echo esc_attr($container_id); ?> .swiper-button-next {
                right: 10px;
            }
            #<?php echo esc_attr($container_id); ?>[dir="rtl"] .swiper-button-prev {
                left: auto;
                right: 10px;
            }
            #<?php echo esc_attr($container_id); ?>[dir="rtl"] .swiper-button-next {
                right: auto;
                left: 10px;
            }
            #<?php echo esc_attr($container_id); ?> .swiper-pagination-bullet {
                width: 10px;
                height: 10px;
                background: #ddd;
                opacity: 1;
            }
            #<?php echo esc_attr($container_id); ?> .swiper-pagination-bullet-active {
                background: #000;
            }
        </style>

        <script>
        (function() {
            function initTeamSlider() {
                var container = document.getElementById('<?php echo esc_js($container_id); ?>');
                if (!container) return;
                if (container.swiperInstance) {
                    container.swiperInstance.destroy(true, true);
                }

                var autoplayEnabled = <?php echo json_encode($settings['autoplay'] === 'yes'); ?>;
                var autoplayDelay = <?php echo intval($settings['autoplay_speed']); ?>;
                var pauseOnHover = <?php echo json_encode($settings['pause_on_hover'] === 'yes'); ?>;
                var loopEnabled = <?php echo json_encode($settings['infinite_loop'] === 'yes'); ?>;
                var animationSpeed = <?php echo intval($settings['animation_speed']); ?>;
                var isRTL = <?php echo json_encode($settings['direction'] === 'rtl'); ?>;
                var showArrows = <?php echo json_encode($show_arrows); ?>;
                var showDots = <?php echo json_encode($show_dots); ?>;

                var swiperConfig = {
                    loop: loopEnabled,
                    speed: animationSpeed,
                    spaceBetween: 30,
                    rtl: isRTL,
                    breakpoints: {
                        320: { slidesPerView: 1 },
                        768: { slidesPerView: 2 },
                        1024: { slidesPerView: 3 }
                    }
                };

                if (autoplayEnabled) {
                    swiperConfig.autoplay = {
                        delay: autoplayDelay,
                        disableOnInteraction: false
                    };
                }

                if (showArrows) {
                    swiperConfig.navigation = {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev'
                    };
                }

                if (showDots) {
                    swiperConfig.pagination = {
                        el: '.swiper-pagination',
                        clickable: true
                    };
                }

                container.swiperInstance = new Swiper(container, swiperConfig);

                // Manual pause on hover for reliability
                if (autoplayEnabled && pauseOnHover) {
                    container.addEventListener('mouseenter', function() {
                        if (container.swiperInstance && container.swiperInstance.autoplay && container.swiperInstance.autoplay.running) {
                            container.swiperInstance.autoplay.stop();
                        }
                    });
                    container.addEventListener('mouseleave', function() {
                        if (container.swiperInstance && container.swiperInstance.autoplay && !container.swiperInstance.autoplay.running) {
                            container.swiperInstance.autoplay.start();
                        }
                    });
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initTeamSlider);
            } else {
                initTeamSlider();
            }

            if (window.elementorFrontend) {
                elementorFrontend.hooks.addAction('frontend/element_ready/team_widget.default', initTeamSlider);
            }
        })();
        </script>
        <?php
    }

    private function render_grid($settings) {
        echo '<div class="team-grid columns-' . esc_attr($settings['columns']) . '">';
        foreach ($settings['team_members'] as $member) {
            ?>
            <div class="team-card">

              <?php if (!empty($member['member_image']['url'])) : ?>
    <div class="team-image-wrap">
        <img class="team-image"
             src="<?php echo esc_url($member['member_image']['url']); ?>"
             alt="<?php echo esc_attr($member['member_name']); ?>">
    </div>
<?php endif; ?>


                <h3><?php echo esc_html($member['member_name']); ?></h3>
                <div class="team-position"><?php echo esc_html($member['member_position']); ?></div>
                <div class="team-description"><?php echo wp_kses_post($member['member_description']); ?></div>
            </div>
            <?php
        }
        echo '</div>';
        ?>
        <style>


     .team-grid {
    display: grid;
    gap: 30px;
    align-items: stretch;
}


        .columns-2 { grid-template-columns: repeat(2, 1fr); }
        .columns-3 { grid-template-columns: repeat(3, 1fr); }
        .columns-4 { grid-template-columns: repeat(4, 1fr); }


.team-card {
    text-align: center;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;

    display: flex;
    flex-direction: column;
    align-items: center;

    height: 100%;
    box-sizing: border-box;
}




     .team-image {
    width: 150px !important;
    height: 150px !important;

    min-width: 150px;
    min-height: 150px;

    max-width: 150px;
    max-height: 150px;

    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto 15px;
}



        .team-position {
            color: #000;
            font-weight: 900;
            font-size: 18px;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

            .team-description {
            flex-grow: 1;
            }


        @media (max-width: 1024px) {
            .columns-3, .columns-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 767px) {
            .columns-2, .columns-3, .columns-4 { grid-template-columns: 1fr; }
        }
        </style>
        <?php
    }
}