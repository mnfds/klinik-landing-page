/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Livewire/**/*.php",
  ],
  theme: {
    extend: {
      colors: {
        ivory: '#FFFEFA',
        blush: '#FAF8F2',
        sand: '#EDE6CF',
        charcoal: '#1F2328',

        // token lama 'forest' dipakai untuk elemen utama, kini emas cerah
        forest: {
          DEFAULT: '#F2C841',
          light: '#F0CF65',
          dark: '#C29B22',
        },

        gold: {
          DEFAULT: '#F2C841',
          light: '#F0CF65',
          dark: '#C29B22',
          50: '#FBF3D5',
          100: '#F6E7AE',
          200: '#EDE6CF',
        },
      },
      backgroundImage: {
        'gold-gradient': 'linear-gradient(135deg, #F7DC7A 0%, #F2C841 50%, #BF9520 100%)',
      },
      fontFamily: {
        display: ['Fraunces', 'serif'],
        sans: ['Manrope', 'sans-serif'],
        contax: ['Contax Sans', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/line-clamp'),
  ],
}