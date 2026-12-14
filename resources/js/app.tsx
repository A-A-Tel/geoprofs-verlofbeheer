import { createInertiaApp } from '@inertiajs/react';
import { configureEcho } from '@laravel/echo-react';
import '../css/app.css';

configureEcho({
    broadcaster: 'reverb',
});

await createInertiaApp({
    pages: {
        path: './pages',
        extension: '.tsx',
    },

    progress: {
        color: '#4B5563',
    },
});
