import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss({
            theme: {
                extend: {
                    colors: {
                        'dark-blue': '#0A1828',
                        'turquoise': '#178582',
                        'royal-gold': '#BFA181',
            },
                    fontFamily: {
                        'passions': ['"Passions Conflict"', 'cursive']
                    }
                }
            }
        }),
    ],
});
