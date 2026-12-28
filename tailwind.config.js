/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          800: '#1e40af',
          900: '#1e3a8a',
          950: '#172554',
        },
      },
      fontSize: {
        micro: ['0.6875rem', { lineHeight: '1rem' }],
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
}