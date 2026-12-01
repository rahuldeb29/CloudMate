"use strict";

document.addEventListener("DOMContentLoaded", () => {

    const page = document.querySelector(".cmvps");

    if (!page) return;

    const billingButtons = page.querySelectorAll(
        ".cmvps-billing-option"
    );

    const planCards = page.querySelectorAll(
        ".cmvps-plan-card"
    );

    const comparePrices = page.querySelectorAll(
        "[data-compare-price]"
    );

    const compareCheckouts = page.querySelectorAll(
        "[data-compare-checkout]"
    );

    const announcement = page.querySelector(
        "[data-billing-announcement]"
    );

    if (!billingButtons.length || !planCards.length) {
        return;
    }


    /* ======================================================
       FORMAT INDIAN CURRENCY
       ====================================================== */

    const formatPrice = (amount) => {

        const number = Number(amount);

        if (!Number.isFinite(number)) {
            return "";
        }

        const hasDecimals = !Number.isInteger(number);

        return new Intl.NumberFormat("en-IN", {

            style: "currency",

            currency: "INR",

            minimumFractionDigits: hasDecimals ? 2 : 0,

            maximumFractionDigits: 2

        }).format(number);

    };


    /* ======================================================
       BUILD PLAN DATA MAP
       ====================================================== */

    const plans = new Map();

    planCards.forEach((card) => {

        const key = card.dataset.plan;

        if (!key) return;

        const monthlyPrice = Number(
            card.dataset.monthlyPrice
        );

        const yearlyPrice = Number(
            card.dataset.yearlyPrice
        );

        if (
            !Number.isFinite(monthlyPrice) ||
            !Number.isFinite(yearlyPrice) ||
            monthlyPrice < 0 ||
            yearlyPrice < 0
        ) {
            return;
        }

        plans.set(key, {

            monthlyPrice,

            yearlyPrice,

            monthlyUrl: card.dataset.monthlyUrl,

            yearlyUrl: card.dataset.yearlyUrl,

            card

        });

    });


    /* ======================================================
       UPDATE BILLING
       ====================================================== */

    const updateBilling = (
        billing,
        announce = true
    ) => {

        if (!["monthly", "yearly"].includes(billing)) {
            return;
        }

        const isYearly = billing === "yearly";


        /* Update active toggle */

        billingButtons.forEach((button) => {

            const active =
                button.dataset.billing === billing;

            button.classList.toggle(
                "is-active",
                active
            );

            button.setAttribute(
                "aria-pressed",
                String(active)
            );

        });


        /* Update plan cards */

        plans.forEach((plan) => {

            const price = isYearly
                ? plan.yearlyPrice
                : plan.monthlyPrice;

            const priceElement =
                plan.card.querySelector("[data-price]");

            const billingLabel =
                plan.card.querySelector("[data-billing-label]");

            const checkout =
                plan.card.querySelector("[data-checkout]");


            /* Price */

            if (priceElement) {

                priceElement.textContent =
                    formatPrice(price);

            }


            /* Billing period */

            if (billingLabel) {

                const yearlyTotal = Math.round(
                    plan.yearlyPrice * 12 * 100
                ) / 100;

                billingLabel.textContent = isYearly

                    ? `Billed ${formatPrice(yearlyTotal)} yearly`

                    : "Billed Monthly";

                billingLabel.classList.toggle(
                    "is-yearly",
                    isYearly
                );

            }


            /* Checkout URL */

            if (checkout) {

                const url = isYearly
                    ? plan.yearlyUrl
                    : plan.monthlyUrl;

                if (url) {

                    checkout.setAttribute(
                        "href",
                        url
                    );

                }

            }

        });


        /* Update comparison table prices */

        comparePrices.forEach((element) => {

            const plan = plans.get(
                element.dataset.comparePrice
            );

            if (!plan) return;

            const price = isYearly
                ? plan.yearlyPrice
                : plan.monthlyPrice;

            element.textContent =
                `${formatPrice(price)}/mo`;

            element.title = isYearly
                ? "Monthly equivalent, billed yearly"
                : "Billed monthly";

        });


        /* Update comparison table checkout URLs */

        compareCheckouts.forEach((element) => {

            const plan = plans.get(
                element.dataset.compareCheckout
            );

            if (!plan) return;

            const url = isYearly
                ? plan.yearlyUrl
                : plan.monthlyUrl;

            if (url) {

                element.setAttribute(
                    "href",
                    url
                );

            }

        });


        /* Accessibility announcement */

        if (announcement && announce) {

            announcement.textContent = isYearly

                ? "Yearly billing selected. All VPS prices updated."

                : "Monthly billing selected. All VPS prices updated.";

        }

    };


    /* ======================================================
       BILLING TOGGLE EVENTS
       ====================================================== */

    billingButtons.forEach((button) => {

        button.addEventListener("click", () => {

            updateBilling(
                button.dataset.billing
            );

        });

    });


    /* ======================================================
       DEFAULT BILLING STATE
       ====================================================== */

    updateBilling("monthly", false);

});