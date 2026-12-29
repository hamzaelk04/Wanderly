import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/event.js',
                'resources/js/login.js',
                'resources/js/monument.js',
                'resources/js/register.js',
                'resources/js/dashboard/admin-dashboard.js',
                'resources/js/dashboard/create-category.js',
                'resources/js/dashboard/create-event.js',
                'resources/js/dashboard/create-monument.js',
                'resources/js/dashboard/manage-events.js',
                'resources/js/dashboard/manage-monuments.js',
                'resources/js/dashboard/organizer-dashboard.js',
                'resources/js/profile/profile.js',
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
