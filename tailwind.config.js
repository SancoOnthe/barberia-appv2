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
                // Definimos la paleta "Barbería Tilli"
                barber: {
                    DEFAULT: '#c5a059', // Dorado principal
                    hover: '#b08d4b',   // Dorado un poco más oscuro para hover
                    dark: '#111111',    // Fondo casi negro
                    panel: '#1a1a1a',   // Fondo para tarjetas/secciones
                    gold: '#d4af37',    // Otro tono dorado brillante
                }
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                // Definimos la fuente para títulos grandes
                display: ['Oswald', 'sans-serif'],
            },
        },
    },

    plugins: [forms],
};
