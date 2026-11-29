/** @type {import('tailwindcss').Config} */
export default {
  content: ['./app/Views/**/*.php'],
  theme: {
    extend: {
      colors: {
        ink: '#E6FFFB',
        turquoise: {
          50: '#E9FFFB',
          100: '#C9FFF4',
          200: '#93F7E7',
          300: '#55E8D7',
          400: '#22D0C1',
          500: '#0FB2A7',
          600: '#0A8A84',
          700: '#0B6B68',
          800: '#0D5453',
          900: '#0B3B3D',
        },
        mist: '#EAFBF8',
        panel: '#0B2020',
        surface: '#051111',
        danger: '#B3261E',
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
        display: ['"Bricolage Grotesque"', '"Plus Jakarta Sans"', 'sans-serif'],
      },
      boxShadow: {
        panel: '0 20px 48px -32px rgba(0, 0, 0, 0.9)',
        glass: '0 18px 40px -30px rgba(0, 0, 0, 0.85)',
      },
    },
  },
  plugins: [],
};