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
          DEFAULT: '#0A3D91',
          50: '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#0A3D91',
          600: '#0A3D91',
          700: '#072A63',
          800: '#072A63',
          900: '#072A63',
        },
        secondary: {
          DEFAULT: '#0A3D91',
        },
        accent: {
          DEFAULT: '#1F2937',
        },
        silver: {
          DEFAULT: '#E5E7EB',
        }
      }
    }
  },
  plugins: [],
}
