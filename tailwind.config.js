import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                // Aliases kept so legacy class names still resolve to Inter
                roboto: ['Inter', ...defaultTheme.fontFamily.sans],
                asul: ['Inter', ...defaultTheme.fontFamily.sans],
                merri: ['Inter', ...defaultTheme.fontFamily.sans],
                lex: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                zoho: {
                    blue: '#2c7be5',
                    sidebar: '#f8f9fb',
                    border: '#e3e6eb',
                    muted: '#6b7280',
                    surface: '#f5f6f8',
                },
            },
        },
    },
    plugins: [forms, typography],
};
