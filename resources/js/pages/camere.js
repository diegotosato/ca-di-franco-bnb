/* camere.js — regia motion di camere (GSAP + ScrollTrigger, caricati dalla view) */
(function () {
    "use strict";
    const $ = (s) => document.querySelector(s),
        $$ = (s) => [...document.querySelectorAll(s)],
        root = document.documentElement;
    /* ===== MOTION · un solo modulo, nessun trigger duplicato ===== */
    const Motion = {
        ready: false,
        init() {
            if (this.ready || !window.gsap || !window.ScrollTrigger) return;
            this.ready = true;
            gsap.registerPlugin(ScrollTrigger);
            gsap.matchMedia().add(
                {
                    ok: "(prefers-reduced-motion: no-preference)",
                    desk: "(min-width:1024px) and (hover:hover)",
                },
                (c) => {
                    const { ok, desk } = c.conditions;
                    if (!ok) return;
                    /* titolo: righe che salgono (una volta) */
                    gsap.from(".page-head h1 .line>span", {
                        yPercent: 110,
                        duration: 0.9,
                        stagger: 0.12,
                        ease: "power3.out",
                    });
                    /* parallax interno alle cornici (ampiezza ridotta su tablet/mobile) */
                    const a = desk ? 5 : 3;
                    $$(".banner .ph,.room .ph").forEach((p) =>
                        gsap.fromTo(
                            p,
                            { yPercent: -a },
                            {
                                yPercent: a,
                                ease: "none",
                                scrollTrigger: {
                                    trigger: p.parentElement,
                                    start: "top bottom",
                                    end: "bottom top",
                                    scrub: true,
                                },
                            },
                        ),
                    );
                },
            );
            if (document.fonts)
                document.fonts.ready.then(() => ScrollTrigger.refresh());
        },
    };
    Motion.init();
})();
