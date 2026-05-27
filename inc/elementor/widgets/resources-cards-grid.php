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
    $this->start_controls_section(
      'content_section',
      [
        'label' => __('Content', 'sagefrog'),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
      ]
    );

    $this->add_control(
      'resource_selection_mode',
      [
        'label' => __('Resources Source', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'recent',
        'options' => [
          'recent' => __('Most Recent', 'sagefrog'),
          'manual' => __('Manual Selection', 'sagefrog'),
        ],
      ]
    );

    $this->add_control(
      'manual_resource_ids',
      [
        'label' => __('Select Resources', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT2,
        'multiple' => true,
        'label_block' => true,
        'options' => $this->get_resource_options(),
        'condition' => [
          'resource_selection_mode' => 'manual',
        ],
      ]
    );

    $this->end_controls_section();
  }

  /**
   * Build options list for manual resource selection.
   */
  private function get_resource_options(): array
  {
    $resources = get_posts([
      'post_type' => 'resources',
      'post_status' => 'publish',
      'posts_per_page' => -1,
      'orderby' => 'date',
      'order' => 'DESC',
      'fields' => 'ids',
      'no_found_rows' => true,
    ]);

    $options = [];
    foreach ($resources as $resource_id) {
      $options[(string) $resource_id] = get_the_title($resource_id);
    }

    return $options;
  }

  /**
   * Render widget output on the frontend.
   */
  protected function render()
  {
    $settings = $this->get_settings_for_display();
    $selection_mode = $settings['resource_selection_mode'] ?? 'recent';

    $query_args = [
      'post_type' => 'sf_resources',
      'post_status' => 'publish',
      'posts_per_page' => 8,
      'no_found_rows' => true,
      'ignore_sticky_posts' => true,
    ];

    if ($selection_mode === 'manual') {
      $selected_ids = array_map('absint', $settings['manual_resource_ids'] ?? []);
      $selected_ids = array_values(array_filter($selected_ids));

      if (! empty($selected_ids)) {
        $selected_ids = array_slice($selected_ids, 0, 8);
        $query_args['post__in'] = $selected_ids;
        $query_args['orderby'] = 'post__in';
        $query_args['posts_per_page'] = count($selected_ids);
      } else {
        $query_args['post__in'] = [0];
      }
    } else {
      $query_args['orderby'] = 'date';
      $query_args['order'] = 'DESC';
    }

    $resources_query = new \WP_Query($query_args);
    ?>
    <div class="sf-resources-cards-grid">
      <?php if ($resources_query->have_posts()) : ?>
        <div class="sf-resources-cards-grid__items">
          <?php while ($resources_query->have_posts()) : $resources_query->the_post(); ?>
            <?php
            $featured_image_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
            $item_style = $featured_image_url
              ? sprintf('--resource-featured-image: url("%s");', esc_url($featured_image_url))
              : '--resource-featured-image: none;';
            ?>
            <article class="sf-resources-cards-grid__item" style="<?php echo esc_attr($item_style); ?>">
              <a
                class="sf-resources-cards-grid__item-permalink"
                href="<?php echo esc_url(get_permalink()); ?>"
                aria-label="<?php echo esc_attr(sprintf(__('View resource: %s', 'sagefrog'), get_the_title())); ?>"
              >
                <div class="sf-resources-cards-grid__item-top">
                  <?php
                  $resource_type_terms = get_the_terms(get_the_ID(), 'sf_resource_types');
                  $resource_type_slug = '';
                  $resource_link_text = __('View', 'sagefrog');

                  if (! is_wp_error($resource_type_terms) && ! empty($resource_type_terms)) :
                    $resource_type_slug = sanitize_title($resource_type_terms[0]->slug);
                  ?>
                    <div class="sf-resources-cards-grid__item-taxonomy"><?php echo esc_html($resource_type_terms[0]->name); ?></div>
                  <?php endif; ?>

                  <?php
                  if (in_array($resource_type_slug, ['blog', 'news'], true)) {
                    $resource_link_text = __('Read', 'sagefrog');
                  } elseif ($resource_type_slug === 'webinar') {
                    $resource_link_text = __('Watch', 'sagefrog');
                  }
                  ?>

                  <h3 class="sf-resources-cards-grid__item-title"><?php the_title(); ?></h3>
                  <span class="sf-resources-cards-grid__item-link"><?php echo esc_html($resource_link_text); ?></span>
                </div>
                <div class="sf-resources-cards-grid__item-bottom">
                  <?php if (has_post_thumbnail()) : ?>
                    <div class="sf-resources-cards-grid__item-thumbnail">
                      <?php the_post_thumbnail('large'); ?>
                    </div>
                  <?php endif; ?>
                </div>
              </a>
            </article>
          <?php endwhile; ?>
        </div>
        <div class="sf-resources-cards-grid__carousel-nav" aria-label="<?php esc_attr_e('Carousel navigation', 'sagefrog'); ?>">
          <button type="button" class="sf-resources-cards-grid__carousel-button sf-resources-cards-grid__carousel-button--prev" aria-label="<?php esc_attr_e('Previous slide', 'sagefrog'); ?>">
            <?php esc_html_e('Previous', 'sagefrog'); ?>
          </button>
          <button type="button" class="sf-resources-cards-grid__carousel-button sf-resources-cards-grid__carousel-button--next" aria-label="<?php esc_attr_e('Next slide', 'sagefrog'); ?>">
            <?php esc_html_e('Next', 'sagefrog'); ?>
          </button>
        </div>
      <?php else : ?>
        <p class="sf-resources-cards-grid__empty"><?php esc_html_e('No resources found.', 'sagefrog'); ?></p>
      <?php endif; ?>

      <?php wp_reset_postdata(); ?>
    </div>
    <?php
  }
}
