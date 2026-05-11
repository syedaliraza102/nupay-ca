import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'false',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './node_modules/flowbite/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: [...defaultTheme.fontFamily.sans],
                nunito: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors:{
                primary:"#030213",
                accent:"#e9ebef",
                heading: "#0f172a",
                'card-foreground': 'oklch(.145 0 0)',
                card: '#fff',
                input: 'transparent',
                'input-background': '#f3f3f5',
                'muted-foreground': '#717182',
                background: '#fff',
                sidebar: '#F8F9FA',
                sidebarborder: '#CBD5E1',
                sidebaractive: '#f2f2f2',
                sidebaritemborder: '#f7f7f7',
                sidebardropdownheading: '#64748B',
                foreground: '#0a0a0a',
                'accent-foreground': '#030213',
                'primary-foreground': '#FFFFFF',
                'muted': '#ececf0',
                'border': "#0000001a",
                baseblue:"#0262A5"
            }
        },
    },

    plugins: [forms, require('flowbite/plugin')],
};
