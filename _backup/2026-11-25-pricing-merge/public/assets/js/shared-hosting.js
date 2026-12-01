"use strict";

document.addEventListener("DOMContentLoaded", () => {
    const section = document.querySelector("#cmsh-plans");

    if (!section) return;

    const toggleButtons = section.querySelectorAll(".cmsh-billing-option");

    const planCards = section.querySelectorAll(".cmsh-plan-card");

    if (!toggleButtons.length || !planCards.length) return;

    /* ======================================================
       FORMAT INR PRICES
       ====================================================== */

    const formatPrice = (amount) => {
        return new Intl.NumberFormat("en-IN", {
            style: "currency",
            currency: "INR",

            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }).format(amount);
    };

    /* ======================================================
       UPDATE BILLING PERIOD
       ====================================================== */

    const updateBilling = (billing) => {
        if (!["monthly", "yearly"].includes(billing)) {
            return;
        }

        const isYearly = billing === "yearly";

        /* Update toggle buttons */

        toggleButtons.forEach((button) => {
            const active = button.dataset.billing === billing;

            button.classList.toggle("is-active", active);

            button.setAttribute("aria-pressed", String(active));
        });

        /* Update each pricing card */

        planCards.forEach((card) => {
            const monthlyPrice = Number(card.dataset.monthlyPrice);

            const yearlyPrice = Number(card.dataset.yearlyPrice);

            const yearlyTotal = Number(card.dataset.yearlyTotal);

            const priceElement = card.querySelector(".cmsh-price-value");

            const billingBadge = card.querySelector(".cmsh-billing-badge");

            const checkoutButton = card.querySelector(".cmsh-plan-cta");

            /* Validate pricing data */

            if (
                !Number.isFinite(monthlyPrice) ||
                !Number.isFinite(yearlyPrice) ||
                !Number.isFinite(yearlyTotal)
            ) {
                return;
            }

            /* Change displayed price */

            if (priceElement) {
                priceElement.textContent = formatPrice(
                    isYearly ? yearlyPrice : monthlyPrice,
                );
            }

            /* Change billing badge */

            if (billingBadge) {
                billingBadge.textContent = isYearly
                    ? `Billed ${formatPrice(yearlyTotal)} yearly`
                    : "Billed Monthly";

                billingBadge.classList.toggle("is-yearly", isYearly);
            }

            /* Update checkout destination */

            if (checkoutButton) {
                const checkoutUrl = isYearly
                    ? card.dataset.yearlyUrl
                    : card.dataset.monthlyUrl;

                if (checkoutUrl) {
                    checkoutButton.setAttribute("href", checkoutUrl);
                }
            }
        });
    };

    /* ======================================================
       BILLING TOGGLE EVENTS
       ====================================================== */

    toggleButtons.forEach((button) => {
        button.addEventListener("click", () => {
            updateBilling(button.dataset.billing);
        });
    });

    /* ======================================================
       INITIAL STATE
       ====================================================== */

    updateBilling("monthly");
});
