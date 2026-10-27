import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/frontend/app.scss',
                'resources/js/frontend/app.js',

                'resources/sass/dashboard/app.scss',
                'resources/js/dashboard/app.js',
            ],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                // @import "node_modules/..." sa hľadá od koreňa projektu
                loadPaths: [import.meta.dirname],
                // iba aby log nezaplavili deprecation hlášky Bootstrapu a @import
                quietDeps: true,
                silenceDeprecations: ['import', 'global-builtin', 'color-functions'],
            },
        },
    },
    server: {
        host: '0.0.0.0',
        port: Number(process.env.VITE_PORT ?? 5173),
        strictPort: true,
        hmr: { host: 'localhost' },
        watch: {
            usePolling: true,
            ignored: ['**/vendor/**', '**/storage/**'],
        },
    },
});
