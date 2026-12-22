/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./components/**/*.{js,vue,ts}",
    "./layouts/**/*.vue",
    "./pages/**/*.vue",
    "./plugins/**/*.{js,ts}",
    "./app.vue",
    "./error.vue"
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
      colors: {
        primary: {
          DEFAULT: '#66001F',
          50: '#FBEFF2',
          100: '#F5D9E0',
          200: '#EAB4C2',
          300: '#D67B93',
          400: '#B84262',
          500: '#9A1B3D',
          600: '#66001F',
          700: '#52001A',
          800: '#450015',
          900: '#3D0012',
        },
        secondary: {
          DEFAULT: '#66001F',
        },
        accent: {
          DEFAULT: '#2B1B21',
        },
        silver: {
          DEFAULT: '#E9E0CE',
        },
        cream: {
          DEFAULT: '#FEFCEF',
          alt: '#F8F3E2',
        }
      }
    }
  },
  plugins: [],
}
