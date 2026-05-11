import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/scss/style.scss',    // Custom SCSS
                'resources/css/flowbite.css',
                'resources/js/app.js'
            ],
            refresh: true,
            detectTls: 'nupay.test',
        }),
    ],
    build: {
    chunkSizeWarningLimit: 1000, // just raises the warning threshold
    rollupOptions: {
        output: {
            manualChunks(id) {
            if (id.includes('node_modules')) {
                // Split heavy vendor libraries into separate chunks
                if (id.includes('flowbite')) return 'flowbite';
                if (id.includes('lucide')) return 'lucide';
                if (id.includes('alpinejs')) return 'alpine';
                if (id.includes('bootstrap')) return 'bootstrap';
                return 'vendor';
            }
            },
        },
        },
    },
});
