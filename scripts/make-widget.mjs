#!/usr/bin/env node

import prompts from 'prompts';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const THEME_ROOT = path.resolve(__dirname, '..');

// Utility: Convert string to different case formats
const toPascalCase = (str) =>
  str
    .replace(/[^a-zA-Z0-9\s]/g, '')
    .split(/\s+/)
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
    .join('');

const toKebabCase = (str) =>
  str
    .replace(/[^a-zA-Z0-9\s]/g, '')
    .trim()
    .toLowerCase()
    .replace(/\s+/g, '-');

const toSnakeCase = (str) =>
  str
    .replace(/[^a-zA-Z0-9\s]/g, '')
    .trim()
    .toLowerCase()
    .replace(/\s+/g, '_');

const toCssClass = (str) => `sf-${toKebabCase(str)}`;

// Main scaffold function
async function scaffoldWidget() {
  console.log('\n🎨 Elementor Widget Scaffold\n');

  const questions = [
    {
      type: 'text',
      name: 'name',
      message: 'Widget name (e.g. "Hero Banner"):',
      validate: (value) => (value.trim() ? true : 'Widget name is required'),
    },
    {
      type: 'text',
      name: 'icon',
      message: 'Elementor icon class (see https://elementor.github.io/elementor-icons/):',
      initial: 'eicon-code-highlight',
    },
    {
      type: 'text',
      name: 'category',
      message: 'Widget category:',
      initial: 'general',
    },
    {
      type: 'text',
      name: 'keywords',
      message: 'Keywords (comma-separated):',
      initial: (prev, values) => `sf, ${toKebabCase(values.name)}`,
    },
    {
      type: 'confirm',
      name: 'includeScss',
      message: 'Create SCSS file?',
      initial: true,
    },
    {
      type: 'confirm',
      name: 'includeTs',
      message: 'Create TypeScript file?',
      initial: false,
    },
    {
      type: 'confirm',
      name: 'dryRun',
      message: 'Dry run (preview only, no files written)?',
      initial: false,
    },
  ];

  const response = await prompts(questions, {
    onCancel: () => {
      console.log('\n❌ Scaffold cancelled.\n');
      process.exit(0);
    },
  });

  const { name, icon, category, keywords, includeScss, includeTs, dryRun } = response;

  // Derive naming conventions
  const className = `SF_${toPascalCase(name)}_Widget`;
  const fileName = toKebabCase(name);
  const widgetSlug = toSnakeCase(name);
  const cssClass = toCssClass(name);
  const keywordArray = keywords.split(',').map((k) => k.trim());

  const phpPath = path.join(THEME_ROOT, 'inc/elementor/widgets', `${fileName}.php`);
  const scssPath = path.join(THEME_ROOT, 'src/styles/elementor/widgets', `_${fileName}.scss`);
  const tsPath = path.join(THEME_ROOT, 'src/scripts/widgets', `${fileName}.ts`);
  const initPath = path.join(THEME_ROOT, 'inc/elementor/init.php');
  const mainScssPath = path.join(THEME_ROOT, 'src/styles/main.scss');

  // Check if widget already exists
  if (fs.existsSync(phpPath)) {
    console.log(`\n⚠️  Widget already exists: ${phpPath}`);
    const { overwrite } = await prompts({
      type: 'confirm',
      name: 'overwrite',
      message: 'Overwrite existing files?',
      initial: false,
    });
    if (!overwrite) {
      console.log('\n❌ Scaffold cancelled.\n');
      process.exit(0);
    }
  }

  console.log('\n📦 Files to be created/updated:\n');
  console.log(`  ✓ ${path.relative(THEME_ROOT, phpPath)}`);
  if (includeScss) console.log(`  ✓ ${path.relative(THEME_ROOT, scssPath)}`);
  if (includeTs) console.log(`  ✓ ${path.relative(THEME_ROOT, tsPath)}`);
  console.log(`  ↻ ${path.relative(THEME_ROOT, initPath)}`);
  if (includeScss) console.log(`  ↻ ${path.relative(THEME_ROOT, mainScssPath)}`);

  console.log('\n📝 Generated names:\n');
  console.log(`  Class:     ${className}`);
  console.log(`  Slug:      ${widgetSlug}`);
  console.log(`  CSS class: ${cssClass}`);
  console.log(`  File:      ${fileName}.php`);

  if (dryRun) {
    console.log('\n🔍 Dry run mode — no files written.\n');
    return;
  }

  // Generate PHP widget class
  const phpContent = generatePhpWidget({
    className,
    widgetSlug,
    name,
    icon,
    category,
    keywordArray,
    cssClass,
  });

  // Generate SCSS partial
  const scssContent = generateScss(cssClass);

  // Generate TypeScript module
  const tsContent = generateTs(cssClass);

  // Write PHP file
  fs.writeFileSync(phpPath, phpContent);
  console.log(`\n✅ Created ${path.relative(THEME_ROOT, phpPath)}`);

  // Write SCSS file
  if (includeScss) {
    fs.writeFileSync(scssPath, scssContent);
    console.log(`✅ Created ${path.relative(THEME_ROOT, scssPath)}`);
  }

  // Write TypeScript file
  if (includeTs) {
    const tsDir = path.dirname(tsPath);
    if (!fs.existsSync(tsDir)) {
      fs.mkdirSync(tsDir, { recursive: true });
    }
    fs.writeFileSync(tsPath, tsContent);
    console.log(`✅ Created ${path.relative(THEME_ROOT, tsPath)}`);
  }

  // Update init.php
  updateInitPhp(initPath, fileName, className);
  console.log(`✅ Updated ${path.relative(THEME_ROOT, initPath)}`);

  // Update main.scss
  if (includeScss) {
    updateMainScss(mainScssPath, fileName);
    console.log(`✅ Updated ${path.relative(THEME_ROOT, mainScssPath)}`);
  }

  console.log('\n🎉 Widget scaffolded successfully!\n');
}

