/* Animazione del titolo della pagina Contatti. */
(function () {
    "use strict";

    if (
        window.gsap &&
        matchMedia("(prefers-reduced-motion: no-preference)").matches
    ) {
        gsap.from(".page-head h1 .line>span", {
            yPercent: 110,
            duration: 0.9,
            stagger: 0.12,
            ease: "power3.out",
        });
    }
})();
