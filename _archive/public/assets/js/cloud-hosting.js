"use strict";

document.addEventListener("DOMContentLoaded", () => {

    const page = document.querySelector(".cmcloud");

    if (!page) return;


    /* ======================================================
       CURRENCY FORMATTING
       ====================================================== */

    const formatPrice = (amount) => {

        return new Intl.NumberFormat("en-IN", {
            style: "currency",
            currency: "INR",
            minimumFractionDigits: Number.isInteger(amount) ? 0 : 2,
            maximumFractionDigits: 2
        }).format(amount);

    };

    const roundPrice = (amount) => {
        return Math.round(amount * 100) / 100;
    };


    /* ======================================================
       01. STANDARD CLOUD HOSTING PRICING
       ====================================================== */

    const billingButtons = page.querySelectorAll(
        "[data-cloud-billing]"
    );

    const planCards = page.querySelectorAll(
        "[data-cloud-plan]"
    );

    const comparePrices = page.querySelectorAll(
        "[data-cloud-compare-price]"
    );

    const compareBillingLabels = page.querySelectorAll(
        "[data-cloud-compare-billing]"
    );

    const compareCheckoutButtons = page.querySelectorAll(
        "[data-cloud-compare-checkout]"
    );

    const announcement = page.querySelector(
        "[data-cloud-announcement]"
    );

    const plans = new Map();


    /* Build plan data map */

    planCards.forEach((card) => {

        const key = card.dataset.cloudPlan;

        const monthly = Number(card.dataset.monthly);
        const yearly = Number(card.dataset.yearly);

        if (
            !key ||
            !Number.isFinite(monthly) ||
            !Number.isFinite(yearly) ||
            monthly < 0 ||
            yearly < 0
        ) {
            return;
        }

        plans.set(key, {
            card,
            monthly,
            yearly,
            monthlyUrl: card.dataset.monthlyUrl,
            yearlyUrl: card.dataset.yearlyUrl
        });

    });


    /* Update standard plan billing */

    const updateBilling = (billing, announce = true) => {

        if (!["monthly", "yearly"].includes(billing)) {
            return;
        }

        const isYearly = billing === "yearly";


        /* Active billing toggle */

        billingButtons.forEach((button) => {

            const active =
                button.dataset.cloudBilling === billing;

            button.classList.toggle("is-active", active);

            button.setAttribute(
                "aria-pressed",
                String(active)
            );

        });


        /* Pricing cards */

        plans.forEach((plan) => {

            const price = isYearly
                ? plan.yearly
                : plan.monthly;

            const priceElement = plan.card.querySelector(
                "[data-cloud-price]"
            );

            const billingLabel = plan.card.querySelector(
                "[data-cloud-billing-label]"
            );

            const checkout = plan.card.querySelector(
                "[data-cloud-checkout]"
            );

            if (priceElement) {
                priceElement.textContent = formatPrice(price);
            }

            if (billingLabel) {

                billingLabel.textContent = isYearly

                    ? `Billed ${formatPrice(roundPrice(plan.yearly * 12))} yearly`

                    : "Billed Monthly";

                billingLabel.classList.toggle(
                    "is-yearly",
                    isYearly
                );

            }

            if (checkout) {

                const url = isYearly
                    ? plan.yearlyUrl
                    : plan.monthlyUrl;

                if (url) checkout.href = url;

            }

        });


        /* Comparison table prices */

        comparePrices.forEach((element) => {

            const plan = plans.get(
                element.dataset.cloudComparePrice
            );

            if (!plan) return;

            const price = isYearly
                ? plan.yearly
                : plan.monthly;

            element.textContent = formatPrice(price);

        });


        /* Comparison table billing text */

        compareBillingLabels.forEach((element) => {

            element.textContent = isYearly
                ? "Billed yearly"
                : "Monthly billing";

        });


        /* Comparison table checkout links */

        compareCheckoutButtons.forEach((button) => {

            const plan = plans.get(
                button.dataset.cloudCompareCheckout
            );

            if (!plan) return;

            const url = isYearly
                ? plan.yearlyUrl
                : plan.monthlyUrl;

            if (url) button.href = url;

        });


        /* Accessibility announcement */

        if (announcement && announce) {

            announcement.textContent = isYearly
                ? "Yearly billing selected. Cloud hosting prices updated."
                : "Monthly billing selected. Cloud hosting prices updated.";

        }

    };


    /* Pricing toggle events */

    billingButtons.forEach((button) => {

        button.addEventListener("click", () => {

            updateBilling(button.dataset.cloudBilling);

        });

    });


    /* Default pricing state */

    updateBilling("monthly", false);



    /* ======================================================
       02. CUSTOM CLOUD CONFIGURATOR
       ====================================================== */

    const configurator = page.querySelector(
        "#cloud-configurator"
    );

    if (!configurator) return;


    /*
    |--------------------------------------------------------------------------
    | CONFIGURATOR PRICING
    |--------------------------------------------------------------------------
    | These prices are illustrative.
    | Replace them with actual CloudMate resource prices.
    |
    | The default configuration matches the example
    | Cloud Business plan at ₹1,299/month.
    */

    const PRICING = Object.freeze({

        basePrice: 99,

        cpuPerCore: 100,

        ramPerGB: 60,

        storagePerGB: 2,

        bandwidthPerTB: 20,

        yearlyDiscount: 0.20

    });


    /* ======================================================
       CONFIGURATOR DOM ELEMENTS
       ====================================================== */

    const sliders = configurator.querySelectorAll(
        "[data-cloud-resource]"
    );

    const customBillingButtons = configurator.querySelectorAll(
        "[data-custom-billing]"
    );

    const estimateElement = configurator.querySelector(
        "#cloud-estimate"
    );

    const estimateBilling = configurator.querySelector(
        "#cloud-estimate-billing"
    );

    const checkoutButton = configurator.querySelector(
        "#cloud-custom-checkout"
    );


    /* ======================================================
       CONFIGURATOR STATE
       ====================================================== */

    const state = {

        cpu: 4,

        ram: 8,

        storage: 120,

        bandwidth: 4,

        billing: "monthly"

    };

    const resourceKeys = new Set([
        "cpu",
        "ram",
        "storage",
        "bandwidth"
    ]);


    /* ======================================================
       CALCULATE ESTIMATED PRICE
       ====================================================== */

    const calculatePrice = () => {

        const monthlyPrice =

            PRICING.basePrice +

            (state.cpu * PRICING.cpuPerCore) +

            (state.ram * PRICING.ramPerGB) +

            (state.storage * PRICING.storagePerGB) +

            (state.bandwidth * PRICING.bandwidthPerTB);

        const isYearly = state.billing === "yearly";

        const monthlyEquivalent = roundPrice(

            isYearly

                ? monthlyPrice * (1 - PRICING.yearlyDiscount)

                : monthlyPrice

        );

        return {

            monthly: monthlyEquivalent,

            total: isYearly

                ? roundPrice(monthlyEquivalent * 12)

                : monthlyEquivalent

        };

    };


    /* ======================================================
       UPDATE SLIDER TRACK COLOUR
       ====================================================== */

    const updateSliderProgress = (slider) => {

        const min = Number(slider.min);
        const max = Number(slider.max);
        const value = Number(slider.value);

        const progress = max > min

            ? ((value - min) / (max - min)) * 100

            : 0;

        slider.style.setProperty(

            "--progress",

            `${Math.max(0, Math.min(100, progress))}%`

        );

    };


    /* ======================================================
       UPDATE RESOURCE VALUES
       ====================================================== */

    const updateResource = (slider) => {

        const key = slider.dataset.cloudResource;

        const value = Number(slider.value);

        const unit = slider.dataset.unit;

        if (
            !resourceKeys.has(key) ||
            !Number.isFinite(value)
        ) {
            return;
        }

        state[key] = value;

        const output = configurator.querySelector(
            `[data-cloud-output="${key}"]`
        );

        if (output) {

            output.textContent = `${value} ${unit}`;

        }

        slider.setAttribute(
            "aria-valuetext",
            `${value} ${unit}`
        );

        updateSliderProgress(slider);

    };


    /* ======================================================
       UPDATE CONFIGURATION SUMMARY
       ====================================================== */

    const updateSummary = () => {

        const summary = {

            cpu: `${state.cpu} vCPU`,

            ram: `${state.ram} GB RAM`,

            storage: `${state.storage} GB NVMe SSD`,

            bandwidth: `${state.bandwidth} TB Bandwidth`

        };

        Object.entries(summary).forEach(([key, value]) => {

            const element = configurator.querySelector(
                `[data-cloud-summary="${key}"]`
            );

            if (element) {

                element.textContent = value;

            }

        });

    };


    /* ======================================================
       UPDATE CUSTOM BILLING TOGGLE
       ====================================================== */

    const updateCustomBilling = () => {

        customBillingButtons.forEach((button) => {

            const active =

                button.dataset.customBilling === state.billing;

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
       GENERATE CUSTOM CLOUD ENQUIRY
       ====================================================== */

    const updateCheckout = (price) => {

        if (!checkoutButton) return;

        const subject = "Custom Cloud Hosting Enquiry";

        const message = [

            "Hello CloudMate Team,",

            "",

            "I am interested in the following cloud hosting configuration:",

            "",

            `Processor: ${state.cpu} vCPU`,

            `Memory: ${state.ram} GB RAM`,

            `Storage: ${state.storage} GB NVMe SSD`,

            `Bandwidth: ${state.bandwidth} TB`,

            `Billing: ${state.billing === "yearly" ? "Yearly" : "Monthly"}`,

            "",

            `Illustrative monthly estimate: ${formatPrice(price.monthly)}`,

            `Illustrative billing total: ${formatPrice(price.total)}`,

            "",

            "Please confirm resource availability, final pricing, applicable taxes and deployment details.",

            "",

            "Thank you."

        ].join("\n");

        checkoutButton.href =

            "mailto:support@cloudmate.in" +

            `?subject=${encodeURIComponent(subject)}` +

            `&body=${encodeURIComponent(message)}`;

    };


    /* ======================================================
       RENDER CONFIGURATOR
       ====================================================== */

    const render = () => {

        const price = calculatePrice();

        if (estimateElement) {

            estimateElement.textContent =
                formatPrice(price.monthly);

        }

        if (estimateBilling) {

            estimateBilling.textContent =

                state.billing === "yearly"

                    ? `Estimated ${formatPrice(price.total)} billed yearly`

                    : `Estimated ${formatPrice(price.total)} billed monthly`;

        }

        updateSummary();

        updateCustomBilling();

        updateCheckout(price);

    };


    /* ======================================================
       RESOURCE SLIDER EVENTS
       ====================================================== */

    sliders.forEach((slider) => {

        slider.addEventListener("input", () => {

            updateResource(slider);

            render();

        });

    });


    /* ======================================================
       CUSTOM BILLING EVENTS
       ====================================================== */

    customBillingButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const billing = button.dataset.customBilling;

            if (!["monthly", "yearly"].includes(billing)) {
                return;
            }

            state.billing = billing;

            render();

        });

    });


    /* ======================================================
       INITIALIZE CONFIGURATOR
       ====================================================== */

    sliders.forEach(updateResource);

    render();

});