import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    // Esto le dice a Vite que use HTTPS en producción
    server: {
        https: true,
    },
    build: {
        // laravel-vite-plugin espera public/build/manifest.json
        manifest: 'manifest.json',
    }
});
