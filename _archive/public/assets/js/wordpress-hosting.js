/**
 * CloudMate WordPress Hosting
 * Monthly / Yearly pricing controller
 */

(() => {
    "use strict";

    function initializePricing() {
        const section = document.querySelector("#cmwp-plans");

        if (!section || section.dataset.pricingInitialized) {
            return;
        }

        section.dataset.pricingInitialized = "true";

        const buttons = section.querySelectorAll(".cmwp-billing-option");

        const cards = section.querySelectorAll(".cmwp-plan");

        const formatter = new Intl.NumberFormat("en-IN", {
            style: "currency",
            currency: "INR",
            maximumFractionDigits: 0,
        });

        function updateBilling(period) {
            if (!["monthly", "yearly"].includes(period)) {
                return;
            }

            const isYearly = period === "yearly";

            section.dataset.billing = period;

            // Update toggle buttons.

            buttons.forEach((button) => {
                const active = button.dataset.billing === period;

                button.classList.toggle("is-active", active);

                button.setAttribute("aria-pressed", String(active));
            });

            // Update individual pricing cards.

            cards.forEach((card) => {
                const monthlyPrice = Number(card.dataset.monthlyPrice);

                const yearlyPrice = Number(card.dataset.yearlyPrice);

                const yearlyTotal = Number(card.dataset.yearlyTotal);

                const priceElement = card.querySelector(".cmwp-price-value");

                const billingBadge = card.querySelector(".cmwp-billing-badge");

                const cta = card.querySelector(".cmwp-plan-cta");

                const currentPrice = isYearly ? yearlyPrice : monthlyPrice;

                if (priceElement) {
                    priceElement.textContent = formatter.format(currentPrice);
                }

                if (billingBadge) {
                    billingBadge.textContent = isYearly
                        ? `Billed ${formatter.format(yearlyTotal)} yearly`
                        : "Billed Monthly";

                    billingBadge.classList.toggle("is-yearly", isYearly);
                }

                // Include selected billing period in enquiry.

                if (cta) {
                    const planName = cta.dataset.planName;

                    const subject = encodeURIComponent(
                        `${planName} WordPress Hosting - ${
                            isYearly ? "Yearly" : "Monthly"
                        }`,
                    );

                    cta.href = `mailto:support@cloudmate.in?subject=${subject}`;
                }
            });
        }

        buttons.forEach((button) => {
            button.addEventListener("click", () => {
                updateBilling(button.dataset.billing);
            });
        });

        // Yearly billing selected by default.

        updateBilling("yearly");
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initializePricing, {
            once: true,
        });
    } else {
        initializePricing();
    }

    document.addEventListener("livewire:navigated", initializePricing);
})();
