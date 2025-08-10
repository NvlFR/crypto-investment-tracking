// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { quasar, transformAssetUrls } from '@quasar/vite-plugin'; // <-- Impor Quasar

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls, // <-- Tambahkan ini
            },
        }),
        quasar({ // <-- Tambahkan ini
            sassVariables: 'resources/css/quasar-variables.sass'
        }),
    ],
});
