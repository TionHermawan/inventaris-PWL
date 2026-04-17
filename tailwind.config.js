import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                shopee: {
                    primary: '#ee4d2d',
                    secondary: '#fff5f2',
                    background: '#f6f6f6',
                    heading: '#333333',
                    body: '#666666',
                    muted: '#999999',
                    border: '#e8e8e8',
                }
            }
        },
    },

    plugins: [forms],
};
