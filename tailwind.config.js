/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./header.php",
    "./footer.php",
    "./functions.php",
    "./blocks/**/*.php",
    "./woocommerce/**/*.php",
    "./template-parts/**/*.php",
    "./builder/**/*.php",
    "./inc/view/**/*.php",
    "./inc/elementor/**/*.php",
    "./single.php",
    "./home.php",
    "./assets/js/*.js",
  ],
  theme: {
    extend: {
      colors: {
        ink: "var(--ink)",
        "ink-2": "var(--ink-2)",
        sand: "var(--sand)",
        "line": "var(--line)",
        "line-2": "var(--line-2)",
        blush: "var(--blush)",
        "ink-deep": "var(--ink-deep)",
        // blue: "#496AE5",
        // brand: "#620f62",
      },
      backgroundImage: {
      },
    },
    fontFamily: {
      body: "var(--f-body)",
      display: "var(--f-display)",
      numeral: "var(--f-numeral)",
      script: "var(--f-script)",
      bebas: ["Bebas", "Impact", "sans-serif"],
    },
  },
  plugins: [],
  important: ".tw",
};
