/*
| Page theme behaviour (config/theme.php). Loaded on inner pages only.
|  1. Plan builder (Cloud Servers)     4. Site fit (Shared Hosting)
|  2. Rack picker (Colocation)        5. Scroll reveal
|  3. SSL finder (SSL Certificates)
| Every widget is filled in on the server, so it still reads correctly without JavaScript.
*/

function cmEach(selector, fn) {
    Array.prototype.forEach.call(document.querySelectorAll(selector), fn);
}
function cmSetText(root, selector, text) {
    Array.prototype.forEach.call(root.querySelectorAll(selector), function (el) { el.textContent = text; });
}

// 1. PLAN BUILDER: the smallest plan that has at least the chosen vCores, memory and storage
cmEach("[data-builder]", function (box) {
    var plans = JSON.parse(box.getAttribute("data-builder"));
    var inputs = box.querySelectorAll("[data-builder-input]");

    function update() {
        var need = {};
        Array.prototype.forEach.call(inputs, function (input) {
            var values = JSON.parse(input.getAttribute("data-values"));
            var key = input.getAttribute("data-builder-input");
            need[key] = values[+input.value];
            cmSetText(box, '[data-builder-out="' + key + '"]', need[key] + input.getAttribute("data-unit"));
            input.style.setProperty("--fill", (input.max > 0 ? (input.value / input.max) * 100 : 0) + "%");
        });
        var plan = plans.filter(function (p) {
            return p.cpu >= need.cpu && p.ram >= need.ram && p.disk >= need.disk;
        }).sort(function (a, b) { return parseFloat(a.price.replace(/[^\d.]/g, "")) - parseFloat(b.price.replace(/[^\d.]/g, "")); })[0] || plans[plans.length - 1];

        cmSetText(box, "[data-builder-name]", plan.name);
        cmSetText(box, "[data-builder-price]", plan.price);
        ["cpuText", "ramText", "diskText"].forEach(function (k) { cmSetText(box, '[data-builder-spec="' + k + '"]', plan[k]); });
        box.querySelector("[data-builder-link]").href = plan.url;
        box.classList.remove("is-bump");
        void box.offsetWidth; // restart the little highlight animation
        box.classList.add("is-bump");
    }
    Array.prototype.forEach.call(inputs, function (input) { input.addEventListener("input", update); });
    update();
});

// 2. RACK PICKER: light up the chosen number of units
cmEach("[data-rack]", function (box) {
    var options = JSON.parse(box.getAttribute("data-rack"));
    var buttons = box.querySelectorAll("[data-rack-option]");
    var units = box.querySelectorAll(".cm-rack-units li");

    function pick(index) {
        var o = options[index];
        Array.prototype.forEach.call(buttons, function (b, i) { b.setAttribute("aria-checked", i === index ? "true" : "false"); });
        Array.prototype.forEach.call(units, function (li) { li.classList.toggle("is-used", +li.getAttribute("data-u") <= o.units); });
        cmSetText(box, "[data-rack-units]", o.units + "U");
        cmSetText(box, "[data-rack-plan]", o.name);
        cmSetText(box, "[data-rack-price]", o.price);
        cmSetText(box, "[data-rack-period]", o.period);
        cmSetText(box, "[data-rack-tag]", o.tag);
        cmSetText(box, "[data-rack-cta]", o.cta);
        box.querySelector("[data-rack-link]").href = o.url;
    }
    Array.prototype.forEach.call(buttons, function (b, i) {
        b.addEventListener("click", function () { pick(i); });
        b.addEventListener("keydown", function (e) {
            var step = e.key === "ArrowRight" || e.key === "ArrowDown" ? 1 : e.key === "ArrowLeft" || e.key === "ArrowUp" ? -1 : 0;
            if (!step) return;
            e.preventDefault();
            var next = (i + step + buttons.length) % buttons.length;
            buttons[next].focus();
            pick(next);
        });
    });
});

// 3. SSL FINDER: two answers -> certificate type; "See them" filters the catalogue below
cmEach("[data-finder]", function (box) {
    var types = JSON.parse(box.getAttribute("data-finder"));
    var link = box.querySelector("[data-finder-link]");

    function pick() {
        var scope = box.querySelector('[name="cm-finder-scope"]:checked').value;
        var trust = box.querySelector('[name="cm-finder-trust"]:checked').value;
        var key = scope === "subs" ? "wildcard" : scope === "many" ? "multi" : trust === "highest" ? "ev" : trust === "business" ? "ov" : "dv";
        var t = types[key];
        if (!t) return;
        cmSetText(box, "[data-finder-label]", t.label);
        cmSetText(box, "[data-finder-why]", t.why);
        cmSetText(box, "[data-finder-count]", t.count);
        cmSetText(box, "[data-finder-from]", t.from);
        link.setAttribute("data-type", key);
    }
    box.addEventListener("change", pick);
    link.addEventListener("click", function () {
        var filter = document.querySelector('[data-ssl-type="' + link.getAttribute("data-type") + '"]');
        if (filter) filter.click();
    });
    pick();
});

// 4. SITE FIT: the smallest shared plan for the number of websites
cmEach("[data-fit]", function (box) {
    var plans = JSON.parse(box.getAttribute("data-fit"));
    var max = +box.getAttribute("data-fit-max");
    var input = box.querySelector("[data-fit-input]");
    var sites = box.querySelectorAll("[data-fit-sites] span");
    var cards = box.querySelectorAll("[data-fit-plan]");

    function update() {
        var n = +input.value;
        cmSetText(box, "[data-fit-out]", n >= max ? max - 1 + "+" : String(n));
        input.style.setProperty("--fill", ((n - 1) / (max - 1)) * 100 + "%");
        Array.prototype.forEach.call(sites, function (s, i) { s.classList.toggle("is-on", i < n); });
        var pick = 0;
        while (pick < plans.length - 1 && plans[pick].sites < n) pick++;
        Array.prototype.forEach.call(cards, function (c, i) { c.classList.toggle("is-pick", i === pick); });
    }
    input.addEventListener("input", update);
    update();
});

// 5. SCROLL REVEAL: section headings and cards fade up as they come into view.
// The classes are added here, so without JavaScript everything simply shows.
(function () {
    if (!("IntersectionObserver" in window)) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    var main = document.getElementById("main-content");
    if (!main) return;

    // Headings, then cards (staggered within their row). The hero is left alone.
    var selectors = [
        "section:not(:first-child) [class$='-heading'], section:not(:first-child) [class*='-heading ']",
        "[class*='-feature-card']", ".cmds-feature", ".cmds-bento-card", ".cmcloud-feature", ".cmdedi-feature",
        ".cmds-step", ".cmco-link-card", "[class*='-plan-card']", ".cm-stat", ".cm-sig-card",
    ];
    var items = main.querySelectorAll(selectors.join(","));
    var fold = window.innerHeight;

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("is-in");
            observer.unobserve(entry.target);
        });
    }, { rootMargin: "0px 0px -8% 0px", threshold: 0.08 });

    items.forEach(function (el) {
        if (el.closest("[class*='-hero']")) return;
        if (el.getBoundingClientRect().top < fold) return; // already on screen: no animation
        var index = Array.prototype.indexOf.call(el.parentNode.children, el);
        el.style.setProperty("--reveal-delay", Math.min(index, 5) * 0.07 + "s");
        el.classList.add("cm-reveal");
        observer.observe(el);
    });
})();
