import "./franco.js";

/* app.js — comportamenti comuni a tutte le pagine: toggle tema e menu mobile */
(function () {
    "use strict";
    const $ = (s) => document.querySelector(s),
        root = document.documentElement;
    const tb = $("#theme");
    function paintTheme() {
        const d = root.dataset.theme === "dark";
        tb.setAttribute(
            "aria-label",
            d ? "Passa al tema chiaro" : "Passa al tema scuro",
        );
        tb.querySelector("i").className =
            "fa-solid " + (d ? "fa-sun" : "fa-moon");
        const label = tb.querySelector(".lbl");
        if (label) {
            label.textContent = d ? "Chiaro" : "Scuro";
        }
    }
    tb.addEventListener("click", () => {
        const n = root.dataset.theme === "dark" ? "light" : "dark";
        root.dataset.theme = n;
        try {
            localStorage.setItem("cdf-theme", n);
        } catch (e) {}
        paintTheme();
    });
    paintTheme();
    const burger = $("#burger"),
        nav = $("#nav");
    function menu(o) {
        nav.classList.toggle("open", o);
        burger.setAttribute("aria-expanded", o);
        burger.setAttribute(
            "aria-label",
            o ? "Chiudi il menu" : "Apri il menu",
        );
    }
    burger.addEventListener("click", () =>
        menu(!nav.classList.contains("open")),
    );
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && nav.classList.contains("open")) {
            menu(false);
            burger.focus();
        }
    });
})();
