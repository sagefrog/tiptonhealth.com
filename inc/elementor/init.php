<?php

/**
 * Register Elementor widgets
 */

function register_sf_elementor_widgets($widgets_manager)
{
  // Require widget file
  require_once(__DIR__ . '/widgets/buttons.php');
  require_once(__DIR__ . '/widgets/sample-widget.php');
  require_once(__DIR__ . '/widgets/content-block-richtext.php');
  require_once(__DIR__ . '/widgets/resources-cards-grid.php');
   require_once(__DIR__ . '/widgets/resources-recent-posts.php');




  // Register widget
  $widgets_manager->register(new \SF_Buttons_Widget());
  $widgets_manager->register(new \SF_Sample_Widget());
  $widgets_manager->register(new \SF_Content_Block_Richtext_Widget());
  $widgets_manager->register(new \SF_ResourcesCardsGrid_Widget());
  $widgets_manager->register(new \SF_Resources_Recent_Posts_Widget());
}
add_action('elementor/widgets/register', 'register_sf_elementor_widgets');

/**
 * Register scripts and styles for Elementor test widgets.
 */
// function sf_elementor_widget_dependencies()
// {

//   /* Scripts */
//   wp_register_script('widget-name', plugins_url('assets/js/widget-name.js', __FILE__));

//   /* Styles */
//   wp_register_style('widget-name', plugins_url('assets/css/widget-name.css', __FILE__));
// }
// add_action('wp_enqueue_scripts', 'sf_elementor_widget_dependencies');
