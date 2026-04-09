<?php

/**
 * Elementor Resources Cards Grid Widget.
 *
 * @package   sf-hello
 * @author    sagefrog
 * @since     1.0.0
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class SF_ResourcesCardsGrid_Widget extends \Elementor\Widget_Base
{
  /**
   * Get widget name.
   */
  public function get_name()
  {
    return 'resources_cards_grid';
  }

  /**
   * Get widget title.
   */
  public function get_title()
  {
    return __('SF Resources Cards Grid', 'sagefrog');
  }

  /**
   * Get widget icon.
   */
  public function get_icon()
  {
    return 'eicon-posts-grid';
  }

  /**
   * Get widget categories.
   */
  public function get_categories()
  {
    return ['general'];
  }

  /**
   * Get widget keywords.
   */
  public function get_keywords(): array
  {
    return ['resources-cards', 'slider'];
  }

  /**
   * Register widget controls.
   */
  protected function register_controls()
  {
    // Content Tab
    $this->start_controls_section(
      'content_section',
      [
        'label' => __('Content', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    $this->add_control(
      'title',
      [
        'label' => __('Title', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('Widget Title', 'sagefrog'),
      ]
    );

    $this->end_controls_section();

    // Style Tab
    $this->start_controls_section(
      'style_section',
      [
        'label' => __('Style', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'title_color',
      [
        'label' => __('Title Color', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .sf-resources-cards-grid__title' => 'color: {{VALUE}}',
        ],
      ]
    );

    $this->end_controls_section();
  }

  /**
   * Render widget output on the frontend.
   */
  protected function render()
  {
    $settings = $this->get_settings_for_display();
    ?>
    <div class="sf-resources-cards-grid">
      <h2 class="sf-resources-cards-grid__title"><?php echo esc_html($settings['title']); ?></h2>
    </div>
    <?php
  }
}
