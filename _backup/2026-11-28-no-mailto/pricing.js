/**
 * CloudMate pricing
 * One script for every Monthly / Yearly price toggle and the custom
 * resource configurator. Pages describe their behaviour with data-*
 * attributes, so no page-specific code lives here.
 *
 * Replaces (copies kept in _backup/2026-11-25-pricing-merge):
 *   pricing.js (home), shared-hosting.js, wordpress-hosting.js,
 *   vps-hosting.js, reseller-hosting.js, cloud-hosting.js, vps-configurator.js
 *
 * ---------------------------------------------------------------------
 * PRICE TOGGLE HOOKS
 * ---------------------------------------------------------------------
 * [data-pricing]                    Wraps one group of plans (and its compare table).
 *     data-default="monthly|yearly" Billing period shown first (default monthly).
 *     data-format="..."             number    1,319        (no ₹ symbol, no decimals)
 *                                   inr-fixed ₹70.80       (always 2 decimals)
 *                                   inr-whole ₹149         (whole rupees)
 *                                   inr       ₹499 / ₹399.20 (decimals only when needed)
 * [data-billing-option="monthly|yearly"]   Toggle buttons (.is-active + aria-pressed).
 * [data-plan-card="key"]            One plan. data-monthly, data-yearly (price shown
 *                                   for each period), data-yearly-total (optional,
 *                                   otherwise data-yearly x 12), data-monthly-url,
 *                                   data-yearly-url. A card without prices (Custom)
 *                                   only gets its billing label updated.
 *   [data-plan-price]               Price text.
 *   [data-plan-period]              Text from data-text-monthly / data-text-yearly.
 *   [data-plan-billing]             "Billed Monthly" / "Billed ₹X yearly" + .is-yearly.
 *   [data-plan-billing="label"]     "Billed Monthly" / "Billed Yearly" only.
 *   [data-plan-saving]              "Save X%" badge, shown on yearly when there is a saving.
 *   [data-plan-renewal]             Kept hidden until renewal prices are supplied.
 *   [data-plan-checkout]            href = monthly / yearly URL, or, with data-mailto and
 *                                   data-mailto-subject, a mailto link ({billing} = Monthly|Yearly).
 *   [data-select-plan="key"]        Fires a "cloudmate:plan-selected" event.
 * [data-compare-price="key"]        Compare-table price. Optional data-suffix ("/mo"),
 *                                   data-title-monthly / data-title-yearly.
 * [data-compare-checkout="key"]     Compare-table link, same URLs as the card.
 * [data-billing-text]               Text from data-text-monthly / data-text-yearly.
 * [data-billing-announce]           Same, but only after a click (screen-reader message).
 * [data-tooltip="..."]              Adds a "?" info button (styled by pricing.css).
 *
 * ---------------------------------------------------------------------
 * CONFIGURATOR HOOKS
 * ---------------------------------------------------------------------
 * [data-configurator]               data-base-price, data-rate-cpu, data-rate-ram,
 *                                   data-rate-storage, data-rate-bandwidth,
 *                                   data-yearly-discount (0.2 = 20%), data-enquiry-email,
 *                                   data-enquiry-subject, data-enquiry-lines (JSON array).
 *   [data-config-resource="cpu"]    Range slider (data-unit="vCPU").
 *   [data-config-output="cpu"]      Shows "4 vCPU".
 *   [data-config-os]                Operating-system radio buttons.
 *   [data-config-billing="monthly|yearly"]  Billing buttons.
 *   [data-config-price]             Monthly (equivalent) estimate.
 *   [data-config-note]              data-text-monthly / data-text-yearly with {total}.
 *   [data-config-summary="..."]     Template, e.g. "{ram} GB RAM" or "{os}".
 *   [data-config-enquiry]           Link that becomes a mailto with the configuration.
 * Placeholders: {cpu} {ram} {storage} {bandwidth} {os} {billing} {monthly} {total}
 */

