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
  // Used in Elementor content (Help pages), so not found in the theme files.
  safelist: [
    "max-md:[&_.elementor-heading-title]:!font-body",
    "group-hover/help-card:[&_span]:!bg-ink",
    "group-hover/help-card:[&_svg]:[filter:brightness(0)_invert(1)]",
    "flex", "flex-wrap", "inline-flex", "items-center", "whitespace-nowrap",
    "gap-2", "gap-x-5", "gap-y-2.5", "max-md:gap-x-3",
    "font-body", "text-sm", "leading-normal", "text-ink", "underline", "underline-offset-[3px]",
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
