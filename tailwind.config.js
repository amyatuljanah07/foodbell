/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: {
                sans: ['Nunito', 'ui-sans-serif', 'system-ui', 'sans-serif', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Noto Color Emoji'],
            },
            colors: {
                primary: {
                    DEFAULT: '#FF8A00',
                    dark: '#E67A00',
                    light: '#FFB347',
                },
                secondary: '#FF6B6B',
                accent: '#4ECDC4',
                success: '#2ECC71',
                warning: '#F39C12',
                danger: '#E74C3C',
                cream: {
                    DEFAULT: '#FFF9F2',
                    dark: '#FFF0E0',
                },
                dark: {
                    bg: '#1a1a2e',
                    card: '#16213e',
                    text: '#eaeaea',
                },
            },
            animation: {
                'float': 'float 3s ease-in-out infinite',
                'bounce-slow': 'bounce-slow 2s ease-in-out infinite',
                'confetti': 'confetti 3s ease-in-out forwards',
                'pulse-ring': 'pulse-ring 1.5s ease-out infinite',
                'shake': 'shake 0.5s ease-in-out',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'bounce-slow': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
                confetti: {
                    '0%': { transform: 'translateY(0) rotate(0deg)', opacity: '1' },
                    '100%': { transform: 'translateY(100vh) rotate(720deg)', opacity: '0' },
                },
                'pulse-ring': {
                    '0%': { transform: 'scale(0.8)', opacity: '1' },
                    '100%': { transform: 'scale(1.5)', opacity: '0' },
                },
                shake: {
                    '0%, 100%': { transform: 'rotate(0deg)' },
                    '25%': { transform: 'rotate(-10deg)' },
                    '75%': { transform: 'rotate(10deg)' },
                },
            },
        },
    },
    plugins: [],
};
