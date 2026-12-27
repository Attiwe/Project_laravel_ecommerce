/** @type {import('tailwindcss').Config} */
const withOpacity = (variableName) => `rgb(var(${variableName}) / <alpha-value>)`;

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    'node_modules/preline/dist/*.js',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        velora: {
          bg: withOpacity('--velora-bg-rgb'),
          surface: withOpacity('--velora-blush-rgb'),
          card: withOpacity('--velora-bg-rgb'),
          blush: withOpacity('--velora-blush-rgb'),
          peach: withOpacity('--velora-peach-rgb'),
          pink: withOpacity('--velora-blush-rgb'),
          'pink-tint': withOpacity('--velora-blush-rgb'),
          rose: withOpacity('--velora-primary-rgb'),
          primary: withOpacity('--velora-primary-rgb'),
          'primary-hover': withOpacity('--velora-primary-hover-rgb'),
          'primary-deep': withOpacity('--velora-primary-hover-rgb'),
          'primary-tint': withOpacity('--velora-blush-rgb'),
          gold: withOpacity('--velora-gold-rgb'),
          'gold-text': withOpacity('--velora-text-rgb'),
          'gold-bright': withOpacity('--velora-blush-rgb'),
          'gold-light': withOpacity('--velora-peach-rgb'),
          'gold-tint': withOpacity('--velora-blush-rgb'),
          text: withOpacity('--velora-text-rgb'),
          'text-muted': withOpacity('--velora-text-rgb'),
          'text-light': withOpacity('--velora-text-rgb'),
          border: withOpacity('--velora-gold-rgb'),
          'border-strong': withOpacity('--velora-gold-rgb'),
        },
        // Semantic aliases mapped to the Velora GlowCare-inspired palette
        cream: {
          DEFAULT: withOpacity('--velora-bg-rgb'),
          soft: withOpacity('--velora-blush-rgb'),
          card: withOpacity('--velora-bg-rgb'),
        },
        ivory: {
          DEFAULT: withOpacity('--velora-blush-rgb'),
          dark: withOpacity('--velora-peach-rgb'),
        },
        beige: {
          DEFAULT: withOpacity('--velora-gold-rgb'),
          dark: withOpacity('--velora-gold-rgb'),
          muted: withOpacity('--velora-gold-rgb'),
        },
        blush: {
          DEFAULT: withOpacity('--velora-blush-rgb'),
          soft: withOpacity('--velora-blush-rgb'),
          dark: withOpacity('--velora-peach-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        rose: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          dark: withOpacity('--velora-primary-hover-rgb'),
          light: withOpacity('--velora-blush-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        rosewood: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          dark: withOpacity('--velora-primary-hover-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        cocoa: {
          DEFAULT: withOpacity('--velora-text-rgb'),
          muted: withOpacity('--velora-text-rgb'),
          light: withOpacity('--velora-text-rgb'),
        },
        gold: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          dark: withOpacity('--velora-text-rgb'),
          light: withOpacity('--velora-blush-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        sage: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          dark: withOpacity('--velora-text-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        pink: {
          soft: withOpacity('--velora-blush-rgb'),
          blush: withOpacity('--velora-peach-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        brown: {
          DEFAULT: withOpacity('--velora-text-rgb'),
          muted: withOpacity('--velora-text-rgb'),
          light: withOpacity('--velora-text-rgb'),
        },
        olive: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          dark: withOpacity('--velora-text-rgb'),
          light: withOpacity('--velora-gold-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
        charcoal: {
          DEFAULT: withOpacity('--velora-text-rgb'),
          muted: withOpacity('--velora-text-rgb'),
          light: withOpacity('--velora-text-rgb'),
        },
        terracotta: {
          DEFAULT: withOpacity('--velora-primary-rgb'),
          tint: withOpacity('--velora-blush-rgb'),
        },
      },
      fontFamily: {
        display: ['"Inter"', '"Cairo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        serif: ['"Inter"', '"Cairo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        sans: ['"Inter"', '"Cairo"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        arabic: ['"Cairo"', 'sans-serif'],
      },
      borderRadius: {
        card: '18px',
        'card-lg': '24px',
      },
      boxShadow: {
        soft: '0 16px 40px -12px rgba(20, 20, 43, 0.10)',
        card: '0 6px 20px -6px rgba(20, 20, 43, 0.06)',
        hover: '0 18px 36px -10px rgba(229, 49, 110, 0.20)',
        glow: '0 10px 28px -6px rgba(229, 49, 110, 0.25)',
      },
      keyframes: {
        fadeUp: {
          '0%': { opacity: '0', transform: 'translateY(14px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
      animation: {
        'fade-up': 'fadeUp 0.25s cubic-bezier(0.22, 1, 0.36, 1) both',
      },
    },
  },
  plugins: [
    require('preline/plugin'),
  ],
};
