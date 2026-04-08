<?php

/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

define('SF_HELLO_VERSION', '1.0.0');

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function sf_hello_scripts_styles()
{
  wp_enqueue_style(
    'sf-hello-style',
    get_stylesheet_directory_uri() . '/style.css',
    [
      'hello-elementor-theme-style',
    ],
    SF_HELLO_VERSION
  );
}
add_action('wp_enqueue_scripts', 'sf_hello_scripts_styles', 20);

/**
 * Vite asset loading (dev HMR + production manifest).
 */
include_once get_stylesheet_directory() . '/inc/vite.php';

/**
 * Register Elementor Widgets
 *
 * @package   sf-hello
 * @author    sagefrog
 * @since     1.0.0
 */
include_once get_stylesheet_directory() . '/inc/elementor/init.php';

/**
 * Custom Theme Functions
 *
 * @package   sf-hello
 * @author    sagefrog
 * @since     1.0.0
 */
include_once get_stylesheet_directory() . '/inc/custom.php';