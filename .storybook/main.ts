import type { StorybookConfig } from '@storybook/react-vite';
import { fileURLToPath } from 'node:url';
import { mergeConfig } from 'vite';

const config: StorybookConfig = {
    // keep your existing stories, addons and framework values
    stories: ['../resources/js/**/*.stories.@(ts|tsx)'],
    addons: [],
    framework: '@storybook/react-vite',

    // add this
    viteFinal: (config) =>
        mergeConfig(config, {
            resolve: {
                alias: {
                    '@inertiajs/react': fileURLToPath(new URL('./mocks/inertia.tsx', import.meta.url)),
                    '@laravel/echo-react': fileURLToPath(new URL('./mocks/echo-react.ts', import.meta.url)),
                },
            },
        }),
};

export default config;
