import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/login.css',
                'resources/css/dashboard.css',
                'resources/css/vehicles.css',
                'resources/js/app.js',
                'resources/js/dashboard.js',
                'resources/css/person-in-charges.css',
                'resources/css/maintenances.css',
                'resources/css/service-histories.css',
                'resources/css/operational-expenses.css',
                'resources/css/reports.css',
                'resources/css/profile.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
