/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./views/**/*.twig",
    "./resources/**/*.{js,css}",
    "./*.php"
  ],
  theme: {
    extend: {
       fontFamily: {
        intertight: ['inter-tight-variable', 'sans-serif'],
        owners: ['owners', 'sans-serif'],
        ownersnarrow: ['owners-narrow', 'sans-serif'],
        ownerswide: ['owners-wide', 'sans-serif'],
        ownersxnarrow: ['owners-xnarrow', 'sans-serif'],
        ownersxxnarrow: ['owners-xxnarrow', 'sans-serif'],
        ownersxwide: ['owners-xwide', 'sans-serif'],
        ownersxxwide: ['owners-xxwide', 'sans-serif'],
      },

 screens: {
        '2xl': '1443px', // Change this value to whatever you need
      },

      colors: {
        ash: '#1c1c1c',
depths: '#174046',
beringsea: '#326770',
fireweed: '#df873c',
ivory: '#f5f3e7',
lemon: '#f6fd5f',
salmonberry: '#bc3c2f',
blue: '#4aa1af',
denalipine: '#455e2d',
wetlandolive: '#6d7f40',
spruceshadow: '#122822',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
  ],

  
}
