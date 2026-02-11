import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/admin.css',
                'resources/css/about.css',
                'resources/css/app.css',
                'resources/css/budget.css',
                'resources/css/contact.css',
                'resources/css/dashboard.css',
                'resources/css/events.css',
                'resources/css/home.css',
                'resources/css/members.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
