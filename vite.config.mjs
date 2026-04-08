//vite.config.mjs
import { defineConfig, loadEnv } from 'vite';
import { resolve, dirname } from 'path';
import { fileURLToPath } from 'url';
import fs from 'fs';

const __dirname = dirname(fileURLToPath(import.meta.url));

// Entry point
const JS_FILE = resolve(__dirname, 'src/scripts/main.ts');

// Build output
const BUILD_DIR = resolve(__dirname, 'dist');

// Hot file path - used to detect dev server in PHP
const HOT_FILE = resolve(BUILD_DIR, 'hot');

export default defineConfig(({ mode }) => {
  // Load .env file variables (WP_URL)
  const env = loadEnv(mode, __dirname, '');
  const WP_URL = env.WP_URL || 'https://localhost';

  return {
    base: './',
    css: {
      preprocessorOptions: {
        scss: {
          api: 'modern-compiler',
        },
      },
    },
    server: {
      host: 'localhost',
      port: 5173,
      strictPort: true,
      cors: true,
    },
    build: {
      assetsDir: '',
      manifest: true,
      emptyOutDir: true,
      outDir: BUILD_DIR,
      rollupOptions: {
        input: JS_FILE,
      },
    },
    plugins: [
      {
        name: 'vite-plugin-hot-file',
        configureServer(server) {
          // Write hot file when dev server starts
          if (!fs.existsSync(BUILD_DIR)) {
            fs.mkdirSync(BUILD_DIR, { recursive: true });
          }
          fs.writeFileSync(HOT_FILE, 'http://localhost:5173');

          // Print helper info after Vite's own output
          server.httpServer?.once('listening', () => {
            setTimeout(() => {
              const green = (t) => `\x1b[32m${t}\x1b[0m`;
              const dim = (t) => `\x1b[2m${t}\x1b[0m`;
              const bold = (t) => `\x1b[1m${t}\x1b[0m`;
              console.log(`\n  ${green('➜')}  ${bold('WordPress:')}  ${green(WP_URL)}`);
              console.log(`  ${green('➜')}  ${bold('Theme:')}      ${dim(resolve(__dirname).split('/').pop())}`);
              console.log(`  ${green('➜')}  ${bold('HMR:')}        ${dim('enabled – edit SCSS/TS for hot updates, PHP for full reload')}\n`);
            }, 50);
          });

          // Delete hot file when dev server closes
          const removeHotFile = () => {
            if (fs.existsSync(HOT_FILE)) {
              fs.unlinkSync(HOT_FILE);
            }
          };
          process.on('exit', removeHotFile);
          process.on('SIGINT', () => { removeHotFile(); process.exit(); });
          process.on('SIGTERM', () => { removeHotFile(); process.exit(); });
        },
      },
      {
        name: 'vite-plugin-php-reload',
        handleHotUpdate({ file, server }) {
          if (file.endsWith('.php')) {
            server.ws.send({ type: 'full-reload' });
          }
        },
      },
    ],
  };
});