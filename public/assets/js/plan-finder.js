/**
 * CloudMate Compare Plans: "What are you building?" plan finder.
 * Rendered by resources/views/pages/compare-plans.blade.php. Each answer button has
 * data-finder (a hosting type); the matching card (.cmco-type-card[data-type]) is
 * highlighted, and a short recommendation with a copy of that card is shown under
 * the buttons.
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const finder = document.querySelector("[data-plan-finder]");
    if (!finder) return;

    const buttons = finder.querySelectorAll("[data-finder]");
    const result = finder.querySelector("#cmco-finder-result");
    const cardSlot = finder.querySelector("#cmco-finder-card");
    const cards = document.querySelectorAll(".cmco-type-card[data-type]");

    function choose(button) {
        const type = button.dataset.finder;
        const card = document.querySelector(`.cmco-type-card[data-type="${type}"]`);
        if (!card) return;

        buttons.forEach((other) => {
            const active = other === button;
            other.classList.toggle("is-active", active);
            other.setAttribute("aria-pressed", String(active));
        });
        cards.forEach((other) => other.classList.toggle("is-match", other === card));

        if (result) {
            result.hidden = false;
            result.innerHTML = "";
            const text = document.createElement("span");
            text.innerHTML = "We recommend <strong></strong>, starting at <strong></strong>/mo.";
            text.querySelectorAll("strong")[0].textContent = card.dataset.name;
            text.querySelectorAll("strong")[1].textContent = card.dataset.price;

            const link = document.createElement("a");
            link.href = `#${card.id}`;
            link.textContent = "See why ";
            link.insertAdjacentHTML("beforeend", '<i class="fa-solid fa-arrow-down" aria-hidden="true"></i>');

            result.append(text, link);
        }

        if (cardSlot) {
            const copy = card.cloneNode(true);
            copy.removeAttribute("id");
            copy.removeAttribute("data-type");
            // Card colours depend on grid position, so carry them over to the copy.
            const styles = getComputedStyle(card);
            ["--card-accent", "--card-tint"].forEach((name) => copy.style.setProperty(name, styles.getPropertyValue(name)));
            cardSlot.replaceChildren(copy);
            cardSlot.hidden = false;
        }
    }

    buttons.forEach((button) => {
        button.setAttribute("aria-pressed", "false");
        button.addEventListener("click", () => choose(button));
    });
});
