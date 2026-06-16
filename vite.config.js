import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import commonjs from 'vite-plugin-commonjs'

export default defineConfig({
    plugins: [
        commonjs(),
        laravel({
            input: [
                'resources/scss/frontend/app.scss',
                'resources/scss/frontend/lesson.scss',
                'resources/js/frontend/app.js',
                'resources/js/frontend/lesson.js',
                'resources/js/frontend/stripe.js',

                'resources/scss/admin/editors/quill.scss',
            ],
            refresh: true,
        }),
    ],
});
