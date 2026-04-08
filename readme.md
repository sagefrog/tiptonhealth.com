# SF Hello Theme

A child theme of [Hello Elementor](https://wordpress.org/themes/hello-elementor/) built with **Vite**, **TypeScript**, and **SCSS**.

---

## Getting Started

### Prerequisites

- [Node.js](https://nodejs.org/) (v20+)
- [Yarn](https://yarnpkg.com/) (v1)
- [LocalWP](https://localwp.com/) (or any local WordPress environment)

### Installation

```bash
yarn
```

### Environment Setup

Copy the example environment file and set your local WordPress URL:

```bash
cp .env.example .env
```

Then edit `.env` to match your LocalWP site:

```
WP_URL=https://sf-elementor.local
```

> **Note:** The `.env` file is gitignored — each developer sets their own URL.

---

## Development

Start the Vite dev server:

```bash
yarn dev
```

Then visit your LocalWP site (e.g. `https://sf-elementor.local/`) in your browser.

| Change type | Behaviour                          |
| ----------- | ---------------------------------- |
| SCSS / TS   | Hot update — no page reload needed |
| PHP         | Automatic full page reload         |

When you stop the dev server (`Ctrl+C`), the theme automatically falls back to production assets.

### How It Works

When `yarn dev` runs, Vite writes a `dist/hot` file. The theme's `functions.php` checks for this file:

- **File exists** → dev mode: assets are served from `http://localhost:5173` with HMR
- **File missing** → production mode: hashed assets are loaded from `dist/` via the Vite manifest

---

## Production Build

```bash
yarn build
```

Outputs hashed, minified files to `dist/` with a `.vite/manifest.json` for cache-busting.

---

## Project Structure

### Source Files

```
src/
├── scripts/
│   ├── main.ts          ← JS/TS entry point
│   └── modules/         ← TypeScript modules
├── styles/
│   ├── main.scss        ← SCSS entry point (SMACSS organization)
│   ├── abstracts/       ← Variables, functions, mixins
│   ├── base/            ← Reset, typography, global elements
│   ├── components/      ← Reusable UI components
│   ├── layout/          ← Page structure, grids, containers
│   ├── pages/           ← Page-specific styles
│   ├── themes/          ← Color schemes, dark mode, etc.
│   ├── utilities/       ← Helper classes, spacing, display
│   ├── vendors/         ← Third-party styles
│   └── elementor/       ← Elementor widget styles
└── images/              ← Static images (auto-hashed on build)
```

### Build & Configuration

```
dist/                    ← Build output (gitignored)
inc/
└── elementor/           ← Custom Elementor widgets (PHP)

Configuration Files:
├── .stylelintrc.cjs     ← Stylelint config (SCSS linting)
├── .stylelintignore     ← Stylelint ignore patterns
├── .prettierrc.json     ← Prettier config (code formatting)
├── eslint.config.cjs    ← ESLint config (JS/TS linting)
├── tsconfig.json        ← TypeScript config
├── vite.config.mjs      ← Vite bundler config
└── package.json         ← Dependencies & scripts
```

---

## SCSS

The main entry file is `src/styles/main.scss`, organized using the **SMACSS** (Scalable and Modular Architecture for CSS) methodology. Create partials in subfolders and import them with `@use`:

```scss
@use 'abstracts';      // Variables, functions, mixins
@use 'base';           // Reset, typography, global elements
@use 'components';     // Reusable UI components
@use 'layout';         // Page structure, grids, containers
@use 'pages';          // Page-specific styles
@use 'themes';         // Color schemes, dark mode
@use 'utilities';      // Helper classes
@use 'vendors';        // Third-party styles
```

**SMACSS Benefits:**
- Clear organization and separation of concerns
- Easier to maintain and scale
- Predictable where styles should go
- Reduces specificity conflicts

### Images in SCSS

Store images in `src/images/` and reference them with a relative path. Vite hashes and copies them to `dist/` automatically:

```scss
body {
  background-image: url('../images/placeholder.png');
}
```

---

## TypeScript

The entry point is `src/scripts/main.ts`. Organise code into modules:

```
src/scripts/
├── main.ts
└── modules/
    ├── nav.ts
    └── carousel.ts
```

```ts
import { initNav } from './modules/nav';
import { initCarousel } from './modules/carousel';

initNav();
initCarousel();
```

Run type checking without emitting files:

```bash
yarn typecheck
```

---

## Linting & Formatting

| Command          | Description                              |
| ---------------- | ---------------------------------------- |
| `yarn lint`      | Run ESLint (TS/JS) and Stylelint (SCSS)  |
| `yarn lint:fix`  | Auto-fix lint issues                     |
| `yarn format`    | Format all source files with Prettier    |
| `yarn typecheck` | Type-check TypeScript without building   |

### Configuration Files

- **`.stylelintrc.cjs`** — Stylelint rules for SCSS linting (extends `stylelint-config-standard-scss`)
- **`.stylelintignore`** — Patterns for files/folders to exclude from Stylelint
- **`.prettierrc.json`** — Prettier formatting rules
- **`eslint.config.cjs`** — ESLint rules for TypeScript/JavaScript
- **`tsconfig.json`** — TypeScript compiler options

---

## Git Hooks with Husky

**Husky** automatically runs linting and formatting checks before you commit code, ensuring only high-quality code is committed.

### What Happens on `git commit`

When you run `git commit`, Husky's **pre-commit hook** automatically runs:

1. `yarn lint:fix` — Fixes any linting errors
2. `yarn format` — Formats code with Prettier

If any checks fail, the commit is blocked and you'll see the errors. This prevents bad code from being committed to the repository.

### Bypassing Husky (Not Recommended)

If you absolutely need to skip the pre-commit hook:

```bash
git commit --no-verify
```

Use sparingly — these checks exist to maintain code quality for the team.

---

## Elementor Widget Scaffold

Generate a new Elementor widget with all boilerplate files:

```bash
yarn make:widget
```

This interactive CLI will prompt you for:
- Widget name (e.g. "Hero Banner")
- Elementor icon class (e.g. "eicon-banner")
- Category (default: "general")
- Keywords (comma-separated)
- Whether to create SCSS file
- Whether to create TypeScript file
- Dry run preview option

### What gets created

| File | Purpose |
|------|---------|
| `inc/elementor/widgets/{name}.php` | Widget class with controls & render |
| `src/styles/elementor/widgets/_{name}.scss` | Widget styles (if enabled) |
| `src/scripts/widgets/{name}.ts` | Widget TypeScript module (if enabled) |
| `inc/elementor/init.php` | Updated with widget registration |
| `src/styles/main.scss` | Updated with SCSS import (if enabled) |

All naming conventions (class names, slugs, CSS classes) are auto-derived from your widget name.

---

## All Scripts

| Script        | Command              | Description                            |
| ------------- | -------------------- | -------------------------------------- |
| `yarn dev`    | `vite`               | Start dev server with HMR              |
| `yarn build`  | `vite build`         | Production build to `dist/`            |
| `yarn start`  | `vite build --watch` | Build in watch mode (no HMR)           |
| `yarn make:widget` | `node scripts/make-widget.mjs` | Interactive Elementor widget scaffold |
| `yarn lint`   |                      | Lint TS/JS and SCSS                    |
| `yarn lint:fix` |                    | Auto-fix lint issues                   |
| `yarn format` |                      | Format with Prettier                   |
| `yarn typecheck` |                  | Type-check TypeScript                  |

---

## Changelog

- **1.0.0** — 2025-06-25 — Initial commit

# tiptonhealth.com
