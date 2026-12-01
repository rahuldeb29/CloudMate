"use strict";

document.addEventListener("DOMContentLoaded", () => {

    const page = document.querySelector(".cmdedi");

    if (!page) return;


    /* ======================================================
       DOM ELEMENTS
       ====================================================== */

    const tableBody = page.querySelector(
        "#dedi-server-list"
    );

    if (!tableBody) return;

    const serverRows = Array.from(
        tableBody.querySelectorAll(".cmdedi-server-row")
    );

    const brandButtons = page.querySelectorAll(
        "[data-dedi-brand]"
    );

    const ramFilter = page.querySelector("#dedi-ram");

    const storageFilter = page.querySelector("#dedi-storage");

    const budgetFilter = page.querySelector("#dedi-budget");

    const searchInput = page.querySelector("#dedi-search");

    const sortFilter = page.querySelector("#dedi-sort");

    const resultCount = page.querySelector("#dedi-result-count");

    const emptyState = page.querySelector("#dedi-empty-state");

    const resetButton = page.querySelector("#dedi-reset");

    const emptyResetButton = page.querySelector("#dedi-empty-reset");

    const showMoreButton = page.querySelector("#dedi-show-more");


    /* ======================================================
       FILTER STATE
       ====================================================== */

    const DEFAULT_VISIBLE = 6;

    const state = {
        brand: "all",
        ram: 0,
        storage: "all",
        budget: 0,
        search: "",
        sort: "default",
        expanded: false
    };


    /* ======================================================
       CACHE SERVER DATA
       ====================================================== */

    const servers = serverRows.map((row) => ({

        element: row,

        brand: row.dataset.brand || "",

        ram: Number(row.dataset.ram),

        storage: row.dataset.storage || "",

        price: Number(row.dataset.price),

        cores: Number(row.dataset.cores),

        order: Number(row.dataset.order),

        search: (row.dataset.search || "").toLowerCase()

    }));


    /* ======================================================
       FILTER SERVERS
       ====================================================== */

    const getFilteredServers = () => {

        return servers.filter((server) => {

            const matchesBrand =

                state.brand === "all" ||

                server.brand === state.brand;


            const matchesRam =

                server.ram >= state.ram;


            const matchesStorage =

                state.storage === "all" ||

                server.storage === state.storage;


            const matchesBudget =

                state.budget === 0 ||

                server.price <= state.budget;


            const searchWords = state.search
                .split(/\s+/)
                .filter(Boolean);


            const matchesSearch = searchWords.every(
                (word) => server.search.includes(word)
            );


            return (

                matchesBrand &&

                matchesRam &&

                matchesStorage &&

                matchesBudget &&

                matchesSearch

            );

        });

    };


    /* ======================================================
       SORT SERVERS
       ====================================================== */

    const sortServers = (items) => {

        const sorted = [...items];

        switch (state.sort) {

            case "price-asc":

                sorted.sort(
                    (a, b) => a.price - b.price
                );

                break;


            case "price-desc":

                sorted.sort(
                    (a, b) => b.price - a.price
                );

                break;


            case "ram-desc":

                sorted.sort(

                    (a, b) =>

                        b.ram - a.ram ||

                        a.price - b.price

                );

                break;


            case "cores-desc":

                sorted.sort(

                    (a, b) =>

                        b.cores - a.cores ||

                        a.price - b.price

                );

                break;


            default:

                sorted.sort(
                    (a, b) => a.order - b.order
                );

        }

        return sorted;

    };


    /* ======================================================
       UPDATE BRAND BUTTONS
       ====================================================== */

    const updateBrandButtons = () => {

        brandButtons.forEach((button) => {

            const active =

                button.dataset.dediBrand === state.brand;

            button.classList.toggle(
                "is-active",
                active
            );

            button.setAttribute(
                "aria-pressed",
                String(active)
            );

        });

    };


    /* ======================================================
       RENDER SERVER TABLE
       ====================================================== */

    const render = () => {

        const matchingServers = sortServers(
            getFilteredServers()
        );


        const visibleServers = state.expanded

            ? matchingServers

            : matchingServers.slice(0, DEFAULT_VISIBLE);


        /* Hide all server rows first */

        servers.forEach((server) => {

            server.element.hidden = true;

        });


        /* Reorder visible server rows */

        const fragment = document.createDocumentFragment();


        visibleServers.forEach((server) => {

            server.element.hidden = false;

            fragment.appendChild(server.element);

        });


        /* Keep the empty state at the bottom */

        tableBody.insertBefore(
            fragment,
            emptyState || null
        );


        /* Update result count */

        if (resultCount) {

            if (matchingServers.length === 0) {

                resultCount.textContent =
                    "No matching servers";

            } else {

                resultCount.textContent =

                    `Showing ${visibleServers.length} of ` +

                    `${matchingServers.length} server configurations`;

            }

        }


        /* Empty state */

        if (emptyState) {

            emptyState.hidden =
                matchingServers.length !== 0;

        }


        /* Show more / show less */

        if (showMoreButton) {

            showMoreButton.hidden =

                matchingServers.length <= DEFAULT_VISIBLE;


            showMoreButton.setAttribute(

                "aria-expanded",

                String(state.expanded)

            );


            const label = showMoreButton.querySelector(
                "span"
            );


            if (label) {

                label.textContent = state.expanded

                    ? "Show Fewer Servers"

                    : `View All ${matchingServers.length} Servers`;

            }

        }


        updateBrandButtons();

    };


    /* ======================================================
       FILTER CHANGE HELPER
       ====================================================== */

    const handleFilterChange = () => {

        state.expanded = false;

        render();

    };


    /* ======================================================
       PROCESSOR BRAND EVENTS
       ====================================================== */

    brandButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const brand = button.dataset.dediBrand;

            if (!["all", "intel", "amd"].includes(brand)) {

                return;

            }

            state.brand = brand;

            handleFilterChange();

        });

    });


    /* ======================================================
       RAM FILTER
       ====================================================== */

    ramFilter?.addEventListener("change", () => {

        state.ram = Number(ramFilter.value) || 0;

        handleFilterChange();

    });


    /* ======================================================
       STORAGE FILTER
       ====================================================== */

    storageFilter?.addEventListener("change", () => {

        state.storage = storageFilter.value;

        handleFilterChange();

    });


    /* ======================================================
       BUDGET FILTER
       ====================================================== */

    budgetFilter?.addEventListener("change", () => {

        state.budget = Number(budgetFilter.value) || 0;

        handleFilterChange();

    });


    /* ======================================================
       LIVE SEARCH
       ====================================================== */

    searchInput?.addEventListener("input", () => {

        state.search = searchInput.value
            .trim()
            .toLowerCase();

        handleFilterChange();

    });


    /* ======================================================
       SORTING
       ====================================================== */

    sortFilter?.addEventListener("change", () => {

        state.sort = sortFilter.value;

        render();

    });


    /* ======================================================
       SHOW MORE / SHOW LESS
       ====================================================== */

    showMoreButton?.addEventListener("click", () => {

        state.expanded = !state.expanded;

        render();

    });


    /* ======================================================
       RESET FILTERS
       ====================================================== */

    const resetFilters = () => {

        state.brand = "all";

        state.ram = 0;

        state.storage = "all";

        state.budget = 0;

        state.search = "";

        state.sort = "default";

        state.expanded = false;


        if (ramFilter) ramFilter.value = "0";

        if (storageFilter) storageFilter.value = "all";

        if (budgetFilter) budgetFilter.value = "0";

        if (searchInput) searchInput.value = "";

        if (sortFilter) sortFilter.value = "default";


        render();

    };


    resetButton?.addEventListener(

        "click",

        resetFilters

    );


    emptyResetButton?.addEventListener(

        "click",

        resetFilters

    );


    /* ======================================================
       INITIALIZE
       ====================================================== */

    render();

});