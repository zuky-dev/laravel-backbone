import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/frontend/app.scss',
                'resources/js/frontend/app.js',

                'resources/sass/dashboard/app.scss',
                'resources/js/dashboard/app.js',

                // Filament admin panel theme (Tailwind)
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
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
            // zmeny z Windows bind mountu neprídu cez inotify, preto polling;
            // predvolených 100 ms zahltí Node I/O (prestavba témy ~150 s), 1 s stačí
            usePolling: true,
            interval: 1000,
            binaryInterval: 3000,
            ignored: ['**/vendor/**', '**/storage/**'],
        },
    },
});
