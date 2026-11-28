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
                brand: {
                    primary: '#1c1c1c',
                    secondary: '#7b7b7b',
                    bg: '#FFFFFF',
                    text: '#1c1c1c',
                    accent: '#1c1c1c',
                    tan: '#efefef',
                    sand: '#e5e5e5',
                    card: '#f7f7f7',
                    border: '#dddddd',
                    sale: '#e32c2b',
                },
            },
            fontFamily: {
                sans: ['Nunito', ...defaultTheme.fontFamily.sans],
                display: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                '4xl': '1.25rem',
                '5xl': '1.5rem',
            },
            boxShadow: {
                luxury: '0 2px 8px rgba(0, 0, 0, 0.05)',
                pill: '0 2px 8px rgba(28, 28, 28, 0.12)',
                'luxury-lg': '0 5px 30px rgba(0, 0, 0, 0.05)',
            },
            letterSpacing: {
                heading: '0.18em',
                body: '0.06em',
            },
            transitionTimingFunction: {
                luxe: 'cubic-bezier(0.16, 1, 0.3, 1)',
            },
        },
    },

    plugins: [forms],
};
