/**
 * Plays an animated hero (Managed VPS and other product pages with 'lottie' in
 * config/products.php): data-lottie = path to the animation.
 *
 * - Whatever is inside the box (a card or an image) shows until the animation
 *   loads, and stays if it can't.
 * - Phones and tablets (850px and narrower) don't show the hero picture at all
 *   (mobile.css, "HERO IMAGES ON PHONES"), so the Lottie library and the
 *   animation are not downloaded there. Keep the two 850px values the same.
 * - Visitors who ask for reduced motion see a still frame, and it pauses off screen.
 */

"use strict";

(() => {
    const LIBRARY = {
        src: "https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.2/lottie_light.min.js",
        integrity: "sha512-Pe5arL9TnWlLgXT1VY0d50tfo6J9bh0qM7irYJuACQcGz7mbIahBXZmNeav+46mTQBtPY170Vi89KDa4kd4QVg=="
    };
    const SMALL_SCREEN = window.matchMedia("(max-width: 850px)");

    function play(box) {
        const still = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        const animation = window.lottie.loadAnimation({
            container: box,
            renderer: "svg",
            loop: true,
            autoplay: !still,
            path: box.dataset.lottie
        });

        // The static card stays as a fallback until the animation is ready.
        animation.addEventListener("DOMLoaded", () => {
            Array.from(box.children).forEach((child) => {
                if (child.tagName.toLowerCase() !== "svg") child.remove();
            });
            box.classList.add("cmpp-lottie");
            animation.resize();
            if (still) animation.goToAndStop(60, true);
        });

        if (!still && "IntersectionObserver" in window) {
            new IntersectionObserver(([entry]) => (entry.isIntersecting ? animation.play() : animation.pause())).observe(box);
        }
    }

    function start() {
        const box = document.querySelector("[data-lottie]");
        if (!box || box.dataset.lottieStarted) return;
        if (SMALL_SCREEN.matches) return; // hero hidden: load nothing
        box.dataset.lottieStarted = "1";

        if (window.lottie) return play(box);
        const script = document.createElement("script");
        script.src = LIBRARY.src;
        script.integrity = LIBRARY.integrity;
        script.crossOrigin = "anonymous";
        script.referrerPolicy = "no-referrer";
        script.onload = () => play(box);
        document.head.appendChild(script);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", start);
    } else {
        start();
    }
    // A phone turned to landscape, or a window widened past 850px: start then
    SMALL_SCREEN.addEventListener("change", start);
})();
