import { createInertiaApp } from '@inertiajs/react';
import '../css/app.css';
import { configureEcho } from '@laravel/echo-react';
import { createRoot } from 'react-dom/client';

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
