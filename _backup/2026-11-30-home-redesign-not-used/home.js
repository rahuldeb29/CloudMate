/**
 * Home page: the domain name field in the hero (pages/home.blade.php).
 * Shows the chosen ending next to what is typed, and adds it on submit when
 * the visitor typed only a name ("mybrand" becomes "mybrand.in").
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-name-form]");
    if (!form) return;

    const input = form.querySelector("input[name='domain']");
    const ending = form.querySelector("output");
    const radios = [...form.querySelectorAll("input[type='radio']")];

    const chosen = () => radios.find((radio) => radio.checked).value;
    const clean = () =>
        input.value.trim().toLowerCase()
            .replace(/^https?:\/\//, "")
            .replace(/^www\./, "")
            .replace(/\/.*$/, "")
            .replace(/\s+/g, "");

    function show() {
        ending.textContent = clean().includes(".") ? "" : chosen();
    }

    input.addEventListener("input", show);

    radios.forEach((radio) => {
        radio.addEventListener("change", () => {
            // Picking an ending replaces one already typed.
            if (clean().includes(".")) input.value = clean().split(".")[0];
            show();
        });
    });

    form.addEventListener("submit", () => {
        const name = clean();
        if (name) input.value = name.includes(".") ? name : name + chosen();
    });

    // The Back button restores the field, so resync the ending.
    window.addEventListener("pageshow", show);
    show();
});
