<?php
class SF_Buttons_Widget extends \Elementor\Widget_Base
{

  public function get_name()
  {
    return 'buttons_widget';
  }

  public function get_title()
  {
    return __('SF Buttons', 'sagefrog');
  }

  public function get_icon()
  {
    return 'eicon-slider-push';
  }

  public function get_categories()
  {
    return ['general'];
  }

  public function get_keywords(): array
  {
    return ['sf', 'button', 'buttons'];
  }

  private function get_case_studies()
  {
    $case_studies = get_posts([
      'post_type' => 'case-study',
      'posts_per_page' => -1,
    ]);

    $options = [];
    foreach ($case_studies as $case_study) {
      $options[$case_study->ID] = $case_study->post_title;
    }

    return $options;
  }

  protected function register_controls()
  {
    // [TAB] Start Content Tab

    // Start Section - Button
    $this->start_controls_section(
      'button_section',
      [
        'label' => esc_html__('Button', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    $this->add_control(
      'button_type',
      [
        'label' => esc_html__('Button Type', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'blue_text_green_arrow',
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

    $this->add_control(
      'button_text',
      [
        'label' => esc_html__('Button Text', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => esc_html__('Button Text', 'sagefrog'),
      ],
    );

    $this->add_control(
      'button_link',
      [
        'label' => esc_html__('Button Link', 'sagefrog'),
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

    $this->start_controls_section(
      'style_section',
      [
        'label' => esc_html__('Button', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'custom_style_notice',
      [
        'type' => \Elementor\Controls_Manager::ALERT,
        'alert_type' => 'warning',
        'dismissible' => false,
        'heading' => esc_html__('Custom Style Notice', 'sagefrog'),
        'content' => esc_html__('Editing typography could change branding guidelines.', 'sagefrog'),
      ]
    );

    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'button_typography',
        'label' => esc_html__('Typography', 'sagefrog'),
        'separator' => 'after',
        'selector' => '{{WRAPPER}} .sf-e-button span',
      ]
    );

    $this->start_controls_tabs(
      'style_tabs'
    );

    $this->start_controls_tab(
      'style_normal_tab',
      [
        'label' => esc_html__('Normal', 'sagefrog'),
      ]
    );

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

    $this->end_controls_tab();

    $this->start_controls_tab(
      'style_hover_tab',
      [
        'label' => esc_html__('Hover', 'sagefrog'),
      ]
    );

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

    $this->end_controls_tab();

    $this->end_controls_tabs();

    // ends style section
    $this->end_controls_section();
  }

  protected function render()
  {
    $settings = $this->get_settings_for_display();

    $arrow = '<svg class="_arrow_right" viewBox="0 0 448 512" width="18" height="21" shape-rendering="geometricPrecision" text-rendering="geometricPrecision"><path d="m438.619 278.6-160 160c-6.2 6.3-14.4 9.4-22.6 9.4s-16.38-3.125-22.62-9.375c-12.5-12.5-12.5-32.75 0-45.25L338.819 288h-306.8C14.349 288 .02 273.7.02 256s14.329-32 31.999-32h306.8l-105.4-105.4c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0l160 160c12.45 12.55 12.45 32.75-.05 45.25Z"/></svg>';

    ?>

    <?php if (($settings['button_type'] == 'grey_text_green_arrow') && !empty($settings['button_link']['url'])) : ?>
      <a href="<?php echo $settings['button_link']['url']; ?>" class="sf-e-button button button-default btn-color-default" target="<?php echo $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?php echo $settings['button_text']; ?></span>
        <?php echo $arrow; ?>
      </a>

    <?php elseif (($settings['button_type'] == 'blue_text_blue_arrow') && !empty($settings['button_link']['url'])) : ?>
      <a href="<?php echo $settings['button_link']['url']; ?>" class="sf-e-button button button-default btn-color-blue" target="<?php echo $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?php echo $settings['button_text']; ?></span>
        <?php echo $arrow; ?>
      </a>

    <?php elseif (($settings['button_type'] == 'off_white_text_green_arrow') && !empty($settings['button_link']['url'])) : ?>
      <a href="<?php echo $settings['button_link']['url']; ?>" class="sf-e-button button button-default btn-color-off-white" target="<?php echo $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?php echo $settings['button_text']; ?></span>
        <?php echo $arrow; ?>
      </a>

    <?php elseif (($settings['button_type'] == 'white_text_green_arrow') && !empty($settings['button_link']['url'])) : ?>
      <a href="<?php echo $settings['button_link']['url']; ?>" class="sf-e-button button button-default btn-color-white" target="<?php echo $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?php echo $settings['button_text']; ?></span>
        <?php echo $arrow; ?>
      </a>

    <?php elseif (($settings['button_type'] == 'white_text_white_arrow') && !empty($settings['button_link']['url'])) : ?>
      <a href="<?php echo $settings['button_link']['url']; ?>" class="sf-e-button button button-default btn-color-all-white" target="<?php echo $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?php echo $settings['button_text']; ?></span>
        <?php echo $arrow; ?>
      </a>
      <?php elseif (($settings['button_type'] == 'outline_green_text_white') && !empty($settings['button_link']['url'])) : ?>
      <a 
        href="<?= $settings['button_link']['url']; ?>" 
        class="sf-e-button button btn-outline-green button-default btn-color-all-white" 
        target="<?= $settings['button_link']['is_external'] ? '_blank' : '_self'; ?>">
        <span><?= $settings['button_text']; ?></span>
        <?= $arrow; ?>
      </a>
    <?php endif; ?>
<?php

    //end render
  }
  //end class
}
