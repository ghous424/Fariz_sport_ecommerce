import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                'brand': {
                    primary: '#2563EB',
                    dark: '#172033',
                    light: '#EFF6FF',
                    gray: '#F8FAFC',
                    border: '#E2E8F0',
                    text: '#64748B',
                    accent: '#FFD400',
                }
            },

            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
            },

            backgroundImage: {
                'gradient-hero': 'linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 100%)',
            },

            boxShadow: {
                'subtle': '0 4px 20px rgba(0, 0, 0, 0.03)',
                'hover': '0 10px 40px rgba(37, 99, 235, 0.08)',
                'glow': '0 0 40px rgba(37, 99, 235, 0.15)',
            },

            animation: {
                'shimmer':       'shimmer 2s infinite',
                'pulse-yellow':  'pulseYellow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'slide-up':      'slideUp 0.3s ease-out',
                'slide-down':    'slideDown 0.3s ease-out',
                'fade-in':       'fadeIn 0.4s ease-out',
                'scale-in':      'scaleIn 0.2s ease-out',
                'bounce-soft':   'bounceSoft 0.6s ease-out',
                'glow':          'glow 2s ease-in-out infinite alternate',
                'slide-up-fade': 'slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'pop-scale':     'popScale 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards',
                'toast-slide-in':'toastSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'float':         'float 6s ease-in-out infinite',
            },

            keyframes: {
                shimmer: {
                    '0%':   { backgroundPosition: '-200% center' },
                    '100%': { backgroundPosition: '200% center' },
                },
                pulseYellow: {
                    '0%, 100%': { opacity: '1' },
                    '50%':      { opacity: '0.6' },
                },
                slideUp: {
                    '0%':   { transform: 'translateY(10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)',    opacity: '1' },
                },
                slideDown: {
                    '0%':   { transform: 'translateY(-10px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)',     opacity: '1' },
                },
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                scaleIn: {
                    '0%':   { transform: 'scale(0.95)', opacity: '0' },
                    '100%': { transform: 'scale(1)',    opacity: '1' },
                },
                bounceSoft: {
                    '0%':   { transform: 'scale(1)' },
                    '40%':  { transform: 'scale(0.95)' },
                    '70%':  { transform: 'scale(1.05)' },
                    '100%': { transform: 'scale(1)' },
                },
                glow: {
                    '0%':   { boxShadow: '0 0 10px rgba(37, 99, 235, 0.2)' },
                    '100%': { boxShadow: '0 0 30px rgba(37, 99, 235, 0.5)' },
                },
                slideUpFade: {
                    '0%':   { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                popScale: {
                    '0%':   { transform: 'scale(1)' },
                    '50%':  { transform: 'scale(1.2)' },
                    '100%': { transform: 'scale(1)' },
                },
                toastSlideIn: {
                    '0%':   { opacity: '0', transform: 'translateY(100%)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%':      { transform: 'translateY(-15px)' },
                }
            },

            borderRadius: {
                'xl':  '0.75rem',
                '2xl': '1rem',
                '3xl': '1.5rem',
            },

            transitionDuration: {
                DEFAULT: '200ms',
                fast: '100ms',
                slow: '400ms',
            },

            screens: {
                'xs': '475px',
            },

            zIndex: {
                'nav':     '100',
                'modal':   '200',
                'toast':   '300',
                'tooltip': '400',
            },
        },
    },

    plugins: [forms],
};
