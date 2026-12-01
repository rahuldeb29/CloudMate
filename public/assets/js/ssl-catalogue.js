/**
 * CloudMate SSL certificates: filters, search and sorting for the "All certificates" table.
 * Same pattern as dedicated-server.js. Rows are rendered by
 * resources/views/pages/ssl-certificates.blade.php with data-group, data-brand,
 * data-price, data-order and data-search. Without JavaScript the first rows show
 * and every Order link still works.
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const root = document.querySelector("[data-ssl-catalogue]");
    const list = root?.querySelector("#cmds-ssl-list");

    if (!list) return;

    const typeButtons = root.querySelectorAll("[data-ssl-type]");
    const brandFilter = root.querySelector("#cmds-ssl-brand");
    const budgetFilter = root.querySelector("#cmds-ssl-budget");
    const searchInput = root.querySelector("#cmds-ssl-search");
    const sortFilter = root.querySelector("#cmds-ssl-sort");
    const resultCount = root.querySelector("#cmds-ssl-count");
    const emptyState = root.querySelector("#cmds-ssl-empty");
    const showMore = root.querySelector("#cmds-ssl-more");

    const VISIBLE = Number(showMore?.dataset.visible) || 8;
    const DEFAULTS = { type: "all", brand: "all", budget: 0, search: [], sort: "default", expanded: false };
    const state = { ...DEFAULTS };

    const rows = Array.from(list.querySelectorAll(".cmds-ssl-row"), (row) => ({
        element: row,
        group: row.dataset.group,
        brand: row.dataset.brand,
        price: Number(row.dataset.price),
        order: Number(row.dataset.order),
        search: row.dataset.search || ""
    }));

    const SORTS = {
        "price-asc": (a, b) => a.price - b.price,
        "price-desc": (a, b) => b.price - a.price,
        default: (a, b) => a.order - b.order
    };

    const matches = (row) =>
        (state.type === "all" || row.group === state.type) &&
        (state.brand === "all" || row.brand === state.brand) &&
        (state.budget === 0 || row.price <= state.budget) &&
        state.search.every((word) => row.search.includes(word));

    function render() {
        const matching = rows.filter(matches).sort(SORTS[state.sort] || SORTS.default);
        const visible = state.expanded ? matching : matching.slice(0, VISIBLE);

        // Hide every row, then re-append the visible ones in order (above the empty state).
        rows.forEach((row) => (row.element.hidden = true));
        const fragment = document.createDocumentFragment();
        visible.forEach((row) => {
            row.element.hidden = false;
            fragment.appendChild(row.element);
        });
        list.insertBefore(fragment, emptyState || null);

        if (resultCount) {
            resultCount.textContent = matching.length
                ? `Showing ${visible.length} of ${matching.length} SSL certificates`
                : "No matching certificates";
        }

        if (emptyState) emptyState.hidden = matching.length !== 0;

        if (showMore) {
            showMore.hidden = matching.length <= VISIBLE;
            showMore.setAttribute("aria-expanded", String(state.expanded));

            const label = showMore.querySelector("span");
            if (label) label.textContent = state.expanded ? "Show fewer certificates" : `View all ${matching.length} certificates`;
        }

        typeButtons.forEach((button) => {
            const active = button.dataset.sslType === state.type;
            button.classList.toggle("is-active", active);
            button.setAttribute("aria-pressed", String(active));
        });
    }

    // Changing a filter collapses the list back to the first rows.
    function setFilter(changes) {
        Object.assign(state, changes, { expanded: false });
        render();
    }

    typeButtons.forEach((button) => {
        button.addEventListener("click", () => setFilter({ type: button.dataset.sslType }));
    });

    brandFilter?.addEventListener("change", () => setFilter({ brand: brandFilter.value }));
    budgetFilter?.addEventListener("change", () => setFilter({ budget: Number(budgetFilter.value) || 0 }));

    searchInput?.addEventListener("input", () => {
        setFilter({ search: searchInput.value.trim().toLowerCase().split(/\s+/).filter(Boolean) });
    });

    sortFilter?.addEventListener("change", () => {
        state.sort = sortFilter.value;
        render();
    });

    showMore?.addEventListener("click", () => {
        state.expanded = !state.expanded;
        render();
    });

    function resetFilters() {
        Object.assign(state, DEFAULTS);

        if (brandFilter) brandFilter.value = "all";
        if (budgetFilter) budgetFilter.value = "0";
        if (searchInput) searchInput.value = "";
        if (sortFilter) sortFilter.value = "default";

        render();
    }

    // Buttons elsewhere on the page (e.g. "Compare DV certificates") open a type tab here.
    document.querySelectorAll("[data-ssl-jump]").forEach((link) => {
        link.addEventListener("click", () => setFilter({ type: link.dataset.sslJump }));
    });

    root.querySelector("#cmds-ssl-reset")?.addEventListener("click", resetFilters);
    root.querySelector("#cmds-ssl-empty-reset")?.addEventListener("click", resetFilters);

    render();
});
