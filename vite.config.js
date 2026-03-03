import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  root: resolve(__dirname, 'src'),
  base: '/local/templates/axiom/',
  
  build: {
    outDir: resolve(__dirname, 'dist'),
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        theme: resolve(__dirname, 'src/js/theme.js'),
        style: resolve(__dirname, 'src/scss/theme.scss'),
      },
      output: {
        entryFileNames: 'js/[name].[hash].js',
        chunkFileNames: 'js/[name].[hash].js',
        assetFileNames: (assetInfo) => {
          if (assetInfo.name.endsWith('.css')) {
            return 'css/[name].[hash][extname]';
          }
          return 'assets/[name].[hash][extname]';
        },
      },
    },
  },
  
  css: {
    preprocessorOptions: {
      scss: {
        additionalData: `
          @import "./core/variables.scss";
          @import "./core/mixins.scss";
        `,
      },
    },
    postcss: {
      plugins: [
        require('autoprefixer')(),
        ...(process.env.NODE_ENV === 'production' 
          ? [require('cssnano')()] 
          : []),
      ],
    },
  },
  
  server: {
    host: 'localhost',
    port: 3000,
    open: false,
  },
  
  resolve: {
    alias: {
      '@': resolve(__dirname, 'src'),
      '@components': resolve(__dirname, 'src/js/components'),
      '@core': resolve(__dirname, 'src/js/core'),
    },
  },
});
