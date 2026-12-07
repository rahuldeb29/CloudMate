/**
 * CloudMate dedicated servers
 * Filters, searches and sorts the server table on the dedicated server page.
 * Rows are rendered by resources/views/pages/dedicated-server.blade.php with
 * data-brand, data-ram, data-storage, data-price, data-cores, data-order, data-search.
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const page = document.querySelector(".cmdedi");
    const tableBody = page?.querySelector("#dedi-server-list");

    if (!tableBody) return;

    const brandButtons = page.querySelectorAll("[data-dedi-brand]");
    const ramFilter = page.querySelector("#dedi-ram");
    const storageFilter = page.querySelector("#dedi-storage");
    const budgetFilter = page.querySelector("#dedi-budget");
    const searchInput = page.querySelector("#dedi-search");
    const sortFilter = page.querySelector("#dedi-sort");
    const resultCount = page.querySelector("#dedi-result-count");
    const emptyState = page.querySelector("#dedi-empty-state");
    const showMoreButton = page.querySelector("#dedi-show-more");

    const DEFAULT_VISIBLE = 6;
    const BRANDS = ["all", "intel", "amd"];
    const DEFAULTS = {
        brand: "all",
        ram: 0,
        storage: "all",
        budget: 0,
        search: [],
        sort: "default",
        expanded: false,
    };
    const state = { ...DEFAULTS };

    const servers = Array.from(
        tableBody.querySelectorAll(".cmdedi-server-row"),
        (row) => ({
            element: row,
            brand: row.dataset.brand || "",
            ram: Number(row.dataset.ram),
            storage: row.dataset.storage || "",
            price: Number(row.dataset.price),
            cores: Number(row.dataset.cores),
            order: Number(row.dataset.order),
            search: (row.dataset.search || "").toLowerCase(),
        }),
    );

    // Ties on RAM and cores fall back to the cheaper server first.
    const SORTS = {
        "price-asc": (a, b) => a.price - b.price,
        "price-desc": (a, b) => b.price - a.price,
        "ram-desc": (a, b) => b.ram - a.ram || a.price - b.price,
        "cores-desc": (a, b) => b.cores - a.cores || a.price - b.price,
        default: (a, b) => a.order - b.order,
    };

    const matches = (server) =>
        (state.brand === "all" || server.brand === state.brand) &&
        server.ram >= state.ram &&
        (state.storage === "all" || server.storage === state.storage) &&
        (state.budget === 0 || server.price <= state.budget) &&
        state.search.every((word) => server.search.includes(word));

    function render() {
        const matching = servers
            .filter(matches)
            .sort(SORTS[state.sort] || SORTS.default);
        const visible = state.expanded
            ? matching
            : matching.slice(0, DEFAULT_VISIBLE);

        // Hide every row, then re-append the visible ones in order (above the empty state).
        servers.forEach((server) => (server.element.hidden = true));

        const fragment = document.createDocumentFragment();
        visible.forEach((server) => {
            server.element.hidden = false;
            fragment.appendChild(server.element);
        });
        tableBody.insertBefore(fragment, emptyState || null);

        if (resultCount) {
            resultCount.textContent = matching.length
                ? `Showing ${visible.length} of ${matching.length} server configurations`
                : "No matching servers";
        }

        if (emptyState) emptyState.hidden = matching.length !== 0;

        if (showMoreButton) {
            showMoreButton.hidden = matching.length <= DEFAULT_VISIBLE;
            showMoreButton.setAttribute(
                "aria-expanded",
                String(state.expanded),
            );

            const label = showMoreButton.querySelector("span");
            if (label) {
                label.textContent = state.expanded
                    ? "Show Fewer Servers"
                    : `View All ${matching.length} Servers`;
            }
        }

        brandButtons.forEach((button) => {
            const active = button.dataset.dediBrand === state.brand;
            button.classList.toggle("is-active", active);
            button.setAttribute("aria-pressed", String(active));
        });
    }

    // Changing a filter collapses the list back to the first rows.
    function setFilter(changes) {
        Object.assign(state, changes, { expanded: false });
        render();
    }

    brandButtons.forEach((button) => {
        button.addEventListener("click", () => {
            if (BRANDS.includes(button.dataset.dediBrand))
                setFilter({ brand: button.dataset.dediBrand });
        });
    });

    ramFilter?.addEventListener("change", () =>
        setFilter({ ram: Number(ramFilter.value) || 0 }),
    );
    storageFilter?.addEventListener("change", () =>
        setFilter({ storage: storageFilter.value }),
    );
    budgetFilter?.addEventListener("change", () =>
        setFilter({ budget: Number(budgetFilter.value) || 0 }),
    );

    searchInput?.addEventListener("input", () => {
        setFilter({
            search: searchInput.value
                .trim()
                .toLowerCase()
                .split(/\s+/)
                .filter(Boolean),
        });
    });

    sortFilter?.addEventListener("change", () => {
        state.sort = sortFilter.value;
        render();
    });

    showMoreButton?.addEventListener("click", () => {
        state.expanded = !state.expanded;
        render();
    });

    function resetFilters() {
        Object.assign(state, DEFAULTS);

        if (ramFilter) ramFilter.value = "0";
        if (storageFilter) storageFilter.value = "all";
        if (budgetFilter) budgetFilter.value = "0";
        if (searchInput) searchInput.value = "";
        if (sortFilter) sortFilter.value = "default";

        render();
    }

    page.querySelector("#dedi-reset")?.addEventListener("click", resetFilters);
    page.querySelector("#dedi-empty-reset")?.addEventListener(
        "click",
        resetFilters,
    );

    render();
});
