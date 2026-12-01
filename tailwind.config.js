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
            // SkillLink Campus palette, from the proposal deck.
            colors: {
                ink: '#111A15', // page / dark background
                panel: '#10281F', // deep green panels
                accent: '#F5C518', // accent yellow
                mint: '#CFE3C8', // light green text / cards
                sage: '#AFC2B6', // muted green
                cream: '#F2F5EF', // off-white
            },
            fontFamily: {
                sans: ['Barlow', ...defaultTheme.fontFamily.sans],
                display: ['"Barlow Condensed"', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
