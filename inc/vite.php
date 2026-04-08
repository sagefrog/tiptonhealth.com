<?php

/**
 * Vite asset loading for development and production.
 *
 * In dev mode: Vite writes a "hot" file to dist/hot containing the dev server URL.
 * When this file exists, we inject Vite's HMR client and entry point as modules.
 *
 * In production: We read the manifest.json to get the hashed file names.
 *
 * @package   sf-hello
 * @author    sagefrog
 * @since     1.0.0
 */

if (! defined('ABSPATH')) {
  exit;
}

/**
 * Enqueue Vite assets (dev or production).
 *
 * @return void
 */
function sf_hello_vite_assets() {
  $hot_file = get_theme_file_path('dist/hot');

  if (file_exists($hot_file)) {
    // Dev mode: read dev server URL from hot file
    $dev_url = trim(file_get_contents($hot_file));

    // Inject Vite client for HMR
    add_action('wp_head', function() use ($dev_url) {
      echo '<script type="module" src="' . esc_url($dev_url . '/@vite/client') . '"></script>' . "\n";
      echo '<script type="module" src="' . esc_url($dev_url . '/src/scripts/main.ts') . '"></script>' . "\n";
    });
  } else {
    // Production mode: use manifest
    $manifest_path = get_theme_file_path('dist/.vite/manifest.json');

    if (file_exists($manifest_path)) {
      $manifest = json_decode(file_get_contents($manifest_path), true);

      if (isset($manifest['src/scripts/main.ts'])) {
        $entry = $manifest['src/scripts/main.ts'];

        // Enqueue JS with module type
        wp_enqueue_script('sf-hello-js', get_theme_file_uri('dist/' . $entry['file']), [], null, true);

        // Enqueue CSS files
        if (isset($entry['css'])) {
          foreach ($entry['css'] as $i => $css_file) {
            wp_enqueue_style('sf-hello-css-' . $i, get_theme_file_uri('dist/' . $css_file), [], null);
          }
        }
      }
    }
  }
}
add_action('wp_enqueue_scripts', 'sf_hello_vite_assets', 20);

/**
 * Add type="module" to Vite script tags in production.
 *
 * @param string $tag    The script tag HTML.
 * @param string $handle The script handle.
 * @param string $src    The script source URL.
 * @return string Modified script tag.
 */
function sf_hello_script_type_module($tag, $handle, $src) {
  if ($handle === 'sf-hello-js') {
    return '<script type="module" src="' . esc_url($src) . '"></script>' . "\n";
  }
  return $tag;
}
add_filter('script_loader_tag', 'sf_hello_script_type_module', 10, 3);
