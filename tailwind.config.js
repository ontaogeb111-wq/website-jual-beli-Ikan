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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Warna utama Panenikan (teal biru), diambil dari desain Figma
                brand: {
                    50:  '#EAF5F9',
                    100: '#D5EBF3',
                    200: '#AAD6E6',
                    500: '#1B8DB0',
                    600: '#0A7EA4',
                    700: '#08678A',
                    900: '#06374A',
                },
            },
        },
    },

    plugins: [forms],
};
