"use strict";

document.addEventListener("DOMContentLoaded", () => {

    const page = document.querySelector(".cmreseller");

    if (!page) return;

    const billingButtons = page.querySelectorAll(
        "[data-reseller-billing]"
    );

    const planCards = page.querySelectorAll(
        "[data-reseller-plan]"
    );

    const announcement = page.querySelector(
        "[data-reseller-announcement]"
    );


    /* =====================================================
       01. CURRENCY FORMATTER
       ===================================================== */

    const formatPrice = (amount) => {

        return new Intl.NumberFormat("en-IN", {

            style: "currency",

            currency: "INR",

            minimumFractionDigits:
                Number.isInteger(amount) ? 0 : 2,

            maximumFractionDigits: 2

        }).format(amount);

    };


    /* =====================================================
       02. PRICE ROUNDING
       ===================================================== */

    const roundPrice = (amount) => {

        return Math.round(amount * 100) / 100;

    };


    /* =====================================================
       03. UPDATE BILLING BUTTONS
       ===================================================== */

    const updateBillingButtons = (billing) => {

        billingButtons.forEach((button) => {

            const isActive =
                button.dataset.resellerBilling === billing;

            button.classList.toggle(
                "is-active",
                isActive
            );

            button.setAttribute(
                "aria-pressed",
                String(isActive)
            );

        });

    };


    /* =====================================================
       04. UPDATE INDIVIDUAL PRICING CARD
       ===================================================== */

    const updatePlanCard = (card, billing) => {

        const isYearly = billing === "yearly";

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

        const selectedPrice = isYearly

            ? yearlyPrice

            : monthlyPrice;


        const priceElement = card.querySelector(
            "[data-reseller-price]"
        );

        const billingLabel = card.querySelector(
            "[data-reseller-billing-label]"
        );

        const checkoutButton = card.querySelector(
            "[data-reseller-checkout]"
        );


        /* Update displayed monthly equivalent */

        if (priceElement) {

            priceElement.textContent =
                formatPrice(selectedPrice);

        }


        /* Update billing badge */

        if (billingLabel) {

            const yearlyTotal = roundPrice(
                yearlyPrice * 12
            );

            billingLabel.textContent = isYearly

                ? `Billed ${formatPrice(yearlyTotal)} yearly`

                : "Billed Monthly";

            billingLabel.classList.toggle(
                "is-yearly",
                isYearly
            );

        }


        /* Update checkout URL */

        if (checkoutButton) {

            const checkoutUrl = isYearly

                ? card.dataset.yearlyUrl

                : card.dataset.monthlyUrl;

            if (checkoutUrl) {

                checkoutButton.href = checkoutUrl;

            }

        }

    };


    /* =====================================================
       05. UPDATE ALL PRICES
       ===================================================== */

    const updateBilling = (billing, announce = true) => {

        if (!["monthly", "yearly"].includes(billing)) {

            return;

        }

        updateBillingButtons(billing);

        planCards.forEach((card) => {

            updatePlanCard(card, billing);

        });

        if (announcement && announce) {

            announcement.textContent =

                billing === "yearly"

                    ? "Yearly billing selected. Reseller hosting prices updated."

                    : "Monthly billing selected. Reseller hosting prices updated.";

        }

    };


    /* =====================================================
       06. BILLING TOGGLE EVENTS
       ===================================================== */

    billingButtons.forEach((button) => {

        button.addEventListener("click", () => {

            updateBilling(
                button.dataset.resellerBilling
            );

        });

    });


    /* =====================================================
       07. INITIALIZE
       ===================================================== */

    updateBilling("monthly", false);

});