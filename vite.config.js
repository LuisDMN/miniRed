import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue'; // Guía 00: permite compilar los componentes .vue

export default defineConfig({
    plugins: [
        laravel({
            // Guía 00: lista de puntos de entrada (input)
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/spa/main.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        vue(), // Guía 00: sin él, Vite no sabría leer el formato .vue
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});