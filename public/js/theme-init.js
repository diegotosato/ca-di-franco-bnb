/* theme-init.js — da caricare nel <head> PRIMA dei CSS (evita il lampo di tema sbagliato).
   Legge la scelta salvata; altrimenti usa le preferenze del sistema. */
(function () {
    var t;
    try {
        t = localStorage.getItem("cdf-theme");
    } catch (e) {}
    if (t !== "light" && t !== "dark")
        t = matchMedia("(prefers-color-scheme: dark)").matches
            ? "dark"
            : "light";
    document.documentElement.dataset.theme = t;
})();
