<?php
class SF_Content_Block_Richtext_Widget extends \Elementor\Widget_Base
{

  public function get_name()
  {
    return 'content_block_richtext';
  }

  public function get_title()
  {
    return __('SF Content Block - Rich Text', 'sagefrog');
  }

  public function get_icon()
  {
    return 'eicon-ehp-cta';
  }

  public function get_categories()
  {
    return ['general'];
  }

  public function get_keywords(): array
  {
    return ['sf', 'content', 'block', 'richtext'];
  }

  protected function register_controls()
  {

    // Start Section - Widget Settings
    $this->start_controls_section(
      'widget_section',
      [
        'label' => esc_html__('Widget Settings', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    // Show Icon Boxes
    $this->add_control(
      'show_icon_boxes',
      [
        'label' => esc_html__('Show Icon Boxes', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'label_on' => esc_html__('Show', 'sagefrog'),
        'label_off' => esc_html__('Hide', 'sagefrog'),
        'return_value' => 'yes',
        'default' => 'no',
      ]
    );

    // End Section - Widget Settings
    $this->end_controls_section();

    // Start Section - Content
    $this->start_controls_section(
      'content_section',
      [
        'label' => esc_html__('Content', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    // Eyebrow Text
    $this->add_control(
      'eyebrow_text',
      [
        'label' => esc_html__('Eyebrow Text', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => esc_html__('EYEBROW TEXT', 'sagefrog'),
        'dynamic' => [
          'active' => true,
        ],
      ],
    );

    // Eyebrow HTMLTag
    $this->add_control(
      'eyebrow_tag',
      [
        'label' => esc_html__('Eyebrow HTML Tag', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'div',
        'options' => [
          '' => esc_html__('Default', 'sagefrog'),
          'h2' => esc_html__('H2', 'sagefrog'),
          'h3' => esc_html__('H3', 'sagefrog'),
          'h4' => esc_html__('H4', 'sagefrog'),
          'h5' => esc_html__('H5', 'sagefrog'),
          'h6' => esc_html__('H6', 'sagefrog'),
          'p' => esc_html__('P', 'sagefrog'),
          'span' => esc_html__('span', 'sagefrog'),
          'div' => esc_html__('DIV', 'sagefrog'),
        ],
        'label_block' => false,
        'separator' => 'after',
      ]
    );

    // Heading Text
    $this->add_control(
      'heading_text',
      [
        'label' => esc_html__('Heading Text', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => esc_html__('Heading Text', 'sagefrog'),
        'dynamic' => [
          'active' => true,
        ],
      ],
    );

    // Heading HTMLTag
    $this->add_control(
      'heading_tag',
      [
        'label' => esc_html__('Heading HTML Tag', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'h2',
        'options' => [
          '' => esc_html__('Default', 'sagefrog'),
          'h1' => esc_html__('H1', 'sagefrog'),
          'h2' => esc_html__('H2', 'sagefrog'),
          'h3' => esc_html__('H3', 'sagefrog'),
          'h4' => esc_html__('H4', 'sagefrog'),
          'h5' => esc_html__('H5', 'sagefrog'),
          'h6' => esc_html__('H6', 'sagefrog'),
          'p' => esc_html__('P', 'sagefrog'),
          'span' => esc_html__('span', 'sagefrog'),
          'div' => esc_html__('DIV', 'sagefrog'),
        ],
        'label_block' => false,
        'separator' => 'after',
      ]
    );

    // Description Text
    $this->add_control(
      'description_text',
      [
        'label' => esc_html__('Description Text', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::WYSIWYG,
        'default' => esc_html__('Enter description text here...', 'sagefrog'),
        'dynamic' => [
          'active' => true,
        ],
      ],
    );

    // End Section - Content
    $this->end_controls_section();

    // Start Section - Icon Boxes - Conditionally Shown based on switch control
    $this->start_controls_section(
      'icon_boxes_section',
      [
        'label' => esc_html__('Icon Boxes', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        'condition' => [
          'show_icon_boxes' => 'yes',
        ],
      ]
    );

    // Repeater - Icon Boxes
    $this->add_control(
      'icon_boxes',
      [
        'label' => esc_html__('Icon Boxes', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::REPEATER,
        'fields' => [
          [
            'name' => 'icon',
            'label' => esc_html__('Icon', 'sagefrog'),
            'type' => \Elementor\Controls_Manager::ICONS,
            'default' => [
              'value' => 'fas fa-cookie-bite',
              'library' => 'fa-solid',
            ],
          ],
          [
            'name' => 'title',
            'label' => esc_html__('Title', 'sagefrog'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => esc_html__('List Title', 'sagefrog'),
            'label_block' => true,
          ],
          [
            'name' => 'description',
            'label' => esc_html__('Description', 'sagefrog'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'default' => esc_html__('List Content', 'sagefrog'),
            'placeholder' => esc_html__('Type your description here', 'sagefrog'),
          ],
          [
            'name' => 'link',
            'label' => esc_html__('Link', 'sagefrog'),
            'type' => \Elementor\Controls_Manager::URL,
            'placeholder' => esc_html__('https://your-link.com', 'sagefrog'),
          ],
        ],
        'title_field' => '{{{ title }}}',
      ]
    );

    // End Section - Icon Boxes
    $this->end_controls_section();

    // Start Section - Button
    $this->start_controls_section(
      'button_section',
      [
        'label' => esc_html__('Button', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    // Button Type
    $this->add_control(
      'button_type',
      [
        'label' => esc_html__(
          'Button Type',
          'sagefrog'
        ),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'grey_text_green_arrow',
        'options' => [
          'grey_text_green_arrow' => esc_html__('Grey Text Green Arrow', 'sagefrog'),
          'blue_text_blue_arrow' => esc_html__('Blue Text Green Arrow', 'sagefrog'),
          'off_white_text_green_arrow' => esc_html__('Off White Text Green Arrow', 'sagefrog'),
          'white_text_green_arrow' => esc_html__('White Text Green Arrow', 'sagefrog'),
          'white_text_white_arrow' => esc_html__('White Text White Arrow', 'sagefrog'),
          'outline_green_text_white' => esc_html__('Outline Green White Text Arrow', 'sagefrog'),
        ],
      ],
    );


    // Button Text
    $this->add_control(
      'button_text',
      [
        'label' => esc_html__(
          'Button Text',
          'sagefrog'
        ),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => esc_html__('Button Text', 'sagefrog'),
      ],
    );

    // Button Link
    $this->add_control(
      'button_link',
      [
        'label' => esc_html__(
          'Button Link',
          'sagefrog'
        ),
        'type' => \Elementor\Controls_Manager::URL,
        'autocomplete' => true,
        'dynamic' => [
          'active' => true,
        ],
        'default' => [
          'url' => '#',
        ],
      ],
    );

    // End Section - Button
    $this->end_controls_section();


    // Start Style Section - Block
    $this->start_controls_section(
      'block_section',
      [
        'label' => esc_html__('Block', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

    // Panel Text Color
    $this->add_control(
      'text_color',
      [
        'label' => esc_html__('Text Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'dark',
        'options' => [
          'light' => esc_html__('Light', 'sagefrog'),
          'dark'  => esc_html__('Dark', 'sagefrog'),
          'none'  => esc_html__('None', 'sagefrog'),
        ],
        // 'selectors' => [
        //   '{{WRAPPER}} .sf-content-block-richtext' => 'color: {{VALUE}};',

        // ],
      ]
    );

    // Block Alignment
    $this->add_control(
      'text_align',
      [
        'label' => esc_html__('Alignment', 'textdomain'),
        'type' => \Elementor\Controls_Manager::CHOOSE,
        'options' => [
          'left' => [
            'title' => esc_html__('Left', 'textdomain'),
            'icon' => 'eicon-text-align-left',
          ],
          'center' => [
            'title' => esc_html__('Center', 'textdomain'),
            'icon' => 'eicon-text-align-center',
          ],
          'right' => [
            'title' => esc_html__('Right', 'textdomain'),
            'icon' => 'eicon-text-align-right',
          ],
        ],
        'default' => 'flex-start',
        'toggle' => true,
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext' => 'text-align: {{VALUE}};',
        ],
      ]
    );

    // // Block Row and Column Gap
    // $this->add_responsive_control(
    //   'column_gap',
    //   [
    //     'label' => esc_html__('Column', 'sagefrog'),
    //     'type' => \Elementor\Controls_Manager::SLIDER,
    //     'size_units' => ['px', '%', 'em', 'rem', 'custom'],
    //     'range' => [
    //       'px' => [
    //         'min' => 0,
    //         'max' => 100,
    //         'step' => 1,
    //       ],
    //     ],
    //     'selectors' => [
    //       '{{WRAPPER}} .sf-content-block-richtext' => 'column-gap: {{SIZE}}{{UNIT}};',
    //     ],
    //   ]
    // );

    // $this->add_responsive_control(
    //   'row_gap',
    //   [
    //     'label' => esc_html__('Row', 'sagefrog'),
    //     'type' => \Elementor\Controls_Manager::SLIDER,
    //     'size_units' => ['px', '%', 'em', 'rem', 'custom'],
    //     'range' => [
    //       'px' => [
    //         'min' => 0,
    //         'max' => 100,
    //         'step' => 1,
    //       ],
    //     ],
    //     'selectors' => [
    //       '{{WRAPPER}} .sf-content-block-richtext' => 'row-gap: {{SIZE}}{{UNIT}};',
    //     ],
    //   ]
    // );


    // End Style Section - Block
    $this->end_controls_section();

    // Start Style Section - Content
    $this->start_controls_section(
      'content_style_section',
      [
        'label' => esc_html__('Content', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

    // Eyebrow Heading
    $this->add_control(
      'eyebrow_heading',
      [
        'label' => esc_html__('Eyebrow', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::HEADING,
      ]
    );

    // Eyebrow Color
    $this->add_control(
      'eyebrow_color',
      [
        'label' => esc_html__('Text Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__eyebrow' => 'color: {{VALUE}}',
        ],
      ]
    );

    // Eyebrow Typography
    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'eyebrow_typography',
        'label' => esc_html__('Typography', 'sagefrog'),
        'separator' => 'after',
        'selector' => '{{WRAPPER}} .sf-content-block-richtext__eyebrow',
      ]
    );

    // Eyebrow Spacing
    $this->add_responsive_control(
      'eyebrow_spacing',
      [
        'label' => esc_html__('Spacing', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['rem', 'px', '%', 'em', 'custom'],
        'range' => [
          'rem' => [
            'min' => 0,
            'max' => 10,
            'step' => 1,
          ],
          'px' => [
            'min' => 0,
            'max' => 100,
            'step' => 5,
          ],
          '%' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default' => [
          'unit' => 'rem',
          'size' => 0,
        ],
        'separator' => 'after',
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__eyebrow:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    // Heading
    $this->add_control(
      'heading_heading',
      [
        'label' => esc_html__('Heading', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::HEADING,
      ]
    );

    // Heading Color
    $this->add_control(
      'heading_color',
      [
        'label' => esc_html__('Text Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__heading' => 'color: {{VALUE}}',
        ],
      ]
    );

    // Heading Typography
    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'heading_typography',
        'label' => esc_html__('Typography', 'sagefrog'),
        'separator' => 'after',
        'selector' => '{{WRAPPER}} .sf-content-block-richtext__heading',
      ]
    );

    // Heading Spacing
    $this->add_responsive_control(
      'heading_spacing',
      [
        'label' => esc_html__('Spacing', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['rem', 'px', '%', 'em', 'custom'],
        'range' => [
          'rem' => [
            'min' => 0,
            'max' => 10,
            'step' => 1,
          ],
          'px' => [
            'min' => 0,
            'max' => 100,
            'step' => 5,
          ],
          '%' => [
            'min' => 0,
            'max' => 100,
          ],
        ],
        'default' => [
          'unit' => 'rem',
          'size' => .6,
        ],
        'separator' => 'after',
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__heading:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    // Description Color
    $this->add_control(
      'description_color',
      [
        'label' => esc_html__('Text Color', 'textdomain'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__description' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sf-content-block-richtext__description p' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sf-content-block-richtext__description ul li' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sf-content-block-richtext__description ol li' => 'color: {{VALUE}}',
          '{{WRAPPER}} .sf-content-block-richtext__description span' => 'color: {{VALUE}}',
        ],
      ]
    );

    // Description Heading
    $this->add_control(
      'description_heading',
      [
        'label' => esc_html__('Description', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::HEADING,
      ]
    );

    // Description Typography
    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'description_typography',
        'label' => esc_html__('Typography', 'sagefrog'),
        'separator' => 'after',
        'selector' => '{{WRAPPER}} .sf-content-block-richtext__description',
      ]
    );

    // Description Spacing
    $this->add_responsive_control(
      'description_spacing',
      [
        'label' => esc_html__('Spacing', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['rem', 'px', '%', 'em', 'custom'],
        'range' => [
          'rem' => [
            'min' => 0,
            'max' => 10,
            'step' => 1,
          ],
          'px' => [
            'min' => 0,
            'max' => 100,
            'step' => 5,
          ],
        ],
        'default' => [
          'unit' => 'rem',
          'size' => 1,
        ],
        'selectors' => [
          '{{WRAPPER}} .sf-content-block-richtext__description:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    // End Style Section - Content
    $this->end_controls_section();

    // Start Style Section - Button
    $this->start_controls_section(
      'style_section',
      [
        'label' => esc_html__('Button', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

    // Button Spacing
    // $this->add_responsive_control(
    //   'button_spacing',
    //   [
    //     'label' => esc_html__('Spacing', 'sagefrog'),
    //     'type' => \Elementor\Controls_Manager::SLIDER,
    //     'size_units' => ['px', '%', 'em', 'rem', 'custom'],
    //     'range' => [
    //       'px' => [
    //         'min' => 0,
    //         'max' => 100,
    //         'step' => 5,
    //       ],
    //       '%' => [
    //         'min' => 0,
    //         'max' => 100,
    //       ],
    //     ],
    //     'default' => [
    //       'unit' => 'rem',
    //       'size' => 6,
    //     ],
    //     'selectors' => [
    //       '{{WRAPPER}} .sf-e-button' => 'margin-top: {{SIZE}}{{UNIT}};',
    //     ],
    //   ]
    // );

    // Button Typography
    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'button_typography',
        'label' => esc_html__('Typography', 'sagefrog'),
        'separator' => 'after',
        'selector' => '{{WRAPPER}} .sf-content-block-richtext .sf-e-button span',
      ]
    );

    // Arrow Size
    $this->add_responsive_control(
      'arrow_size',
      [
        'label' => esc_html__('Arrow Size', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SLIDER,
        'size_units' => ['px'],
        'range' => [
          'px' => [
            'min' => 0,
            'max' => 100,
            'step' => 5,
          ],
        ],
        // 'devices' => ['desktop', 'tablet', 'mobile'],
        'default' => [
          'unit' => 'px',
          'size' => 18,
        ],
        'mobile_default' => [
          'size' => 14,
          'unit' => 'px',
        ],
        'separator' => 'after',
        'selectors' => [
          '{{WRAPPER}} .sf-e-button svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    // Arrow Spacing
    $this->add_responsive_control(
      'arrow_space_between',
      [
        'type' => \Elementor\Controls_Manager::SLIDER,
        'label' => esc_html__('Arrow Spacing', 'sagefrog'),
        'range' => [
          'px' => [
            'min' => 0,
            'max' => 50,
          ],
        ],
        'default' => [
          'size' => 10,
          'unit' => 'px',
        ],
        'selectors' => [
          '{{WRAPPER}} .sf-e-button>svg._arrow_right' => 'margin-left: {{SIZE}}{{UNIT}};',
        ],
      ]
    );

    // Button Style Section
    $this->start_controls_tabs(
      'style_tabs'
    );

    // Button Style Normal Tab
    $this->start_controls_tab(
      'style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sagefrog'),
      ]
    );

    // Button Text Color
    $this->add_control(
      'button_text_color',
      [
        'label' => esc_html__('Text Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-e-button span' => 'color: {{VALUE}}',
        ],
      ]
    );

    // Button Arrow Color
    $this->add_control(
      'arrow_color',
      [
        'label' => esc_html__('Arrow Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-e-button svg path' => 'fill: {{VALUE}}',
        ],
      ]
    );

    // End Button Style Normal Tab
    $this->end_controls_tab();

    // Button Style Hover Tab
    $this->start_controls_tab(
      'style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sagefrog'),
      ]
    );

    // Button Text Color Hover
    $this->add_control(
      'button_text_color_hover',
      [
        'label' => esc_html__('Text Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-e-button:hover span' => 'color: {{VALUE}}',
        ],
      ]
    );

    // Button Arrow Color Hover
    $this->add_control(
      'arrow_color_hover',
      [
        'label' => esc_html__('Arrow Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-e-button:hover svg path' => 'fill: {{VALUE}}',
        ],
      ]
    );

    // End Button Style Hover Tab
    $this->end_controls_tab();

    // End Button Style Tabs
    $this->end_controls_tabs();

    // ends style section
    $this->end_controls_section();
  }

  protected function render()
  {
    $settings = $this->get_settings_for_display();

    $arrow = '<svg class="_arrow_right" viewBox="0 0 448 512" shape-rendering="geometricPrecision" text-rendering="geometricPrecision"><path d="m438.619 278.6-160 160c-6.2 6.3-14.4 9.4-22.6 9.4s-16.38-3.125-22.62-9.375c-12.5-12.5-12.5-32.75 0-45.25L338.819 288h-306.8C14.349 288 .02 273.7.02 256s14.329-32 31.999-32h306.8l-105.4-105.4c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0l160 160c12.45 12.55 12.45 32.75-.05 45.25Z"/></svg>';

    $eyebrow_tag = $settings['eyebrow_tag'];
    $heading_tag = $settings['heading_tag'];
    //$description_tag = $settings['description_tag'];
    $eyebrow_text = $settings['eyebrow_text'];
    $heading_text = $settings['heading_text'];
    $description_text = $settings['description_text'];
    $button_type = $settings['button_type'];
    $button_link = $settings['button_link'];
    $button_text = $settings['button_text'];
    $text_color = $settings['text_color'];
    $icon_boxes = $settings['icon_boxes'];
?>

    <div class="sf-content-block-richtext text-color-<?php echo $text_color; ?>">

      <?php if (!empty($eyebrow_text)) : ?>
        <<?php echo $eyebrow_tag; ?> class="sf-content-block-richtext__eyebrow">
          <?php echo $eyebrow_text; ?>
        </<?php echo $eyebrow_tag; ?>>
      <?php endif; ?>
      <?php if (!empty($heading_text)) : ?>
        <<?php echo $heading_tag; ?> class="sf-content-block-richtext__heading">
          <?php echo $heading_text; ?>
        </<?php echo $heading_tag; ?>>
      <?php endif; ?>


      <?php if (!empty($description_text)) : ?>
        <div class="sf-content-block-richtext__description">
          <?php echo $description_text; ?>
        </div>
      <?php endif; ?>

      <!-- Start Repeater Icon Boxes -->
      <?php if (!empty($icon_boxes)) : ?>
        <div class="list-item__icon-boxes">
          <?php foreach ($icon_boxes as $icon_box) : ?>
            <div class="list-item__icon-box">
              <?php if (! empty($icon_box['icon'])) : ?>
                <div class="list-item__icon-box-icon">
                  <?php \Elementor\Icons_Manager::render_icon($icon_box['icon'], ['aria-hidden' => 'true']); ?>
                </div>
              <?php endif; ?>

              <?php if (! empty($icon_box['title'])) : ?>
                <div class="list-item__icon-box-content">
                  <div class="list-item__icon-box-title">
                    <?php echo $icon_box['title']; ?>
                  </div>
                <?php endif; ?>

                <?php if (! empty($icon_box['description'])) : ?>
                  <div class="list-item__icon-box-description">
                    <?php echo $icon_box['description']; ?>
                  </div>
                <?php endif; ?>
                </div><!-- .list-item__content -->

            </div><!-- .list-item__icon-box -->
          <?php endforeach; ?>
        </div><!-- .list-item__icon-boxes -->
      <?php endif; ?>

      <?php 
      //if a button link exists, run a switch case looking for the type of styles to apply and assign it to a variable
      if (!empty($button_link['url'])):
        switch($button_type) {
          case 'blue_text_blue_arrow':
            $button_class = 'btn-color-blue';
            break;
          case 'off_white_text_green_arrow':
            $button_class = 'btn-color-off-white';
            break;
          case 'white_text_green_arrow':
            $button_class = 'btn-color-white';
            break;
          case 'white_text_white_arrow':
            $button_class = 'btn-color-all-white';
            break;
          case 'outline_green_text_white':
            $button_class = 'btn-outline-green btn-color-all-white';
            break;
          case 'grey_text_green_arrow':
          default:  
            $button_class = 'btn-color-default';
            break;
        }
        //once style is determined, render the button
        ?>
        <a 
          href="<?php echo $button_link['url']; ?>" 
          class="sf-e-button button button-default <?= $button_class ?>" 
          target="<?php echo $button_link['is_external'] ? '_blank' : '_self'; ?>">
            <span><?php echo $button_text; ?></span>
            <?php echo $arrow; ?>
        </a>
      <?php endif; ?>
    </div>
<?php

    //end render
  }
  //end class
}
?>