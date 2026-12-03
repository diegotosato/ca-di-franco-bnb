import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { bunny } from "laravel-vite-plugin/fonts";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/components/rooms.css",
                "resources/css/pages/homepage.css",
                "resources/css/pages/camere.css",
                "resources/css/pages/contatti.css",
                "resources/js/app.js",
                "resources/js/pages/homepage.js",
                "resources/js/pages/camere.js",
                "resources/js/pages/contatti.js",
            ],
            refresh: true,
            fonts: [
                bunny("Instrument Sans", {
                    weights: [400, 500, 600],
                }),
            ],
        }),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
