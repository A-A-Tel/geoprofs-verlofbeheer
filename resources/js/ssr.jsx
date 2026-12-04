import { createInertiaApp } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import ReactDOMServer from 'react-dom/server';

const pages = import.meta.glob('./pages/**/*.tsx');

createServer((page) =>
    createInertiaApp({
        page,
        render: ReactDOMServer.renderToString,
        resolve: (name) => {
            const loader = pages[`./pages/${name}.tsx`];

            if (!loader) {
                throw new Error(`Page not found: ${name}`);
            }

            return loader();
        },
        setup: ({ App, props }) => <App {...props} />,
    }),
);
