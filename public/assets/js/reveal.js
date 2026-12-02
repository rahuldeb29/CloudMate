/*
| Scroll reveal: section headings and cards fade up as they come into view.
| Loaded on the home page and on every themed inner page (config/theme.php).
| Styles: public/assets/css/reveal.css.
|
| - Classes are added here, so without JavaScript everything simply shows.
| - Things already on screen when the page opens are left alone.
| - When the fade ends the classes are removed again, so each card's own
|   hover effects work exactly as before.
| - Nothing moves for people who turn motion off in their device settings.
*/
(function () {
    if (!("IntersectionObserver" in window)) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    var main = document.getElementById("main-content");
    if (!main) return;

    var selectors = [
        // Inner pages: section headings, then cards
        "section:not(:first-child) [class$='-heading']", "section:not(:first-child) [class*='-heading ']",
        "[class*='-feature-card']", ".cmds-feature", ".cmds-bento-card", ".cmcloud-feature", ".cmdedi-feature",
        ".cmds-step", ".cmco-link-card", "[class*='-plan-card']", ".cm-stats-inner", ".cm-sig-head", ".cm-sig-card",
        // Home page
        ".testimonials__header", ".pricing-header", ".pricing-card", ".why-header", ".why-main-grid > *",
        ".case-header", ".case-card", ".products-header", ".product-card", ".cm-blog-header", ".cm-latest-header",
        ".cm-article-row", ".cm-final-cta-content", ".cm-final-cta-visual", ".cm-faq-header", ".cm-faq-item",
    ];

    var fold = window.innerHeight;
    var seen = [];

    function settle(el) {
        el.classList.remove("cm-reveal", "is-in");
        el.style.removeProperty("--reveal-delay");
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el = entry.target;
            observer.unobserve(el);
            el.classList.add("is-in");
            var done = function (e) {
                if (e && (e.target !== el || e.propertyName !== "opacity")) return;
                el.removeEventListener("transitionend", done);
                settle(el);
            };
            el.addEventListener("transitionend", done);
            setTimeout(done, 1600); // in case transitionend never fires
        });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });

    main.querySelectorAll(selectors.join(",")).forEach(function (el) {
        if (seen.indexOf(el) !== -1) return;
        seen.push(el);
        // Skip the hero, carousels, and anything inside an element that is already revealing
        if (el.closest("[class*='hero'], .testimonial-track, .cm-reveal")) return;
        if (el.getBoundingClientRect().top < fold) return;
        var siblings = Array.prototype.filter.call(el.parentNode.children, function (c) { return c.tagName === el.tagName; });
        var index = Math.max(0, siblings.indexOf(el));
        el.style.setProperty("--reveal-delay", (index % 4) * 0.08 + "s");
        el.classList.add("cm-reveal");
        observer.observe(el);
    });
})();
