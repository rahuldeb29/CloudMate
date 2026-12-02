/*
| Page theme behaviour (config/theme.php). Loaded on inner pages only.
|  1. Plan builder (Cloud Servers)     4. Plan finder (Shared Hosting)
|  2. Rack picker (Colocation)        5. Count-up numbers (stat strip)
|  3. SSL finder (SSL Certificates)   6. Card scenes on touch screens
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

// 4. PLAN FINDER (Shared Hosting): websites, mailboxes and storage -> the smallest plan that covers all three
cmEach("[data-pf]", function (box) {
    var plans = JSON.parse(box.getAttribute("data-pf"));
    var max = +box.getAttribute("data-pf-max");
    var range = box.querySelector("[data-pf-range]");
    var rungs = box.querySelectorAll("[data-pf-rung]");
    var result = box.querySelector(".cm-pf-result");
    var lastPick = 0;

    function checked(name) {
        return +box.querySelector('[name="' + name + '"]:checked').value;
    }

    function update() {
        var sites = +range.value;
        var mail = checked("cm-pf-mail");
        var disk = checked("cm-pf-disk");
        var pick = plans.length - 1;
        for (var i = 0; i < plans.length; i++) {
            if (plans[i].sites >= sites && plans[i].mail >= mail && plans[i].disk >= disk) { pick = i; break; }
        }
        var p = plans[pick];

        cmSetText(box, "[data-pf-sites]", sites >= max ? max - 1 + "+" : String(sites));
        range.style.setProperty("--fill", ((sites - 1) / (max - 1)) * 100 + "%");
        Array.prototype.forEach.call(rungs, function (r, i) {
            r.classList.toggle("is-on", i === pick);
            r.classList.toggle("is-past", i < pick);
        });
        box.querySelector('[data-pf-step="-1"]').disabled = sites <= 1;
        box.querySelector('[data-pf-step="1"]').disabled = sites >= max;

        cmSetText(box, "[data-pf-name]", p.name);
        cmSetText(box, "[data-pf-text]", p.text);
        cmSetText(box, "[data-pf-price]", p.price);
        ["sitesText", "mailText", "diskText", "resources"].forEach(function (k) { cmSetText(box, '[data-pf-field="' + k + '"]', p[k]); });
        box.querySelector("[data-pf-link]").href = p.url;

        var next = plans[pick + 1];
        var nextLine = box.querySelector("[data-pf-next]");
        nextLine.hidden = !next;
        if (next) {
            cmSetText(box, "[data-pf-next-name]", next.name);
            cmSetText(box, "[data-pf-next-detail]", next.sitesText + ", " + next.price + "/month");
        }

        if (pick !== lastPick) {
            result.classList.remove("is-change");
            void result.offsetWidth; // restart the highlight
            result.classList.add("is-change");
            lastPick = pick;
        }
    }

    range.addEventListener("input", update);
    box.addEventListener("change", update);
    Array.prototype.forEach.call(box.querySelectorAll("[data-pf-step]"), function (b) {
        b.addEventListener("click", function () {
            range.value = Math.min(max, Math.max(1, +range.value + +b.getAttribute("data-pf-step")));
            update();
        });
    });
    update();
});

// 5. COUNT-UP: numbers in the stat strip count up once when they come into view.
// Only plain numbers animate (₹4,248.00, 16 GB, 99.99%); words and "24/7" stay as they are.
(function () {
    if (!("IntersectionObserver" in window)) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    var pattern = /^(\D*?)(\d[\d,]*(?:\.\d+)?)(.*)$/;

    function run(el) {
        var text = el.getAttribute("data-count");
        var m = text.match(pattern);
        // Plain figures only (₹944, 16 GB, 99.99%); phrases like "1U to 5U" stay as they are
        if (!m || text.indexOf("/") !== -1 || !/^\s?[A-Za-z%+]{0,5}$/.test(m[3])) return;
        var target = parseFloat(m[2].replace(/,/g, ""));
        var decimals = (m[2].split(".")[1] || "").length;
        var commas = m[2].indexOf(",") !== -1 || target >= 1000;
        var start = null;
        var duration = 1100;

        function frame(now) {
            if (start === null) start = now;
            var t = Math.min(1, (now - start) / duration);
            var eased = 1 - Math.pow(1 - t, 3);
            var value = (target * eased).toFixed(decimals);
            if (commas) value = Number(value).toLocaleString("en-US", { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
            el.textContent = m[1] + value + m[3];
            if (t < 1) requestAnimationFrame(frame);
            else el.textContent = text;
        }
        requestAnimationFrame(frame);
    }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            run(entry.target);
        });
    }, { threshold: 0.4 });

    cmEach(".cm-stat strong[data-count]", function (el) { observer.observe(el); });
})();

// 6. CARD SCENES: on touch screens (no hover) a card's background scene plays
// while the card is in view (components/card-scene.blade.php)
(function () {
    if (!("IntersectionObserver" in window)) return;
    if (window.matchMedia("(hover: hover)").matches) return;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            entry.target.classList.toggle("is-playing", entry.isIntersecting);
        });
    }, { threshold: 0.6 });
    cmEach(".cm-scene-card", function (card) { observer.observe(card); });
})();
