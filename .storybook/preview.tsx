import type { Preview } from '@storybook/react-vite';
import '../resources/css/app.css'
// Ziggy's route() bestaat niet in Storybook, dus links worden '#'
Object.assign(window, { route: () => '#' });

const preview: Preview = {
    tags: ['autodocs'],
    parameters: {
        controls: {
            matchers: {
                color: /(background|color)$/i,
                date: /Date$/i,
            },
        },

        a11y: {
            // 'todo' - show a11y violations in the test UI only
            // 'error' - fail CI on a11y violations
            // 'off' - skip a11y checks entirely
            test: 'todo',
        },
    },
};

export default preview;
