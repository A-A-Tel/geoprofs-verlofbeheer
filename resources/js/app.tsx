import { createInertiaApp } from '@inertiajs/react';
import '../css/app.css';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

await createInertiaApp({
    pages: {
        path: './pages',
        extension: '.tsx',
    },

    title: (title) => `${title} - ${appName}`,

    progress: {
        color: '#4B5563',
    },
});
