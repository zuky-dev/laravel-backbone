import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/frontend/app.scss',
                'resources/js/frontend/app.js',

                // Bar of the signed in user on the website, in the style of Filament
                'resources/css/frontend/user-bar.css',

                // Filament admin panel theme (Tailwind)
                'resources/css/filament/admin/theme.css',
            ],
            // Images used only in PHP and Blade through Vite::asset()
            assets: ['resources/images/**'],
            refresh: true,
        }),
        tailwindcss(),
    ],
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
