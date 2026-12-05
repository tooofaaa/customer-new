import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'surface-canvas':  'hsl(var(--surface-canvas) / <alpha-value>)',
                'surface-page':    'hsl(var(--surface-page) / <alpha-value>)',
                'surface-base':    'hsl(var(--surface-base) / <alpha-value>)',
                'surface-raised':  'hsl(var(--surface-raised) / <alpha-value>)',
                'surface-overlay': 'hsl(var(--surface-overlay) / <alpha-value>)',
                'surface-sunken':  'hsl(var(--surface-sunken) / <alpha-value>)',
                'border':          'hsl(var(--border-subtle) / <alpha-value>)',
                'border-strong':   'hsl(var(--border-strong) / <alpha-value>)',
                'text-primary':    'hsl(var(--text-primary) / <alpha-value>)',
                'text-secondary':  'hsl(var(--text-secondary) / <alpha-value>)',
                'text-tertiary':   'hsl(var(--text-tertiary) / <alpha-value>)',
                'text-disabled':   'hsl(var(--text-disabled) / <alpha-value>)',
                'brand':           'hsl(var(--accent) / <alpha-value>)',
                'brand-hover':     'hsl(var(--accent-hover) / <alpha-value>)',
                'brand-soft':      'hsl(var(--accent-soft) / <alpha-value>)',
                'brand-solid':     'hsl(var(--accent-solid) / <alpha-value>)',
                'status-success':  'hsl(var(--status-success) / <alpha-value>)',
                'status-warning':  'hsl(var(--status-warning) / <alpha-value>)',
                'status-danger':   'hsl(var(--status-danger) / <alpha-value>)',
                'status-info':     'hsl(var(--status-info) / <alpha-value>)',
            },
            boxShadow: {
                'xs': 'var(--ds-shadow-sm)',
                'sm': 'var(--ds-shadow-sm)',
                'md': 'var(--ds-shadow-md)',
                'lg': 'var(--ds-shadow-lg)',
            },
        },
    },

    plugins: [forms],
};
