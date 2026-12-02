/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fdf4f7',
          100: '#fce7f0',
          200: '#f9d0e1',
          300: '#f5a9c8',
          400: '#f07ba8',
          500: '#ec4f8a',
          600: '#d63384',
          700: '#b5256d',
          800: '#96205c',
          900: '#7d1e50',
        }
      }
    },
  },
  plugins: [],
}