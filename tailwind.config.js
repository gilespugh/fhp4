/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
],
  theme: {
    extend: {
      colors: {
        'green_light_camo': '#739072',
        'khaki': '#4F6F52',
        'green_dark': '#3A4D39',
        'beige_cream': '#ECE3CE',
      },
      fontFamily: {
        trad_body: ['PT Serif']
      }
    },
  },
  plugins: [],
}