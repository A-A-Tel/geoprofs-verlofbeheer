import { defineConfig, mergeConfig } from 'vitest/config';
import viteConfig from './vite.config';
import { fileURLToPath } from 'node:url';

export default mergeConfig(
    viteConfig,
    defineConfig({
        test: {
            environment: 'jsdom',
            globals: true,
            exclude: ['node_modules', 'tests/e2e/**'],
        },
        resolve: {
            alias: {
                '@inertiajs/react': fileURLToPath(new URL('.storybook/mocks/inertia.tsx', import.meta.url)),
            },
        },
    })
);
