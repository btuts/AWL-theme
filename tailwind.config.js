/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./views/**/*.twig",
    "./resources/**/*.{js,css}",
    "./*.php"
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],
}
