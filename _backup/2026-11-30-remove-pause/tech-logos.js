/** Pause / Play button for the moving technology logos (pages/service.blade.php). */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const rows = document.querySelector("[data-tech]");
    const button = rows?.querySelector("[data-tech-pause]");
    if (!button) return;

    button.addEventListener("click", () => {
        const paused = rows.classList.toggle("is-paused");
        button.querySelector("i").className = `fa-solid ${paused ? "fa-play" : "fa-pause"}`;
        button.querySelector("span").textContent = paused ? "Play" : "Pause";
    });

    // Rest while off screen.
    new IntersectionObserver(([entry]) => {
        rows.querySelectorAll(".cmpp-tech-row").forEach((row) => {
            row.style.animationPlayState = entry.isIntersecting ? "" : "paused";
        });
    }).observe(rows);
});
