/*
| CARD SCENES (components/card-scene.blade.php)
|
| 1. Placement: before a card's scene first shows, the picture is fitted into the card's
|    free space so it never sits under the text, icons or buttons. It stays pinned to the
|    right edge and is shrunk until it clears the content; if even a small one would touch
|    the content, the card shows only the tint (class "cm-scene-none").
|    Measured again when the window is resized.
| 2. On touch screens (no hover) a card's scene plays while the card is in view.
*/
(function () {
    var PAD = 12;      // gap from the card's edges
    var GAP = 10;      // gap kept around the card's content
    var SLACK = 0.06;  // room for moving parts, as a share of the drawing's size
    var MIN_W = 60;    // smallest drawing worth showing, in px
    var MIN_H = 40;

    function contentRects(card) {
        var rects = [];
        var walker = document.createTreeWalker(card, NodeFilter.SHOW_TEXT);
        var node;
        while ((node = walker.nextNode())) {
            if (!node.textContent.trim()) continue;
            var parent = node.parentElement;
            if (!parent || parent.closest("svg")) continue;
            var range = document.createRange();
            range.selectNodeContents(node);
            Array.prototype.push.apply(rects, Array.prototype.slice.call(range.getClientRects()));
        }
        // Icons, images and controls, plus anything drawn as a visible box (buttons,
        // pills, panels): a background colour, a background image or a border.
        var cw = card.getBoundingClientRect();
        Array.prototype.forEach.call(card.querySelectorAll("*"), function (el) {
            if (el.closest(".cm-scene, .cm-scene-tint")) return;
            var tag = el.tagName.toLowerCase();
            var boxy = /^(i|img|picture|video|canvas|button|input|select|textarea|svg)$/.test(tag);
            if (!boxy) {
                var cs = getComputedStyle(el);
                var bg = cs.backgroundColor;
                boxy = (bg && bg !== "transparent" && !/rgba\(.*,\s*0\)$/.test(bg)) ||
                    cs.backgroundImage !== "none" ||
                    (parseFloat(cs.borderTopWidth) > 0 && cs.borderTopStyle !== "none" && !/rgba\(.*,\s*0\)$/.test(cs.borderTopColor));
            }
            if (!boxy) return;
            var r = el.getBoundingClientRect();
            if (!r.width || !r.height) return;
            // Skip wrappers that span most of the card (a background layer or a link around the whole card)
            if (r.width > cw.width * 0.9 && r.height > cw.height * 0.6) return;
            rects.push(r);
        });
        return rects;
    }

    // Extent of the finished drawing in viewBox units: every shape with its group
    // transforms applied, with the animations paused (base styles are the finished picture).
    function drawingBox(svg, skip) {
        svg.classList.add("cm-scene-measure");
        var box = null;
        try {
            var inv = svg.getScreenCTM().inverse();
            var pt = svg.createSVGPoint();
            Array.prototype.forEach.call(svg.querySelectorAll("rect, circle, ellipse, path, line, polyline, polygon, text, use"), function (el) {
                if (skip && skip.contains(el)) return;
                var b = el.getBBox();
                if (!b.width && !b.height) return;
                var m = inv.multiply(el.getScreenCTM());
                [[b.x, b.y], [b.x + b.width, b.y], [b.x, b.y + b.height], [b.x + b.width, b.y + b.height]].forEach(function (p) {
                    pt.x = p[0]; pt.y = p[1];
                    var q = pt.matrixTransform(m);
                    if (!box) box = { x: q.x, y: q.y, x2: q.x, y2: q.y };
                    box.x = Math.min(box.x, q.x); box.y = Math.min(box.y, q.y);
                    box.x2 = Math.max(box.x2, q.x); box.y2 = Math.max(box.y2, q.y);
                });
            });
        } catch (e) {
            box = null;
        }
        svg.classList.remove("cm-scene-measure");
        if (box) { box.width = box.x2 - box.x; box.height = box.y2 - box.y; }
        return box && box.width ? box : null;
    }

    function hits(box, rects) {
        for (var i = 0; i < rects.length; i++) {
            var r = rects[i];
            if (box.l < r.right + GAP && box.r > r.left - GAP && box.t < r.bottom + GAP && box.b > r.top - GAP) return true;
        }
        return false;
    }

    function place(card) {
        var svg = card.querySelector("svg.cm-scene");
        if (!svg) return;
        svg.removeAttribute("style");
        card.classList.remove("cm-scene-none");

        var vb = svg.viewBox.baseVal;
        // Faint background decorations (.sc-amb) don't count towards the picture's size;
        // they are dropped below if they would touch the content.
        var amb = svg.querySelector(":scope > .sc-amb");
        if (amb) amb.style.display = "";
        var bb = drawingBox(svg, amb);
        if (!bb || !vb.width) return;

        // The drawing's own extent in the viewBox, with room for moving parts
        var sx = bb.width * SLACK, sy = bb.height * SLACK;
        var x0 = Math.max(vb.x, bb.x - sx), y0 = Math.max(vb.y, bb.y - sy);
        var x1 = Math.min(vb.x + vb.width, bb.x + bb.width + sx), y1 = Math.min(vb.y + vb.height, bb.y + bb.height + sy);
        var dw = x1 - x0, dh = y1 - y0;

        var c = card.getBoundingClientRect();
        var rects = contentRects(card);
        var maxS = Math.min((c.width - PAD * 2) / dw, (c.height - PAD * 2) / dh, svg.classList.contains("cm-scene--mini") ? 1.15 : 1);
        var preferTop = svg.classList.contains("cm-scene--top") || !svg.classList.contains("cm-scene--mini");

        // Right-aligned spots, starting from the card's preferred corner. The spot nearest
        // that corner wins unless another fits a clearly bigger picture, so sibling cards match.
        var fits = [];
        var steps = 8;
        for (var k = 0; k <= steps; k++) {
            var f = preferTop ? k / steps : 1 - k / steps;
            var lo = 0, hi = maxS, s = 0;
            for (var it = 0; it < 14; it++) {
                var mid = (lo + hi) / 2;
                var w = dw * mid, h = dh * mid;
                var top = c.top + PAD + (c.height - PAD * 2 - h) * f;
                var box = { l: c.right - PAD - w, r: c.right - PAD, t: top, b: top + h };
                if (hits(box, rects)) hi = mid; else { s = mid; lo = mid; }
            }
            fits.push({ s: s, f: f });
        }
        var biggest = Math.max.apply(null, fits.map(function (x) { return x.s; }));
        var best = null;
        for (var j = 0; j < fits.length && !best; j++) {
            var big = dw * fits[j].s >= MIN_W && dh * fits[j].s >= MIN_H;
            if (big && fits[j].s >= biggest * 0.75) best = fits[j];
        }

        if (!best || dw * best.s < MIN_W || dh * best.s < MIN_H) {
            card.classList.add("cm-scene-none");
            return;
        }

        // Everything above is in screen pixels; a card can be scaled (slider side cards),
        // so convert to the card's own CSS pixels before applying.
        var k2 = card.offsetWidth ? c.width / card.offsetWidth : 1;
        var s2 = best.s, h2 = dh * s2;
        var drawTop = PAD + (c.height - PAD * 2 - h2) * best.f; // drawing's top, from the card's top
        // Size the whole SVG so that its drawing lands in that spot
        svg.style.cssText =
            "inset:auto;max-height:none;-webkit-mask-image:none;mask-image:none;" +
            "width:" + (vb.width * s2 / k2) + "px;height:" + (vb.height * s2 / k2) + "px;" +
            "left:" + ((c.width - PAD - (x1 - vb.x) * s2) / k2) + "px;" +
            "top:" + ((drawTop - (y0 - vb.y) * s2) / k2) + "px;";

        if (amb) {
            var a = amb.getBoundingClientRect();
            var outside = a.left < c.left || a.right > c.right || a.top < c.top || a.bottom > c.bottom;
            if (outside || hits({ l: a.left, r: a.right, t: a.top, b: a.bottom }, rects)) amb.style.display = "none";
        }
    }

    var cards = Array.prototype.slice.call(document.querySelectorAll(".cm-scene-card"));
    var placed = typeof WeakSet === "function" ? new WeakSet() : null;

    function ensure(card) {
        if (placed && placed.has(card)) return;
        place(card);
        if (placed) placed.add(card);
    }

    cards.forEach(function (card) {
        card.addEventListener("mouseenter", function () { ensure(card); });
        card.addEventListener("focusin", function () { ensure(card); });
    });

    var timer;
    window.addEventListener("resize", function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            placed = typeof WeakSet === "function" ? new WeakSet() : null;
            cards.forEach(function (card) {
                if (card.matches(":hover, :focus-within, .is-playing")) ensure(card);
            });
        }, 200);
    });

    // Touch screens: play while in view
    if (!("IntersectionObserver" in window)) return;
    if (window.matchMedia("(hover: hover)").matches) return;
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) ensure(entry.target);
            entry.target.classList.toggle("is-playing", entry.isIntersecting);
        });
    }, { threshold: 0.6 });
    cards.forEach(function (card) { observer.observe(card); });
})();
