/**
 * CloudMate tabs
 * Markup: a [data-tabs] wrapper with buttons [data-tab="key"] and panels
 * [data-tab-panel="key"]. Without JavaScript every panel stays visible.
 * Used by the SSL certificate catalogue (pages/ssl-certificates.blade.php).
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-tabs]").forEach((wrapper) => {
        const tabs = [...wrapper.querySelectorAll("[data-tab]")];
        const panels = [...wrapper.querySelectorAll("[data-tab-panel]")];

        function select(key, focus = false) {
            tabs.forEach((tab) => {
                const active = tab.dataset.tab === key;
                tab.classList.toggle("is-active", active);
                tab.setAttribute("aria-selected", String(active));
                tab.tabIndex = active ? 0 : -1;
                if (active && focus) tab.focus();
            });
            panels.forEach((panel) => {
                panel.hidden = panel.dataset.tabPanel !== key;
            });
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener("click", () => select(tab.dataset.tab));

            // Arrow keys move between tabs, as screen-reader users expect.
            tab.addEventListener("keydown", (event) => {
                const step = { ArrowRight: 1, ArrowLeft: -1 }[event.key];
                if (!step) return;
                event.preventDefault();
                select(tabs[(index + step + tabs.length) % tabs.length].dataset.tab, true);
            });
        });

        const first = tabs.find((tab) => tab.classList.contains("is-active")) || tabs[0];
        if (first) select(first.dataset.tab);
    });
});
