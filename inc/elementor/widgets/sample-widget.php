<?php
class SF_Sample_Widget extends \Elementor\Widget_Base
{

  public function get_name()
  {
    return 'sample_widget';
  }

  public function get_title()
  {
    return __('SF Sample Widget', 'sagefrog');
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
    return ['sf', 'sample'];
  }

  protected function register_controls()
  {

    // [TAB] - Content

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

      // Heading
      $this->add_control(
        'sample_heading',
        [
          'label' => esc_html__('Sample Heading', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::HEADING,
        ]
      );

      // Sample Text
      $this->add_control(
        'sample_text',
        [
          'label' => esc_html__('Text', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::TEXT,
          'default' => esc_html__('Sample Text', 'sagefrog'),
        ],
      );

      // HTML Tag
      $this->add_control(
        'html_tag',
        [
          'label' => esc_html__('HTML Tag', 'sagefrog'),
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

      // Another Heading
      $this->add_control(
        'another_sample_heading',
        [
          'label' => esc_html__('Another Sample Heading', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::HEADING,
        ]
      );

      // Another Sample Text
      $this->add_control(
        'another_sample_text',
        [
          'label' => esc_html__('Text', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::TEXT,
          'default' => esc_html__('Another Sample Text', 'sagefrog'),
        ],
      );

      // Another HTML Tag
      $this->add_control(
        'another_html_tag',
        [
          'label' => esc_html__('HTML Tag', 'sagefrog'),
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
          //'separator' => 'after',
        ]
      );

    // End Section - Content
    $this->end_controls_section();

    // Start Section - Items
    $this->start_controls_section(
      'items_section',
      [
        'label' => esc_html__('Items', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

      // Repeater - Outer Repeater Ul > Li List
      $this->add_control(
        'list_items',
        [
          'label' => esc_html__('Repeater List', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::REPEATER,
          'fields' => [
            [
              'name' => 'list_title',
              'label' => esc_html__('Title', 'sagefrog'),
              'type' => \Elementor\Controls_Manager::TEXT,
              'default' => esc_html__('List Title', 'sagefrog'),
              'label_block' => true,
            ],
            [
              'name' => 'list_content',
              'label' => esc_html__('Description', 'sagefrog'),
              'type' => \Elementor\Controls_Manager::WYSIWYG,
              'placeholder' => esc_html__('Type your description here', 'sagefrog'),
              'default' => esc_html__('Type your description here', 'sagefrog'),
            ],
            [
              'name' => 'list_image',
              'label' => esc_html__('Choose Image', 'sagefrog'),
              'type' => \Elementor\Controls_Manager::MEDIA,
              'default' => [
                'url' => \Elementor\Utils::get_placeholder_image_src(),
              ],
            ],
          ],
          'default' => [
            [
              'list_title' => esc_html__('Title #1', 'sagefrog'),
              'list_content' => esc_html__('Type your description here.', 'sagefrog'),
            ],
            [
              'list_title' => esc_html__('Title #2', 'sagefrog'),
              'list_content' => esc_html__('Type your description here.', 'sagefrog'),
            ],
          ],
          'title_field' => '{{{ list_title }}}',
        ]
      );

    // End Section - Items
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
          'default' => [
            [
              'title' => esc_html__('Icon Box Title #1', 'sagefrog'),
              'description' => esc_html__('Item content. Click the edit button to change this text.', 'sagefrog'),
            ],
            [
              'title' => esc_html__('Icon Box Title #2', 'sagefrog'),
              'description' => esc_html__('Item content. Click the edit button to change this text.', 'sagefrog'),
            ],
          ],
          'title_field' => '{{{ title }}}',
        ]
      );

    // End Section - Icon Boxes
    $this->end_controls_section();

    // [TAB] - Style

    // Start Style Section - Widget settings
    $this->start_controls_section(
      'widget_style_section',
      [
        'label' => esc_html__('Widget Styles', 'sagefrog'),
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
          //   '{{WRAPPER}}  => 'color: {{VALUE}};',

          // ],
        ]
      );

      // Widget Alignment
      $this->add_responsive_control(
        'text_align',
        [
          'label' => esc_html__('Alignment', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::CHOOSE,
          'options' => [
            'flex-start' => [
              'title' => esc_html__('Left', 'sagefrog'),
              'icon' => 'eicon-text-align-left',
            ],
            'center' => [
              'title' => esc_html__('Center', 'sagefrog'),
              'icon' => 'eicon-text-align-center',
            ],
            'flex-end' => [
              'title' => esc_html__('Right', 'sagefrog'),
              'icon' => 'eicon-text-align-right',
            ],
          ],
          'default' => 'flex-start',
          'toggle' => true,
          'selectors' => [
            '{{WRAPPER}} .sf-sample-widget' => 'align-items: {{VALUE}};',
          ],
        ]
      );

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

      // Heading - Sample Text
      $this->add_control(
        'sample_heading',
        [
          'label' => esc_html__('Sample Text', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::HEADING,
        ]
      );

      // Sample Text Typography
      $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
          'name' => 'sample_text_typography',
          'label' => esc_html__('Typography', 'sagefrog'),
          'separator' => 'after',
          'selector' => '{{WRAPPER}} .list-item__title',
        ]
      );

      // Sample Text Spacing
      $this->add_responsive_control(
        'sample_text_spacing',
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
            '{{WRAPPER}} .list-item__title' => 'margin-top: {{SIZE}}{{UNIT}};',
          ],
        ]
      );

      // Heading - Another Sample Text
      $this->add_control(
        'another_sample_heading',
        [
          'label' => esc_html__('Another Sample Text', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::HEADING,
        ]
      );

      // Another Sample Text Typography
      $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
          'name' => 'another_sample_text_typography',
          'label' => esc_html__('Typography', 'sagefrog'),
          'separator' => 'after',
          'selector' => '{{WRAPPER}} .sf-content-block__eyebrow',
        ]
      );

      // Sample Text Spacing
      $this->add_responsive_control(
        'another_sample_text_spacing',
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
        ]
      );

    // End Style Section - Content
    $this->end_controls_section();

    // Start Style Section - Colors
    $this->start_controls_section(
      'colors_style_section',
      [
        'label' => esc_html__('Colors', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

      // Sample Text Color
      $this->add_control(
        'sample_text_color',
        [
          'label' => esc_html__('Sample Text Color', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::COLOR,
          'selectors' => [
            '{{WRAPPER}} .list-item__title' => 'color: {{VALUE}}',
          ],
        ]
      );

      // Another Text Color
      $this->add_control(
        'another_sample_text_color',
        [
          'label' => esc_html__('Another Sample Text Color', 'sagefrog'),
          'type' => \Elementor\Controls_Manager::COLOR,
          // 'selectors' => [
          //   '{{WRAPPER}} .sf-sample-widget__text' => 'color: {{VALUE}}',
          // ],
        ]
      );

    // ends style section
    $this->end_controls_section();

  //end register controls
  }

  protected function render()
  {
    $settings = $this->get_settings_for_display();

    $sample_html_tag = $settings['html_tag'];
    $sample_text = $settings['sample_text'];
    $list_items = $settings['list_items'];
    $icon_boxes = $settings['icon_boxes'];
?>

    <div class="sf-sample-widget">
      <?php if (!empty($sample_text)) : ?>
        <<?php echo $sample_html_tag; ?> class="sf-sample-widget__text">
          <?php echo $sample_text; ?>
        </<?php echo $sample_html_tag; ?>>
      <?php endif; ?>

      <!-- Start Repeater List -->
      <?php if (!empty($list_items)) : ?>
        <ul class="sf-sample-widget__list">
          <?php foreach ($list_items as $item) : ?>
            <li class="sf-sample-widget__list-item">
              <?php if (! empty($item['list_image'])) : ?>
                <div class="list-item__image">
                  <img src="<?php echo $item['list_image']['url']; ?>" alt="<?php echo $item['list_title']; ?>">
                </div>
              <?php endif; ?>

              <div class="list-item__content">
                <?php if (! empty($item['list_title'])) : ?>
                  <div class="list-item__title">
                    <?php echo $item['list_title']; ?>
                  </div>
                <?php endif; ?>

                <?php if (! empty($item['list_content'])) : ?>
                  <div class="list-item__content">
                    <?php echo $item['list_content']; ?>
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

              </div><!-- .list-item__content -->

            </li><!-- .sf-sample-widget__list-item -->
          <?php endforeach; ?>
        </ul><!-- .sf-sample-widget__list -->
      <?php endif; ?>


    </div><!-- .sf-sample-widget -->

    <style>
      /* Sample Widget Styles */
      .sf-sample-widget {
        background-color: #f0f0f0;
        padding: 20px;
      }

      .sf-sample-widget__list {
        display: flex;
        flex-direction: column;
        gap: 20px;
      }

      .sf-sample-widget__list-item {
        display: flex;
        flex-direction: row;
        gap: 20px;
      }

      .list-item__image {
        width: 50%;
        height: 50%;
        object-fit: cover;
      }

      .list-item__icon-boxes {
        display: flex;
        flex-direction: row;
        gap: 20px;
        margin-top: 50px;
      }

      .list-item__icon-box {
        display: flex;
        flex-direction: column;
        gap: 10px;
      }

      .list-item__icon-box-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
      }
    </style>
<?php

    //end render
  }
  //end class
}
