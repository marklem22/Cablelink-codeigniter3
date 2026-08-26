/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './application/views/modern_admin/**/*.php',
    './assets/modern/admin/**/*.js'
  ],
  theme: {
    extend: {
      colors: {
        cablelink: {
          50: '#edf5ff',
          100: '#d9eaff',
          200: '#bddcff',
          300: '#8bbcf5',
          500: '#1263ca',
          600: '#0755b7',
          700: '#064793',
          900: '#071f42'
        }
      },
      boxShadow: {
        admin: '0 12px 30px rgba(18, 43, 77, .09)'
      }
    }
  },
  plugins: []
};
