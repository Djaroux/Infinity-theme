import { defineConfig } from 'vite';
import liveReload from 'vite-plugin-live-reload';
import path from 'path';

export default defineConfig({
  plugins: [
    liveReload([
      'templates/**/*.php',
      'inc/**/*.php',
      '*.php'
    ])
  ],
  root: path.resolve(__dirname, 'assets/src'),
  base: '/wp-content/themes/infinity-2025/assets/dist/',
  build: {
    outDir: path.resolve(__dirname, 'assets/dist'),
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        main: path.resolve(__dirname, 'assets/src/js/main.js'),
        style: path.resolve(__dirname, 'assets/src/css/main.css')
      },
      output: {
        entryFileNames: 'js/[name].min.js',
        chunkFileNames: 'js/[name].min.js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name.endsWith('.css')) {
            return 'css/[name].min[extname]';
          }
          return 'assets/[name][extname]';
        }
      }
    }
  },
  server: {
    host: 'localhost',
    port: 3000,
    strictPort: true,
    cors: true,
    hmr: {
      host: 'localhost',
      port: 3000
    }
  }
});
