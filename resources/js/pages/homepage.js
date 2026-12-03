/* home.js — regia motion di home (GSAP + ScrollTrigger, caricati dalla view) */
(function () {
    "use strict";
    const $ = (s) => document.querySelector(s),
        $$ = (s) => [...document.querySelectorAll(s)],
        root = document.documentElement;
    /* ===== MOTION (GSAP 3.12.5 + ScrollTrigger) — un solo modulo, nessun trigger duplicato ===== */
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
                    fine: "(pointer:fine)",
                },
                (c) => {
                    const { ok, desk, fine } = c.conditions;
                    if (!ok) return;
                    root.classList.add("js");
                    /* M1 · le persiane si aprono (una volta) */
                    gsap.timeline({ defaults: { ease: "power3.out" } })
                        .to(
                            ".shutter--l",
                            {
                                xPercent: -101,
                                duration: 1.1,
                                ease: "power3.inOut",
                            },
                            0.2,
                        )
                        .to(
                            ".shutter--r",
                            {
                                xPercent: 101,
                                duration: 1.1,
                                ease: "power3.inOut",
                            },
                            0.2,
                        )
                        .from(
                            ".hero-frame .ph",
                            { scale: 1.08, duration: 1.6 },
                            0.2,
                        )
                        .from(
                            ".hero h1 .line>span",
                            { yPercent: 110, duration: 0.9, stagger: 0.12 },
                            0.5,
                        )
                        .from(
                            ".hero .eyebrow,.hero .lead,.hero .cta",
                            { opacity: 0, y: 14, duration: 0.7, stagger: 0.12 },
                            0.9,
                        )
                        .from(
                            ".hero-detail",
                            { opacity: 0, y: 40, duration: 0.9 },
                            1.1,
                        );
                    /* M2 · profondità: scroll + puntatore */
                    const sc = {
                        trigger: ".hero",
                        start: "top top",
                        end: "bottom top",
                        scrub: true,
                    };
                    gsap.to(".hero-frame .ph", {
                        yPercent: 6,
                        ease: "none",
                        scrollTrigger: sc,
                    });
                    gsap.to(".hero-detail", {
                        yPercent: -22,
                        ease: "none",
                        scrollTrigger: sc,
                    });
                    gsap.to(".hero-copy", {
                        yPercent: -5,
                        ease: "none",
                        scrollTrigger: sc,
                    });
                    if (fine) {
                        const f = $(".hero-frame"),
                            d = $(".hero-detail"),
                            q = (e, p) =>
                                gsap.quickTo(e, p, {
                                    duration: 0.8,
                                    ease: "power3",
                                });
                        const fx = q(f, "x"),
                            fy = q(f, "y"),
                            dx = q(d, "x"),
                            dy = q(d, "y");
                        const mv = (e) => {
                            const nx = e.clientX / innerWidth - 0.5,
                                ny = e.clientY / innerHeight - 0.5;
                            fx(nx * -12);
                            fy(ny * -12);
                            dx(nx * -24);
                            dy(ny * -24);
                        };
                        addEventListener("pointermove", mv);
                        var off = () => removeEventListener("pointermove", mv);
                    }
                    /* M3 · mattina → giorno → sera (pin solo desktop) */
                    if (desk) {
                        const b = $$(".beat"),
                            tl = gsap.timeline({
                                scrollTrigger: {
                                    trigger: ".story",
                                    start:
                                        "top " +
                                        $(".site-header").offsetHeight +
                                        "px",
                                    end: "+=240%",
                                    pin: true,
                                    scrub: 0.6,
                                    anticipatePin: 1,
                                },
                            });
                        tl.to(
                            ".light--morning",
                            { opacity: 0, duration: 2.3, ease: "none" },
                            0,
                        )
                            .to(
                                ".light--dusk",
                                { opacity: 1, duration: 2.3, ease: "none" },
                                0,
                            )
                            .to(
                                ".rail-fill",
                                { scaleX: 1, duration: 2.3, ease: "none" },
                                0,
                            );
                        b.slice(1).forEach((x, i) => {
                            tl.to(
                                b[i],
                                { opacity: 0, y: -30, duration: 0.3 },
                                i + 0.85,
                            ).fromTo(
                                x,
                                { opacity: 0, y: 30 },
                                { opacity: 1, y: 0, duration: 0.3 },
                                i + 1,
                            );
                        });
                    }
                    /* M4 · parallax interno alle cornici (camere; beat su tablet/mobile) */
                    const a = desk ? 5 : 3;
                    $$(desk ? ".room .ph" : ".room .ph,.beat .ph").forEach(
                        (p) =>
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
                    /* M5 · conversazione di esempio (una volta) */
                    const m = $$(".notebook .msg");
                    if (m.length) {
                        gsap.set(m, { opacity: 0, y: 10 });
                        gsap.set(m[1], { display: "flex" });
                        gsap.timeline({
                            scrollTrigger: {
                                trigger: ".notebook",
                                start: "top 80%",
                                once: true,
                            },
                        })
                            .to(m[0], { opacity: 1, y: 0, duration: 0.5 })
                            .to(
                                m[1],
                                { opacity: 1, y: 0, duration: 0.4 },
                                "+=.4",
                            )
                            .set(m[1], { display: "none" }, "+=1.2")
                            .to(m[2], { opacity: 1, y: 0, duration: 0.5 });
                    }
                    return () => {
                        if (typeof off === "function") off();
                    };
                },
            );
            if (document.fonts)
                document.fonts.ready.then(() => ScrollTrigger.refresh());
        },
    };
    Motion.init();
})();
