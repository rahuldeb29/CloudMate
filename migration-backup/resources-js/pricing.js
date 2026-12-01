

(() => {
    "use strict";

    // ------------------------------------------
    // 1. PLAN CONFIGURATION
    // ------------------------------------------

    const PLANS = {
        basic: {
            monthly: 1319,
            yearly: 13216
        },

        advanced: {
            monthly: 4287,
            yearly: 42348
        },

        enterprise: {
            monthly: null,
            yearly: null
        },

        premium: {
            monthly: null,
            yearly: null
        }
    };

    const priceFormatter = new Intl.NumberFormat("en-IN", {
        maximumFractionDigits: 0
    });

    // ------------------------------------------
    // 2. INITIALIZATION
    // ------------------------------------------

    function initPricing() {
        const section = document.querySelector(".pricing-section");

        if (!section) return;

        const periodButtons = section.querySelectorAll(
            ".billing-option"
        );

        const cards = section.querySelectorAll(
            ".pricing-card[data-plan]"
        );

        const savingMessage = section.querySelector(
            "#billingSaving"
        );

        let currentPeriod = "monthly";

        // --------------------------------------
        // 3. CALCULATE YEARLY SAVINGS
        // --------------------------------------

        function getYearlySavings(plan) {
            if (
                plan.monthly === null ||
                plan.yearly === null
            ) {
                return 0;
            }

            const regularAnnualCost = plan.monthly * 12;

            if (regularAnnualCost <= 0) return 0;

            const difference =
                regularAnnualCost - plan.yearly;

            return Math.max(
                0,
                Math.round(
                    (difference / regularAnnualCost) * 100
                )
            );
        }

        // --------------------------------------
        // 4. UPDATE INDIVIDUAL PLAN
        // --------------------------------------

        function updatePlan(card, period) {
            const planId = card.dataset.plan;
            const plan = PLANS[planId];

            if (!plan) return;

            const amount = card.querySelector("[data-price]");
            const pricePeriod = card.querySelector(
                "[data-price-period]"
            );

            const billingLabel = card.querySelector(
                "[data-billing-label]"
            );

            const savingBadge = card.querySelector(
                "[data-saving]"
            );

            const renewal = card.querySelector(
                "[data-renewal]"
            );

            const isYearly = period === "yearly";

            // Update billing label for every plan.
            if (billingLabel) {
                billingLabel.textContent = isYearly
                    ? "Billed Yearly"
                    : "Billed Monthly";
            }

            // Custom plans do not have fixed prices.
            if (plan[period] === null) {
                return;
            }

            // Update amount.
            if (amount) {
                amount.textContent = priceFormatter.format(
                    plan[period]
                );
            }

            // Update billing period.
            if (pricePeriod) {
                pricePeriod.textContent = isYearly
                    ? "/year"
                    : "/month";
            }

            // Update savings badge.
            if (savingBadge) {
                const savings = getYearlySavings(plan);

                if (isYearly && savings > 0) {
                    savingBadge.textContent =
                        `Save ${savings}%`;

                    savingBadge.hidden = false;
                } else {
                    savingBadge.textContent = "";
                    savingBadge.hidden = true;
                }
            }

            // Renewal prices have not been supplied.
            // Keep this hidden until verified data exists.
            if (renewal) {
                renewal.hidden = true;
                renewal.textContent = "";
            }
        }

        // --------------------------------------
        // 5. UPDATE BILLING PERIOD
        // --------------------------------------

        function updateBilling(period) {
            if (!["monthly", "yearly"].includes(period)) {
                return;
            }

            currentPeriod = period;

            periodButtons.forEach((button) => {
                const isActive =
                    button.dataset.period === period;

                button.classList.toggle(
                    "is-active",
                    isActive
                );

                button.setAttribute(
                    "aria-pressed",
                    String(isActive)
                );
            });

            cards.forEach((card) => {
                updatePlan(card, period);
            });

            if (savingMessage) {
                savingMessage.textContent =
                    period === "yearly"
                        ? "Annual billing selected"
                        : "Save with yearly billing";
            }
        }

        // --------------------------------------
        // 6. BILLING SWITCH EVENTS
        // --------------------------------------

        periodButtons.forEach((button) => {
            button.addEventListener("click", () => {
                updateBilling(button.dataset.period);
            });
        });

        // --------------------------------------
        // 7. FEATURE TOOLTIPS
        // --------------------------------------

        const featureItems = section.querySelectorAll(
            ".feature-group li[data-tooltip]"
        );

        const infoButtons = [];

        featureItems.forEach((item) => {
            const description = item.dataset.tooltip;

            if (!description) return;

            const button = document.createElement("button");

            button.type = "button";
            button.className = "feature-info";
            button.textContent = "?";

            button.dataset.tooltip = description;

            button.setAttribute(
                "aria-label",
                `More information: ${description}`
            );

            button.setAttribute(
                "aria-expanded",
                "false"
            );

            item.appendChild(button);
            infoButtons.push(button);
        });

        function closeTooltips() {
            infoButtons.forEach((button) => {
                button.setAttribute(
                    "aria-expanded",
                    "false"
                );
            });
        }

        section.addEventListener("click", (event) => {
            const infoButton = event.target.closest(
                ".feature-info"
            );

            if (!infoButton) {
                closeTooltips();
                return;
            }

            const wasOpen =
                infoButton.getAttribute("aria-expanded") ===
                "true";

            closeTooltips();

            infoButton.setAttribute(
                "aria-expanded",
                String(!wasOpen)
            );
        });

        document.addEventListener("click", (event) => {
            if (!section.contains(event.target)) {
                closeTooltips();
            }
        });

        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape") {
                closeTooltips();
            }
        });

        // --------------------------------------
        // 8. PLAN SELECTION
        // --------------------------------------

        const planButtons = section.querySelectorAll(
            "[data-select-plan]"
        );

        planButtons.forEach((button) => {
            button.addEventListener("click", () => {
                const planId = button.dataset.selectPlan;
                const plan = PLANS[planId];

                if (!plan) return;

                const selection = {
                    plan: planId,
                    billingPeriod: currentPeriod,
                    price: plan[currentPeriod],
                    currency: "INR"
                };

              
                section.dispatchEvent(
                    new CustomEvent(
                        "cloudmate:plan-selected",
                        {
                            bubbles: true,
                            detail: selection
                        }
                    )
                );

                console.info(
                    "CloudMate plan selected:",
                    selection
                );
            });
        });

        // --------------------------------------
        // 9. DEFAULT STATE
        // --------------------------------------

        updateBilling("monthly");
    }

    // ------------------------------------------
    // 10. START WHEN DOM IS READY
    // ------------------------------------------

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            initPricing
        );
    } else {
        initPricing();
    }
})();
