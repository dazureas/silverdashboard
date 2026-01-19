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
            colors: {
                bg: 'rgb(var(--bg) / <alpha-value>)',
                surface: 'rgb(var(--surface) / <alpha-value>)',
                borderc: 'rgb(var(--border) / <alpha-value>)',
                textc: 'rgb(var(--text) / <alpha-value>)',
                mutedc: 'rgb(var(--muted) / <alpha-value>)',
                primary: 'rgb(var(--primary) / <alpha-value>)',
                primaryHover: 'rgb(var(--primary-hover) / <alpha-value>)',
                gold: 'rgb(var(--gold) / <alpha-value>)',
            },
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
