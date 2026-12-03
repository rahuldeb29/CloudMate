/* =============================================================================
   COMPARISON TABLES ON PHONES AND SMALL TABLETS (up to 860px wide)
   Styles: public/assets/css/compare-mobile.css. Loaded on every page by
   layouts/app.blade.php. Nothing changes on wider screens.

   The site has two kinds of table, and each gets its own phone layout:

   1. PLAN TABLES: plans side by side as columns (Shared, WordPress, Cloud,
      VPS, Reseller, SSL, Compare Plans...). On a phone they were 2-3 screens
      wide. Now a "Compare [plan] vs [plan]" picker sits above the table and
      only the feature column plus the two chosen plans are shown, so the
      table fits the screen without sideways swiping. It starts with the
      first plan and the recommended one.

   2. LIST TABLES: one server or plan per row, with many spec columns
      (Dedicated servers, VPS India, Windows hosting, UK VPS...). On a phone
      each row becomes a card: the name on top, then "Label: value" lines
      (labels come from the table's header), then the Order button.

   To add a table: put its selector in PLAN_TABLES or LIST_TABLES below.
   Tables with only two plans already fit and are left alone.
============================================================================= */
(function () {
    "use strict";

    var PLAN_TABLES = [
        ".cmsh-compare-table",      // Shared Hosting
        ".cmwp-compare-table",      // WordPress Hosting
        ".cmcloud-table",           // Cloud Hosting
        ".cmvps-compare-table",     // VPS Hosting
        ".cmres-table",             // Reseller Hosting
        ".cmdedi-compare-table",    // Dedicated: VPS vs Cloud vs Dedicated
        ".cmds-table:not(.cmpp-all-table)" // SSL, Compare Plans, Reseller Plans, product pages
    ].join(",");

    var LIST_TABLES = [
        ".cmdedi-server-table",     // Dedicated server list
        ".cmpp-all-table"           // Product pages: VPS India, UK VPS, Windows hosting...
    ].join(",");

    var phone = window.matchMedia("(max-width: 860px)");

    // ---- shared helpers -------------------------------------------------------

    function clean(text) {
        return (text || "").replace(/\s+/g, " ").trim();
    }

    // Column position of each cell, counting colspans
    function cellsByColumn(row) {
        var col = 0;
        return Array.prototype.map.call(row.cells, function (cell) {
            var at = col;
            col += cell.colSpan || 1;
            return { cell: cell, col: at, span: cell.colSpan || 1 };
        });
    }

    // ---- 1. PLAN TABLES ---------------------------------------------------------

    function planName(cell) {
        var named = cell.querySelector('[class*="plan-name"], strong, h3');
        return clean((named || cell).textContent.replace(/Recommended|Most popular/gi, ""));
    }

    function setUpPlanTable(table) {
        var head = table.tHead && table.tHead.rows[0];
        if (!head || head.cells.length < 4) return; // two plans or fewer already fit

        var total = cellsByColumn(head).reduce(function (n, c) { return n + c.span; }, 0);
        var plans = Array.prototype.slice.call(head.cells, 1).map(function (cell, i) {
            return {
                col: i + 1,
                name: planName(cell),
                pick: /recommend|popular|is-pick/i.test(cell.className + " " + cell.innerHTML.slice(0, 200))
            };
        });

        // Start with the first plan and the recommended one (or the second plan)
        var picked = plans.filter(function (p) { return p.pick; })[0];
        var a = plans[0].col;
        var b = picked && picked.col !== a ? picked.col : plans[1].col;

        // The picker
        var id = "cm-cmp-" + Math.random().toString(36).slice(2, 8);
        var bar = document.createElement("div");
        bar.className = "cm-cmp-pick";
        bar.setAttribute("role", "group");
        bar.setAttribute("aria-label", "Choose two plans to compare");
        bar.innerHTML =
            '<p class="cm-cmp-title">Compare two plans</p>' +
            '<div class="cm-cmp-row">' +
            '<label class="cm-cmp-field"><span class="cm-cmp-sr">First plan</span><select id="' + id + '-a"></select></label>' +
            '<span class="cm-cmp-vs" aria-hidden="true">vs</span>' +
            '<label class="cm-cmp-field"><span class="cm-cmp-sr">Second plan</span><select id="' + id + '-b"></select></label>' +
            "</div>";
        var selects = bar.querySelectorAll("select");
        Array.prototype.forEach.call(selects, function (select) {
            plans.forEach(function (p) {
                var option = document.createElement("option");
                option.value = p.col;
                option.textContent = p.name;
                select.appendChild(option);
            });
        });

        // Insert the picker above the table's scroll box
        var box = table.parentElement;
        box.parentElement.insertBefore(bar, box);

        // "Swipe horizontally" hints near the table are not needed with the picker
        var section = table.closest("section") || box.parentElement;
        var hints = Array.prototype.filter.call(section.querySelectorAll("p, div, span"), function (el) {
            return !el.querySelector("table, p, div") && /swipe/i.test(el.textContent);
        });

        var colgroup = table.querySelector("colgroup");
        var colgroupNext = colgroup ? colgroup.nextSibling : null;

        function apply() {
            var on = phone.matches;
            bar.hidden = !on;
            table.classList.toggle("cm-cmp-on", on);
            box.classList.toggle("cm-cmp-box", on);
            hints.forEach(function (h) { h.classList.toggle("cm-cmp-hide", on); });

            // Fixed column widths would keep the hidden columns' space
            if (colgroup) {
                if (on && colgroup.parentNode) table.removeChild(colgroup);
                if (!on && !colgroup.parentNode) table.insertBefore(colgroup, colgroupNext || table.firstChild);
            }

            var show = [0, a, b];
            Array.prototype.forEach.call(table.rows, function (row) {
                cellsByColumn(row).forEach(function (c) {
                    if (c.span >= total) {
                        // A full-width row (group heading): span only the shown columns
                        if (!c.cell.hasAttribute("data-cm-span")) c.cell.setAttribute("data-cm-span", c.span);
                        c.cell.colSpan = on ? 3 : +c.cell.getAttribute("data-cm-span");
                        return;
                    }
                    c.cell.classList.toggle("cm-cmp-off", on && show.indexOf(c.col) === -1);
                });
            });
        }

        function choose() {
            var na = +selects[0].value;
            var nb = +selects[1].value;
            // The same plan twice: swap, so two different plans are always shown
            if (na === nb) {
                if (na === a) { na = b; } else { nb = a; }
            }
            // Keep the table's left-to-right order
            a = Math.min(na, nb);
            b = Math.max(na, nb);
            selects[0].value = a;
            selects[1].value = b;
            apply();
        }

        selects[0].value = a;
        selects[1].value = b;
        Array.prototype.forEach.call(selects, function (s) { s.addEventListener("change", choose); });
        phone.addEventListener ? phone.addEventListener("change", apply) : phone.addListener(apply);
        apply();
    }

    // ---- 2. LIST TABLES ---------------------------------------------------------

    function setUpListTable(table) {
        var head = table.tHead && table.tHead.rows[0];
        if (!head) return;
        var labels = cellsByColumn(head).map(function (c) { return clean(c.cell.textContent); });

        Array.prototype.forEach.call(table.tBodies, function (body) {
            Array.prototype.forEach.call(body.rows, function (row) {
                cellsByColumn(row).forEach(function (c) {
                    if (c.span > 1) return;
                    var label = labels[c.col];
                    // The first cell is the card's title; a button cell needs no label
                    if (c.col === 0 || !label || c.cell.querySelector("a, button, .cmpp-sold-out")) {
                        c.cell.classList.add(c.col === 0 ? "cm-list-title" : "cm-list-action");
                    } else {
                        c.cell.setAttribute("data-label", label);
                    }
                });
            });
        });
        table.classList.add("cm-list");
        table.parentElement.classList.add("cm-list-box");
    }

    function init() {
        Array.prototype.forEach.call(document.querySelectorAll(PLAN_TABLES), setUpPlanTable);
        Array.prototype.forEach.call(document.querySelectorAll(LIST_TABLES), setUpListTable);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
