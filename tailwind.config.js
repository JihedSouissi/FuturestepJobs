export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  safelist: [
    'main-btn',
    'secondary-btn',
    'card-bg',
    'section-bg',
    'animate-float',
    'animate-spin-slow',
    'animate-rotate-swing',
    'animate-scale-breathe',
    'animate-glow',
    'gradient-bg',
    'gradient-text',
    'process-card',
    'service-card',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#fffbf2',
          100: '#fff6e5',
          200: '#fce9b3',
          300: '#fbd27f',
          400: '#fbbf24',
          500: '#f59e0b',
          600: '#b07506',
          700: '#7f4f04',
          800: '#523302',
          900: '#291a01'
        },
        app: {
          dark: '#0b1220',
          slate: '#0f1726',
          card: '#111827'
        }
      },
      fontFamily: {
        sans: ['ui-sans-serif', 'system-ui', 'Inter', 'ui-rounded', 'system-ui', 'Helvetica Neue', 'Arial', 'sans-serif']
      },
      boxShadow: {
        'soft-lg': '0 12px 30px rgba(2, 6, 23, 0.55)'
      }
    },
  },
  plugins: [],
}
