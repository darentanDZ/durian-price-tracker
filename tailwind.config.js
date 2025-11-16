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
                primary: {
                    DEFAULT: '#F5C842',
                    50: '#FEF9E7',
                    100: '#FCF3D0',
                    200: '#F9E79F',
                    300: '#F7DC6E',
                    400: '#F5D23D',
                    500: '#F5C842',
                    600: '#E5B42F',
                    700: '#C99A1C',
                    800: '#A27E14',
                    900: '#7A610E',
                },
                secondary: {
                    DEFAULT: '#2D5016',
                    50: '#E8F0E3',
                    100: '#D1E1C7',
                    200: '#A3C38F',
                    300: '#75A557',
                    400: '#47871F',
                    500: '#2D5016',
                    600: '#244012',
                    700: '#1B300E',
                    800: '#12200A',
                    900: '#091006',
                },
                accent: {
                    DEFAULT: '#FF8C42',
                    50: '#FFE9DC',
                    100: '#FFD9C8',
                    200: '#FFB99F',
                    300: '#FF9977',
                    400: '#FF7A4E',
                    500: '#FF8C42',
                    600: '#FF6B1A',
                    700: '#E04F00',
                    800: '#B83E00',
                    900: '#8F2F00',
                },
            },
        },
    },

    plugins: [forms],
};
