/** @type {import('tailwindcss').Config} */
// tailwind.config.js
module.exports = {
  content: [
    "./*.{php,html}", // root-level theme files
    "./templates/**/*.{php,html}",
    "./parts/**/*.{php,html}",
    "./patterns/**/*.{php,html}",
    "./inc/**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ["DM Sans", "ui-sans-serif", "system-ui", "sans-serif"],
      },
      colors: {
        brand: "var(--wp--preset--color--brand)",
        "dark-green": "var(--wp--preset--color--dark-green)",
        "light-green": "var(--wp--preset--color--light-green)",
        "light-blue": "var(--wp--preset--color--light-blue)",
        white: "var(--wp--preset--color--white)",
        accent: "#1D715A",
        eucalyptus: {
          10: "#E8F5F1",
          20: "#CFEFE8",
          30: "#A6DCCB",
          70: "#7EDDC3",
          80: "#5AD3B3",
          90: "#36C9A2",
          100: "#2CA585",
          110: "#207860",
          115: "#247565",
          120: "#195D4B",
          130: "#174C3F",
        },
        elm: {
          10: "#EAF4F8",
          60: "#C2F0FD",
          70: "#7EC7DD",
          80: "#5AB7D3",
          90: "#38A7C9",
          100: "#2C89A5",
          110: "#206378",
          120: "#194D5D",
        },
        neutral: {
          0: "#FFFFFF",
          10: "#F0F0F2",
          20: "#E0E0E4",
          40: "#C1C1C9",
          80: "#747480",
          100: "#666679",
          120: "#515160",
          200: "#333333",
        },
      },
      // Sizes come from theme.json presets (fluid clamp() for headings), so the
      // editor, block styles and Tailwind classes all share one type scale.
      fontSize: {
        display: [
          "var(--wp--preset--font-size--display)",
          { lineHeight: "1.05", letterSpacing: "-0.025em", fontWeight: "700" },
        ],
        "header-xxxl": [
          "var(--wp--preset--font-size--header-xxxl)",
          { lineHeight: "1.08", letterSpacing: "-0.02em", fontWeight: "700" },
        ],
        "header-xxl": [
          "var(--wp--preset--font-size--header-xxl)",
          { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "700" },
        ],
        "header-xl": [
          "var(--wp--preset--font-size--header-xl)",
          { lineHeight: "1.12", letterSpacing: "-0.015em", fontWeight: "700" },
        ],
        "header-lg": [
          "var(--wp--preset--font-size--header-lg)",
          { lineHeight: "1.15", letterSpacing: "-0.01em", fontWeight: "700" },
        ],
        "header-md": [
          "var(--wp--preset--font-size--header-md)",
          { lineHeight: "1.2", letterSpacing: "-0.01em", fontWeight: "700" },
        ],
        "header-normal": [
          "var(--wp--preset--font-size--header-normal)",
          { lineHeight: "1.25", fontWeight: "700" },
        ],
        "header-sm": ["var(--wp--preset--font-size--header-sm)", { lineHeight: "1.3", fontWeight: "700" }],
        "header-xsm": ["20px", { lineHeight: "1.3", fontWeight: "400" }],
        "paragraph-lg": ["var(--wp--preset--font-size--paragraph-lg)", { lineHeight: "1.6", fontWeight: "500" }],
        "paragraph-normal": ["var(--wp--preset--font-size--paragraph-normal)", { lineHeight: "1.6", fontWeight: "500" }],
        "paragraph-sm": ["var(--wp--preset--font-size--paragraph-sm)", { lineHeight: "1.5", fontWeight: "500" }],
        "paragraph-xsm": ["var(--wp--preset--font-size--paragraph-xsm)", { lineHeight: "1.5", fontWeight: "500" }],
        "button-lg": ["20px", { lineHeight: "1.2", fontWeight: "600" }],
        "button-sm": ["16px", { lineHeight: "1.2", fontWeight: "600" }],
      },
      // Radius, shadow and motion tokens are CSS custom properties defined in
      // assets/css/components.css (:root). Names are prefixed "ui-" so the
      // Tailwind defaults (rounded-md, shadow-lg, ...) keep their old values.
      borderRadius: {
        "ui-sm": "var(--radius-sm)",
        "ui-md": "var(--radius-md)",
        "ui-lg": "var(--radius-lg)",
        "ui-xl": "var(--radius-xl)",
        "ui-full": "var(--radius-full)",
      },
      boxShadow: {
        "ui-sm": "var(--shadow-sm)",
        "ui-md": "var(--shadow-md)",
        "ui-lg": "var(--shadow-lg)",
        "ui-xl": "var(--shadow-xl)",
      },
      transitionTimingFunction: {
        "ui-out": "var(--ease-out)",
      },
      transitionDuration: {
        micro: "var(--dur-micro)",
        ui: "var(--dur-ui)",
        enter: "var(--dur-enter)",
      },
      spacing: {
        section: "var(--wp--preset--spacing--90)",
      },
    },
  },
  plugins: [],
};
