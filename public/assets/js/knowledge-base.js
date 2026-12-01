/**
 * CloudMate knowledge base: filters the popular guides as you type.
 * Rendered by resources/views/pages/knowledge-base.blade.php. Each guide has
 * data-search (topic + title, lower case). A ?q= search from the Help Center
 * is applied on load. Without JavaScript the form reloads the page and every
 * guide link still works.
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("[data-kb-form]");
    const input = form?.querySelector("input[name='q']");
    const list = document.querySelector("#cmco-kb-list");

    if (!form || !input || !list) return;

    const articles = Array.from(list.querySelectorAll(".cmco-article"));
    const count = document.querySelector("#cmco-kb-count");
    const empty = document.querySelector("#cmco-kb-empty");
    const topics = document.querySelectorAll("[data-kb-topic]");
    const results = document.querySelector("#cmco-kb-results");

    function filter() {
        const words = input.value.trim().toLowerCase().split(/\s+/).filter(Boolean);
        let shown = 0;

        articles.forEach((article) => {
            const match = words.every((word) => article.dataset.search.includes(word));
            article.hidden = !match;
            if (match) shown++;
        });

        if (count) {
            count.textContent = words.length
                ? `${shown} ${shown === 1 ? "guide matches" : "guides match"} "${input.value.trim()}"`
                : `${articles.length} popular guides`;
        }
        if (empty) empty.hidden = shown !== 0;

        topics.forEach((topic) => {
            topic.classList.toggle("is-active", topic.dataset.kbTopic.toLowerCase() === input.value.trim().toLowerCase());
        });
    }

    input.addEventListener("input", filter);

    // Searching filters in place and scrolls to the results instead of reloading.
    form.addEventListener("submit", (event) => {
        event.preventDefault();
        filter();
        results?.scrollIntoView({ behavior: "smooth", block: "start" });
    });

    topics.forEach((topic) => {
        topic.addEventListener("click", () => {
            const same = input.value.trim().toLowerCase() === topic.dataset.kbTopic.toLowerCase();
            input.value = same ? "" : topic.dataset.kbTopic;
            filter();
        });
    });

    document.querySelector("[data-kb-clear]")?.addEventListener("click", () => {
        input.value = "";
        filter();
        input.focus();
    });

    filter();
});
