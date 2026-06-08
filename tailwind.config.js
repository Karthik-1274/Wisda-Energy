/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",           // Scans index.php, about.php, etc.
    "./includes/**/*.php", // Scans your header/footer in the includes folder
    "./assets/**/*.js"    // Scans any JS files
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}