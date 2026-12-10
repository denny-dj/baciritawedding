import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                ivory: {
                    DEFAULT: '#FAF8F5',
                    100: '#FFFEFC',
                    200: '#F3EFE8',
                    300: '#E9E3D8',
                },
                sage: {
                    DEFAULT: '#5C6B57',
                    50: '#F1F3EF',
                    100: '#DDE2DA',
                    300: '#9AA894',
                    700: '#48553F',
                    900: '#2E3729',
                },
                champagne: {
                    DEFAULT: '#C5A059',
                    50: '#FAF4E8',
                    100: '#F1E4C6',
                    300: '#DCC08A',
                    700: '#9C7B3C',
                },
                charcoal: {
                    DEFAULT: '#232320',
                    600: '#4A4A45',
                    400: '#7A7A73',
                },
            },
            fontFamily: {
                serif: ['"Cormorant Garamond"', ...defaultTheme.fontFamily.serif],
                sans: ['Manrope', ...defaultTheme.fontFamily.sans],
            },
            letterSpacing: {
                luxe: '0.32em',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'slow-zoom': {
                    '0%': { transform: 'scale(1.08)' },
                    '100%': { transform: 'scale(1)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 1s cubic-bezier(.2,.7,.2,1) both',
                'slow-zoom': 'slow-zoom 12s ease-out both',
            },
        },
    },
    plugins: [forms],
};
