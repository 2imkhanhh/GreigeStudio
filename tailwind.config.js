/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/admin.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                greige: {
                    50: '#FAF8F5',
                    100: '#F2EFE9',
                    200: '#E5DFD5',
                    300: '#D6D0C6',
                    400: '#B5ABA0',
                    500: '#8E8071',
                    600: '#716353',
                    700: '#594F44',
                    800: '#3B332B',
                    900: '#26201B',
                },
            },
            fontFamily: {
                display: ['"Be Vietnam Pro"', '"Segoe UI"', 'Roboto', 'Arial', 'sans-serif'],
                sans: ['"Be Vietnam Pro"', '"Segoe UI"', 'Roboto', 'Arial', 'sans-serif'],
            },
        },
    },
    plugins: [],
};

