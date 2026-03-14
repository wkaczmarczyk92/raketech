import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

const host = process.env.VITE_HOST ?? '0.0.0.0';
const port = Number(process.env.VITE_PORT ?? 5173);
const hmrHost = process.env.VITE_HMR_HOST ?? 'localhost';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        wayfinder({
            formVariants: true,
        }),
    ],
    server: {
        host,
        port,
        strictPort: true,
        hmr: {
            host: hmrHost,
            port,
        },
        watch: {
            usePolling: true,
        },
    },
});