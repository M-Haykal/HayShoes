import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                green: {
                    DEFAULT: "#248a3d",
                    50: "#e8f8ed",
                    100: "#c9efd3",
                    600: "#248a3d",
                    700: "#1e7e34",
                    800: "#17652a",
                },
                red: {
                    DEFAULT: "#dc3545",
                    50: "#fff0f1",
                    600: "#dc3545",
                    700: "#b02a37",
                },
                yellow: {
                    DEFAULT: "#ffc107",
                    50: "#fff8e1",
                    700: "#997404",
                },
                blue: {
                    DEFAULT: "#0d6efd",
                    50: "#eef6ff",
                    600: "#0d6efd",
                    700: "#0a58ca",
                },
                gray: {
                    50: "#f8f9fa",
                    100: "#e9ecef",
                    300: "#ced4da",
                    500: "#6c757d",
                    700: "#495057",
                    900: "#212529",
                },
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
