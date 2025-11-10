import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',  // Écouter sur toutes les interfaces
        port: 5173,
        strictPort: true,
        hmr: {
            host: 'localhost',  // Ou votre IP locale
            port: 5173,
        },
        watch: {
            usePolling: true,  // Nécessaire pour certains systèmes de fichiers
        },
    },
});
