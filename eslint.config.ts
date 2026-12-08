import storybook from "eslint-plugin-storybook";
import js from "@eslint/js";
import prettier from "eslint-config-prettier";
import eslintReact from "@eslint-react/eslint-plugin";
import globals from "globals";
import typescript from "typescript-eslint";

/** @type {import("eslint").Linter.Config[]} */
export default [
    {
        ignores: [
            "vendor",
            "node_modules",
            "public",
            "bootstrap/ssr",
            ".storybook/",
        ],
    },

    // Language configs
    js.configs.recommended,
    ...typescript.configs.recommended,

    {
        ...eslintReact.configs["recommended-typescript"],
        files: ["resources/js/**/*.{ts,tsx}"],
        languageOptions: {
            globals: {
                ...globals.browser,
            },
        },
    },
    ...storybook.configs["flat/recommended"],

    // Turn off all rules that might conflict with Prettier
    prettier,
];
