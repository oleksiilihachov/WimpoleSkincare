/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./header.php",
    "./footer.php",
    "./functions.php",
    "./blocks/**/*.php",
    "./woocommerce/**/*.php",
    "./builder/**/*.php",
    "./inc/view/**/*.php",
    "./single.php",
    "./home.php",
    "./assets/js/*.js",
  ],
  theme: {
    extend: {
      colors: {
        // black: "#212121",
        // blue: "#496AE5",
        // brand: "#620f62",
      },
      backgroundImage: {
      },
    },
    fontFamily: {
      raleway: ["Raleway", "sans-serif"],
      bebas: ["Bebas", "Impact", "sans-serif"],
    },
  },
  plugins: [],
  important: ".tw",
};