(() => {
    "use strict";

    const PERIODS = ["monthly", "yearly"];

    /* ==================================================================
       SHARED HELPERS
       ================================================================== */

    const round2 = (amount) => Math.round(amount * 100) / 100;

    const toNumber = (value) =>
        value === undefined || value === "" ? NaN : Number(value);

    function formatPrice(amount, format) {
        const number = Number(amount);

        if (format === "number") {
            return new Intl.NumberFormat("en-IN", { maximumFractionDigits: 0 }).format(number);
        }

        const options = { style: "currency", currency: "INR" };

        if (format === "inr-fixed") {
            options.minimumFractionDigits = 2;
            options.maximumFractionDigits = 2;
        } else if (format === "inr-whole") {
            options.maximumFractionDigits = 0;
        } else {
            options.minimumFractionDigits = Number.isInteger(number) ? 0 : 2;
            options.maximumFractionDigits = 2;
        }

        return new Intl.NumberFormat("en-IN", options).format(number);
    }

    // Picks data-text-monthly / data-text-yearly for the given period.
    const periodText = (element, period) =>
        element.dataset[period === "yearly" ? "textYearly" : "textMonthly"] ?? "";

    const fill = (template, values) =>
        template.replace(/\{(\w+)\}/g, (match, key) => (key in values ? values[key] : match));

    function setActiveButtons(buttons, period, attribute) {
        buttons.forEach((button) => {
            const active = button.dataset[attribute] === period;
            button.classList.toggle("is-active", active);
            button.setAttribute("aria-pressed", String(active));
        });
    }

    /* ==================================================================
       PRICE TOGGLE
       ================================================================== */

    function readPlan(card) {
        const monthly = toNumber(card.dataset.monthly);
        const yearly = toNumber(card.dataset.yearly);
        const hasPrices = Number.isFinite(monthly) && Number.isFinite(yearly) && monthly >= 0 && yearly >= 0;
        const total = toNumber(card.dataset.yearlyTotal);

        return {
            key: card.dataset.planCard,
            card,
            hasPrices,
            monthly: hasPrices ? monthly : null,
            yearly: hasPrices ? yearly : null,
            yearlyTotal: Number.isFinite(total) ? total : hasPrices ? round2(yearly * 12) : null,
            monthlyUrl: card.dataset.monthlyUrl,
            yearlyUrl: card.dataset.yearlyUrl
        };
    }

    function yearlySaving(plan) {
        const regular = plan.monthly * 12;

        if (!plan.hasPrices || regular <= 0) return 0;

        return Math.max(0, Math.round(((regular - plan.yearlyTotal) / regular) * 100));
    }

    function updateCard(plan, period, format) {
        const { card } = plan;
        const isYearly = period === "yearly";
        const billing = card.querySelector("[data-plan-billing]");

        // "label" billing text needs no prices, so Custom plans get it too.
        if (billing && billing.dataset.planBilling === "label") {
            billing.textContent = isYearly ? "Billed Yearly" : "Billed Monthly";
        }

        if (!plan.hasPrices) return;

        const price = isYearly ? plan.yearly : plan.monthly;
        const url = isYearly ? plan.yearlyUrl : plan.monthlyUrl;

        card.querySelectorAll("[data-plan-price]").forEach((element) => {
            element.textContent = formatPrice(price, format);
        });

        card.querySelectorAll("[data-plan-period]").forEach((element) => {
            element.textContent = periodText(element, period);
        });

        if (billing && billing.dataset.planBilling !== "label") {
            billing.textContent = isYearly
                ? `Billed ${formatPrice(plan.yearlyTotal, format)} yearly`
                : "Billed Monthly";
            billing.classList.toggle("is-yearly", isYearly);
        }

        const saving = card.querySelector("[data-plan-saving]");
        if (saving) {
            const percent = yearlySaving(plan);
            const show = isYearly && percent > 0;
            saving.textContent = show ? `Save ${percent}%` : "";
            saving.hidden = !show;
        }

        // Renewal prices have not been supplied; keep hidden until verified.
        const renewal = card.querySelector("[data-plan-renewal]");
        if (renewal) {
            renewal.hidden = true;
            renewal.textContent = "";
        }

        card.querySelectorAll("[data-plan-checkout]").forEach((link) => {
            if (link.dataset.mailto) {
                const subject = fill(link.dataset.mailtoSubject || "", {
                    billing: isYearly ? "Yearly" : "Monthly"
                });
                link.href = `mailto:${link.dataset.mailto}?subject=${encodeURIComponent(subject)}`;
            } else if (url) {
                link.setAttribute("href", url);
            }
        });
    }

    function setupTooltips(scope) {
        const buttons = [];

        scope.querySelectorAll("[data-tooltip]:not(.feature-info)").forEach((item) => {
            const description = item.dataset.tooltip;
            if (!description) return;

            const button = document.createElement("button");
            button.type = "button";
            button.className = "feature-info";
            button.textContent = "?";
            button.dataset.tooltip = description;
            button.setAttribute("aria-label", `More information: ${description}`);
            button.setAttribute("aria-expanded", "false");

            item.appendChild(button);
            buttons.push(button);
        });

        if (!buttons.length) return;

        const closeAll = () => buttons.forEach((button) => button.setAttribute("aria-expanded", "false"));

        scope.addEventListener("click", (event) => {
            const button = event.target.closest(".feature-info");

            if (!button) {
                closeAll();
                return;
            }

            const wasOpen = button.getAttribute("aria-expanded") === "true";
            closeAll();
            button.setAttribute("aria-expanded", String(!wasOpen));
        });

        document.addEventListener("click", (event) => {
            if (!scope.contains(event.target)) closeAll();
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") closeAll();
        });
    }

    function initPricing(scope) {
        if (scope.dataset.pricingReady) return;
        scope.dataset.pricingReady = "true";

        const format = scope.dataset.format || "inr";
        const buttons = scope.querySelectorAll("[data-billing-option]");
        const plans = new Map();

        scope.querySelectorAll("[data-plan-card]").forEach((card) => {
            const plan = readPlan(card);
            plans.set(plan.key, plan);
        });

        let current = PERIODS.includes(scope.dataset.default) ? scope.dataset.default : "monthly";

        function update(period, announce) {
            if (!PERIODS.includes(period)) return;

            const isYearly = period === "yearly";
            current = period;
            scope.dataset.billing = period;

            setActiveButtons(buttons, period, "billingOption");
            plans.forEach((plan) => updateCard(plan, period, format));

            scope.querySelectorAll("[data-compare-price]").forEach((element) => {
                const plan = plans.get(element.dataset.comparePrice);
                if (!plan || !plan.hasPrices) return;

                element.textContent =
                    formatPrice(isYearly ? plan.yearly : plan.monthly, format) + (element.dataset.suffix || "");

                if (element.dataset.titleMonthly || element.dataset.titleYearly) {
                    element.title = isYearly ? element.dataset.titleYearly : element.dataset.titleMonthly;
                }
            });

            scope.querySelectorAll("[data-compare-checkout]").forEach((link) => {
                const plan = plans.get(link.dataset.compareCheckout);
                const url = plan && (isYearly ? plan.yearlyUrl : plan.monthlyUrl);
                if (url) link.setAttribute("href", url);
            });

            scope.querySelectorAll("[data-billing-text]").forEach((element) => {
                element.textContent = periodText(element, period);
            });

            if (announce) {
                scope.querySelectorAll("[data-billing-announce]").forEach((element) => {
                    element.textContent = periodText(element, period);
                });
            }
        }

        buttons.forEach((button) => {
            button.addEventListener("click", () => update(button.dataset.billingOption, true));
        });

        scope.querySelectorAll("[data-select-plan]").forEach((button) => {
            button.addEventListener("click", () => {
                const plan = plans.get(button.dataset.selectPlan);
                if (!plan) return;

                const selection = {
                    plan: plan.key,
                    billingPeriod: current,
                    price: plan[current],
                    currency: "INR"
                };

                scope.dispatchEvent(new CustomEvent("cloudmate:plan-selected", { bubbles: true, detail: selection }));
                console.info("CloudMate plan selected:", selection);
            });
        });

        setupTooltips(scope);
        update(current, false);
    }

    /* ==================================================================
       CUSTOM RESOURCE CONFIGURATOR
       ================================================================== */

    function initConfigurator(root) {
        if (root.dataset.configuratorReady) return;
        root.dataset.configuratorReady = "true";

        const rate = (name) => Number(root.dataset[name]) || 0;
        const rates = {
            base: rate("basePrice"),
            cpu: rate("rateCpu"),
            ram: rate("rateRam"),
            storage: rate("rateStorage"),
            bandwidth: rate("rateBandwidth"),
            discount: rate("yearlyDiscount")
        };

        let lines = [];
        try {
            lines = JSON.parse(root.dataset.enquiryLines || "[]");
        } catch (error) {
            lines = [];
        }

        const sliders = root.querySelectorAll("[data-config-resource]");
        const billingButtons = root.querySelectorAll("[data-config-billing]");
        const osOptions = root.querySelectorAll("[data-config-os]");
        const state = { cpu: 0, ram: 0, storage: 0, bandwidth: 0, os: "", billing: "monthly" };

        function calculate() {
            const monthly =
                rates.base +
                state.cpu * rates.cpu +
                state.ram * rates.ram +
                state.storage * rates.storage +
                state.bandwidth * rates.bandwidth;

            const isYearly = state.billing === "yearly";
            const perMonth = round2(isYearly ? monthly * (1 - rates.discount) : monthly);

            return { monthly: perMonth, total: isYearly ? round2(perMonth * 12) : perMonth };
        }

        function readSlider(slider) {
            const key = slider.dataset.configResource;
            const value = Number(slider.value);
            const unit = slider.dataset.unit;

            if (!(key in state) || !Number.isFinite(value)) return;

            state[key] = value;

            const output = root.querySelector(`[data-config-output="${key}"]`);
            if (output) output.textContent = `${value} ${unit}`;

            slider.setAttribute("aria-valuetext", `${value} ${unit}`);

            const min = Number(slider.min);
            const max = Number(slider.max);
            const progress = max > min ? ((value - min) / (max - min)) * 100 : 0;
            slider.style.setProperty("--progress", `${Math.max(0, Math.min(100, progress))}%`);
        }

        // Store-plan mode (VPS page): match the selection to the cheapest real plan
        // that meets every resource, and link the order button to its cart page.
        let storePlans = [];
        try {
            storePlans = JSON.parse(root.dataset.storePlans || "[]");
        } catch (error) {
            storePlans = [];
        }

        function findPlan() {
            return storePlans
                .filter((plan) =>
                    plan.cpu >= state.cpu &&
                    plan.ram >= state.ram &&
                    plan.storage >= state.storage &&
                    (plan.traffic === null || plan.traffic >= state.bandwidth))
                .sort((a, b) => a.price - b.price)[0] || null;
        }

        function setText(selector, text) {
            root.querySelectorAll(selector).forEach((element) => {
                element.textContent = text;
            });
        }

        function renderStorePlan() {
            const plan = findPlan();
            const values = { ...state, traffic: `${state.bandwidth} TB`, name: plan ? plan.name : "" };

            root.querySelectorAll("[data-config-summary]").forEach((element) => {
                element.textContent = fill(element.dataset.configSummary, values);
            });

            root.querySelectorAll("[data-config-match-text]").forEach((element) => {
                element.textContent = plan ? element.dataset.textMatch : element.dataset.textNone;
            });

            setText("[data-config-match-name]", plan ? plan.name : "Custom VPS");
            setText("[data-config-price]", plan ? formatPrice(plan.price, "inr") : "Custom quote");
            root.querySelectorAll("[data-config-price-unit], [data-config-price-note]").forEach((element) => {
                element.hidden = !plan;
            });

            root.querySelectorAll("[data-config-order]").forEach((link) => {
                link.setAttribute("href", plan ? plan.url : root.dataset.quoteUrl);
                const label = link.querySelector("[data-config-order-label]");
                if (label) label.textContent = fill(plan ? link.dataset.textOrder : link.dataset.textQuote, values);
            });

            root.querySelectorAll("[data-config-order-note]").forEach((element) => {
                element.textContent = plan ? element.dataset.textOrder : element.dataset.textQuote;
            });
        }

        function render() {
            if (storePlans.length) {
                renderStorePlan();
                return;
            }

            const price = calculate();
            const values = {
                ...state,
                billing: state.billing === "yearly" ? "Yearly" : "Monthly",
                monthly: formatPrice(price.monthly, "inr"),
                total: formatPrice(price.total, "inr")
            };

            root.querySelectorAll("[data-config-price]").forEach((element) => {
                element.textContent = values.monthly;
            });

            root.querySelectorAll("[data-config-note]").forEach((element) => {
                element.textContent = fill(periodText(element, state.billing), values);
            });

            root.querySelectorAll("[data-config-summary]").forEach((element) => {
                element.textContent = fill(element.dataset.configSummary, values);
            });

            setActiveButtons(billingButtons, state.billing, "configBilling");

            root.querySelectorAll("[data-config-enquiry]").forEach((link) => {
                const email = root.dataset.enquiryEmail;
                if (!email) return;

                const body = lines.map((line) => fill(line, values)).join("\n");
                link.href =
                    `mailto:${email}` +
                    `?subject=${encodeURIComponent(root.dataset.enquirySubject || "")}` +
                    `&body=${encodeURIComponent(body)}`;
            });
        }

        sliders.forEach((slider) => {
            slider.addEventListener("input", () => {
                readSlider(slider);
                render();
            });
        });

        billingButtons.forEach((button) => {
            button.addEventListener("click", () => {
                if (!PERIODS.includes(button.dataset.configBilling)) return;
                state.billing = button.dataset.configBilling;
                render();
            });
        });

        osOptions.forEach((option) => {
            option.addEventListener("change", () => {
                if (!option.checked) return;
                state.os = option.value;
                render();
            });
        });

        sliders.forEach(readSlider);

        const selectedOs = root.querySelector("[data-config-os]:checked");
        if (selectedOs) state.os = selectedOs.value;

        render();
    }

    /* ==================================================================
       START
       ================================================================== */

    function init() {
        document.querySelectorAll("[data-pricing]").forEach(initPricing);
        document.querySelectorAll("[data-configurator]").forEach(initConfigurator);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init, { once: true });
    } else {
        init();
    }

    // Pages opened with Livewire's wire:navigate don't fire DOMContentLoaded.
    document.addEventListener("livewire:navigated", init);
})();
