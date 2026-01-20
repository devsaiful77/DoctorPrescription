import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import AutoImport from 'unplugin-auto-import/vite'
import path from "path"

export default defineConfig({
    // optimizeDeps: {
    //     noDiscovery: true
    // },
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),

        AutoImport({
            imports: [
                'vue',
                {
                    '@/composables/usePaths': ['usePaths']
                }
            ],
            dts: 'resources/js/auto-imports.d.ts',
        }),

    ],

    // resolve
    resolve: {
        alias: {
            '@' : path.resolve(__dirname, 'resources/js')
        }
    },

    build: {
        chunkSizeWarningLimit: 4000,
        minify: true,
        outDir: 'public/build',
    },

});
