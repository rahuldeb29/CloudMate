/**
 * Plays an animated hero (Managed VPS, WordPress Hosting): data-lottie = path to the animation.
 * Whatever is inside the box (a card or an image) shows until the animation loads, and stays if it can't.
 * Visitors who ask for reduced motion see a still frame, and it pauses off screen.
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const box = document.querySelector("[data-lottie]");
    if (!box || !window.lottie) return;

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
});
