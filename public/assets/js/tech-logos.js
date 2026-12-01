/** Moving technology logos (pages/service.blade.php): rest while they are off screen. */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const rows = document.querySelector("[data-tech]");
    if (!rows) return;

    new IntersectionObserver(([entry]) => {
        rows.querySelectorAll(".cmpp-tech-row").forEach((row) => {
            row.style.animationPlayState = entry.isIntersecting ? "" : "paused";
        });
    }).observe(rows);
});
