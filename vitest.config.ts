import { defineConfig, mergeConfig } from 'vitest/config';
import viteConfig from './vite.config';
import { fileURLToPath } from 'node:url';

export default defineConfig(() => {

    viteConfig.plugins = viteConfig.plugins?.filter((plugin) => {
        const list = Array.isArray(plugin) ? plugin : [plugin];
        return !list.some((p) => p && typeof p === 'object' && 'name' in p && p.name === 'laravel');
    });

    return mergeConfig(
        viteConfig,
        defineConfig({
            test: {
                environment: 'jsdom',
                globals: true,
                exclude: ['node_modules', 'tests/e2e/**'],
                setupFiles: ['./resources/js/vitest-setup.tsx']
            },
            resolve: {
                alias: {
                    '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
                    '@inertiajs/react': fileURLToPath(new URL('.storybook/mocks/inertia.tsx', import.meta.url)),
                },
            },
        })
    );
});