// Generate PHP widget class
function generatePhpWidget({ className, widgetSlug, name, icon, category, keywordArray, cssClass }) {
  const keywordsString = keywordArray.map((k) => `'${k}'`).join(', ');

  return `<?php

/**
 * Elementor ${name} Widget.
 *
 * @package   sf-hello
 * @author    sagefrog
 * @since     1.0.0
 */

if (! defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

class ${className} extends \\Elementor\\Widget_Base
{
  /**
   * Get widget name.
   */
  public function get_name()
  {
    return '${widgetSlug}';
  }

  /**
   * Get widget title.
   */
  public function get_title()
  {
    return __('SF ${name}', 'sagefrog');
  }

  /**
   * Get widget icon.
   */
  public function get_icon()
  {
    return '${icon}';
  }

  /**
   * Get widget categories.
   */
  public function get_categories()
  {
    return ['${category}'];
  }

  /**
   * Get widget keywords.
   */
  public function get_keywords(): array
  {
    return [${keywordsString}];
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
        'tab' => \\Elementor\\Controls_Manager::TAB_CONTENT,
      ]
    );

    $this->add_control(
      'title',
      [
        'label' => __('Title', 'sagefrog'),
        'type' => \\Elementor\\Controls_Manager::TEXT,
        'default' => __('Widget Title', 'sagefrog'),
      ]
    );

    $this->end_controls_section();

    // Style Tab
    $this->start_controls_section(
      'style_section',
      [
        'label' => __('Style', 'sagefrog'),
        'tab' => \\Elementor\\Controls_Manager::TAB_STYLE,
      ]
    );

    $this->add_control(
      'title_color',
      [
        'label' => __('Title Color', 'sagefrog'),
        'type' => \\Elementor\\Controls_Manager::COLOR,
        'selectors' => [
          '{{WRAPPER}} .${cssClass}__title' => 'color: {{VALUE}}',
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
    <div class="${cssClass}">
      <h2 class="${cssClass}__title"><?php echo esc_html($settings['title']); ?></h2>
    </div>
    <?php
  }
}
`;
}

// Generate SCSS partial
function generateScss(cssClass) {
  return `// ${cssClass} widget styles

.${cssClass} {
  // Widget container styles

  &__title {
    // Title styles
  }
}
`;
}

// Generate TypeScript module
function generateTs(cssClass) {
  return `/**
 * ${cssClass} widget JavaScript functionality
 */

export function init${cssClass.split('-').map((w) => w.charAt(0).toUpperCase() + w.slice(1)).join('')}() {
  const widgets = document.querySelectorAll('.${cssClass}');

  widgets.forEach((widget) => {
    // Widget initialization logic
    console.log('Widget initialized:', widget);
  });
}
`;
}

// Update inc/elementor/init.php
function updateInitPhp(initPath, fileName, className) {
  let content = fs.readFileSync(initPath, 'utf-8');

  const requireLine = `  require_once(__DIR__ . '/widgets/${fileName}.php');`;
  const registerLine = `  $widgets_manager->register(new \\${className}());`;

  // Find the last require_once line
  const requireMatch = content.match(/(  require_once\(__DIR__ \. '\/widgets\/.*\.php'\);)\n/g);
  if (requireMatch) {
    const lastRequire = requireMatch[requireMatch.length - 1];
    content = content.replace(lastRequire, `${lastRequire}${requireLine}\n`);
  }

  // Find the last register line
  const registerMatch = content.match(/(  \$widgets_manager->register\(new \\.*\);)\n/g);
  if (registerMatch) {
    const lastRegister = registerMatch[registerMatch.length - 1];
    content = content.replace(lastRegister, `${lastRegister}${registerLine}\n`);
  }

  fs.writeFileSync(initPath, content);
}

// Update src/styles/main.scss
function updateMainScss(mainScssPath, fileName) {
  let content = fs.readFileSync(mainScssPath, 'utf-8');

  const importLine = `@use 'elementor/widgets/${fileName}';`;

  // Check if import already exists
  if (content.includes(importLine)) {
    return;
  }

  // Find the last @use 'elementor/widgets/...' line and add after it
  const widgetUseMatch = content.match(/(@use 'elementor\/widgets\/[^']+';)\n/g);
  if (widgetUseMatch) {
    const lastUse = widgetUseMatch[widgetUseMatch.length - 1];
    content = content.replace(lastUse, `${lastUse}${importLine}\n`);
  } else {
    // If no widget imports exist, add after the last @use line
    const useMatch = content.match(/(@use '[^']+';)\n/g);
    if (useMatch) {
      const lastUse = useMatch[useMatch.length - 1];
      content = content.replace(lastUse, `${lastUse}\n// Widgets\n${importLine}\n`);
    } else {
      // Fallback: add at the top
      content = `${importLine}\n\n${content}`;
    }
  }

  fs.writeFileSync(mainScssPath, content);
}

// Run the scaffold
scaffoldWidget().catch((err) => {
  console.error('\n❌ Error:', err.message);
  process.exit(1);
});
