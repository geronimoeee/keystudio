import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    // Class names must be written out in full in these files, or the build leaves them out.
    content: [
        './resources/views/**/*.blade.php',
        './app/**/*.php',
        './public/js/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/tailwind.blade.php',
        './vendor/livewire/livewire/src/Features/SupportPagination/views/tailwind.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Outfit"', 'sans-serif'],
                display: ['"Clash Display"', 'sans-serif'],
            },
            colors: {
                'z-black': '#09090b',
                'z-white': '#ffffff',
                'z-red': '#FF3333',
                'z-blue': '#3366FF',
                'z-yellow': '#FFCC00',
                'z-gray': '#F4F4F5',
                'z-green': '#22c55e',
                'gen-yellow': '#FFD600',
                'gen-pink': '#FF90E8',
                'gen-blue': '#2E9AFF',
                'gen-lime': '#ADFF02',
            },
            boxShadow: {
                hard: '4px 4px 0px 0px #000000',
                'hard-hover': '6px 6px 0px 0px #000000',
                'hard-sm': '2px 2px 0px 0px #000000',
            },
            animation: {
                'walk-screen': 'walkScreen 30s linear infinite',
                pop: 'pop 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                'slide-in': 'slideIn 0.3s ease-out forwards',
            },
            keyframes: {
                walkScreen: {
                    '0%': { transform: 'translateX(-50px) scaleX(1)' },
                    '45%': { transform: 'translateX(100vw) scaleX(1)' },
                    '50%': { transform: 'translateX(100vw) scaleX(-1)' },
                    '95%': { transform: 'translateX(-50px) scaleX(-1)' },
                    '100%': { transform: 'translateX(-50px) scaleX(1)' },
                },
                pop: {
                    '0%': { transform: 'scale(0.9)' },
                    '100%': { transform: 'scale(1)' },
                },
                slideIn: {
                    '0%': { transform: 'translateX(100%)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
            },
        },
    },
    plugins: [typography],
};
