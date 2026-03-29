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
                  primary: '#e95198', 
                  secondary: '#ca1322', 
                  background: '#e4a8b7', // ganti background
      },
            },
        },
    

    plugins: [forms],
};
