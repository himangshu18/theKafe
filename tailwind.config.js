import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['DM Sans', ...defaultTheme.fontFamily.sans],
                jakarta: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                display: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                kafe: {
                    50: '#fff5f9',
                    100: '#ffe8f2',
                    200: '#ffd1e6',
                    300: '#ffb3d4',
                    400: '#ff85bc',
                    500: '#f0529c',
                    600: '#e03484',
                    700: '#c2186b',
                    800: '#a01558',
                    900: '#831447',
                    950: '#50072a',
                },
                admin: {
                    sidebar: '#85134B',
                    'sidebar-active': '#A9165F',
                    accent: '#E83287',
                    'accent-soft': '#F6A9CA',
                    bg: '#FFF5F8',
                    card: '#FFFFFF',
                    ink: '#24212A',
                    muted: '#77717A',
                    border: '#F1E3EA',
                    success: '#198754',
                    warning: '#E9A23B',
                    danger: '#DC3545',
                },
            },
        },
    },

    plugins: [forms],
};
