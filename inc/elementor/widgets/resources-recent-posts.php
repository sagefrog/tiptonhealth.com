<?php

if (! defined('ABSPATH')) {
  exit;
}

class SF_Resources_Recent_Posts_Widget extends \Elementor\Widget_Base
{
  public function get_name()
  {
    return 'sf_resources_recent_posts';
  }

  public function get_title()
  {
    return __('SF Resources Recent Posts', 'sagefrog');
  }

  public function get_icon()
  {
    return 'eicon-posts-grid';
  }

  public function get_categories()
  {
    return ['general'];
  }

  public function get_keywords(): array
  {
    return ['resources', 'recent', 'posts'];
  }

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
      'display_layout',
      [
        'label' => __('Display', 'sagefrog'),
        'type' => \Elementor\Controls_Manager::SELECT,
        'default' => 'rows',
        'options' => [
          'rows' => __('Rows', 'sagefrog'),
          'sidebar' => __('Sidebar', 'sagefrog'),
        ],
      ]
    );

    $this->end_controls_section();
  }

  protected function render()
  {
    $settings = $this->get_settings_for_display();
    $layout = $settings['display_layout'] ?? 'rows';

    $query = new \WP_Query([
      'post_type' => 'sf_resources',
      'post_status' => 'publish',
      'posts_per_page' => 3,
      'orderby' => 'date',
      'order' => 'DESC',
      'ignore_sticky_posts' => true,
      'no_found_rows' => true,
    ]);
    ?>

    <!-- NEW ROOT CLASS (NO SHARED STYLES) -->
    <div class="sf-recent-posts sf-recent-posts--<?php echo esc_attr($layout); ?>">

      <?php if ($query->have_posts()) : ?>
        <div class="sf-recent-posts__items">

          <?php while ($query->have_posts()) : $query->the_post(); ?>

            <?php
            $id = get_the_ID();

            $image = get_the_post_thumbnail_url($id, 'large');
            $excerpt = get_field('resource_excerpt', $id);

            $terms = get_the_terms($id, 'sf_resource_types');
            $type = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->name : '';
            $slug = (!is_wp_error($terms) && !empty($terms)) ? $terms[0]->slug : '';

            $button_text = 'View';

            if (in_array($slug, ['blog', 'news'], true)) {
              $button_text = 'Read';
            } elseif ($slug === 'webinar') {
              $button_text = 'Watch';
            }
            ?>

            <article class="sf-recent-posts__item">

              <a href="<?php echo esc_url(get_permalink()); ?>" class="sf-recent-posts__link">

                <?php if ($image) : ?>
                  <div class="sf-recent-posts__image">
                    <img src="<?php echo esc_url($image); ?>" alt="<?php the_title_attribute(); ?>">
                  </div>
                <?php endif; ?>

                <?php if ($type) : ?>
                  <div class="sf-recent-posts__type">
                    <?php echo esc_html($type); ?>
                  </div>
                <?php endif; ?>

                <h3 class="sf-recent-posts__title">
                  <?php the_title(); ?>
                </h3>

                <?php if ($layout !== 'sidebar' && $excerpt) : ?>
                  <p class="sf-recent-posts__excerpt">
                    <?php echo esc_html($excerpt); ?>
                  </p>
                <?php endif; ?>

                <span class="sf-recent-posts__button">
                  <?php echo esc_html($button_text); ?>
                </span>
              </a>

            </article>

          <?php endwhile; ?>

        </div>
      <?php else : ?>
        <p class="sf-recent-posts__empty">
          <?php esc_html_e('No resources found.', 'sagefrog'); ?>
        </p>
      <?php endif; ?>

      <?php wp_reset_postdata(); ?>

    </div>

    <?php
  }
}