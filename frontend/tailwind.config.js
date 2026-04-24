/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./app/**/*.{vue,js,ts}",
    "./components/**/*.{vue,js,ts}",
    "./pages/**/*.{vue,js,ts}"
  ],
  theme: {
    extend: {
      colors: {
        primary: '#007BFF',
        softblue: '#E8F4FF',
      },
    },
  },
  plugins: [],
}
