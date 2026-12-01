"use strict";

document.addEventListener("DOMContentLoaded", () => {

    const configurator = document.querySelector(
        "#cmvps-custom"
    );

    if (!configurator) return;


    /* =====================================================
       01. PRICING CONFIGURATION

       IMPORTANT:
       These are illustrative resource prices.
       Replace with actual CloudMate rates before production.
       ===================================================== */

    const PRICING = Object.freeze({

        basePrice: 99,

        cpuPerCore: 150,

        ramPerGB: 75,

        storagePerGB: 1.5,

        bandwidthPerTB: 25,

        yearlyDiscount: 0.20

    });


    /* =====================================================
       02. DOM ELEMENTS
       ===================================================== */

    const sliders = configurator.querySelectorAll(
        "[data-config-resource]"
    );

    const billingButtons = configurator.querySelectorAll(
        "[data-config-billing]"
    );

    const osOptions = configurator.querySelectorAll(
        "[data-config-os]"
    );

    const priceElement = configurator.querySelector(
        "#cmvps-config-price"
    );

    const billingNote = configurator.querySelector(
        "#cmvps-config-billing-note"
    );

    const deployButton = configurator.querySelector(
        "#cmvps-config-deploy"
    );


    /* =====================================================
       03. INITIAL CONFIGURATION
       ===================================================== */

    const state = {

        cpu: 4,

        ram: 8,

        storage: 200,

        bandwidth: 4,

        os: "Ubuntu",

        billing: "monthly"

    };


    /* =====================================================
       04. INR CURRENCY FORMATTER
       ===================================================== */

    const formatCurrency = (amount) => {

        return new Intl.NumberFormat("en-IN", {

            style: "currency",

            currency: "INR",

            minimumFractionDigits: Number.isInteger(amount)
                ? 0
                : 2,

            maximumFractionDigits: 2

        }).format(amount);

    };


    /* =====================================================
       05. CALCULATE ESTIMATED PRICE
       ===================================================== */

    const calculatePrice = () => {

        const monthlyPrice =

            PRICING.basePrice +

            (state.cpu * PRICING.cpuPerCore) +

            (state.ram * PRICING.ramPerGB) +

            (state.storage * PRICING.storagePerGB) +

            (state.bandwidth * PRICING.bandwidthPerTB);


        const discountedPrice = state.billing === "yearly"

            ? monthlyPrice * (1 - PRICING.yearlyDiscount)

            : monthlyPrice;


        const finalPrice = Math.round(
            discountedPrice * 100
        ) / 100;


        return {

            monthly: finalPrice,

            total: state.billing === "yearly"
                ? Math.round(finalPrice * 12 * 100) / 100
                : finalPrice

        };

    };


    /* =====================================================
       06. UPDATE SLIDER PROGRESS COLOUR
       ===================================================== */

    const updateSliderProgress = (slider) => {

        const minimum = Number(slider.min);

        const maximum = Number(slider.max);

        const currentValue = Number(slider.value);


        const progress = maximum > minimum

            ? ((currentValue - minimum) /
                (maximum - minimum)) * 100

            : 0;


        slider.style.setProperty(

            "--progress",

            `${Math.max(0, Math.min(100, progress))}%`

        );

    };


    /* =====================================================
       07. UPDATE SLIDER VALUE DISPLAY
       ===================================================== */

    const updateSliderValue = (slider) => {

        const resource = slider.dataset.configResource;

        const unit = slider.dataset.unit;

        const value = Number(slider.value);


        if (
            !Object.prototype.hasOwnProperty.call(
                state,
                resource
            )
        ) {
            return;
        }


        if (!Number.isFinite(value)) return;


        state[resource] = value;


        const output = configurator.querySelector(

            `[data-config-output="${resource}"]`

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


    /* =====================================================
       08. UPDATE CONFIGURATION SUMMARY
       ===================================================== */

    const updateSummary = () => {

        const summary = {

            cpu: `${state.cpu} vCPU`,

            ram: `${state.ram} GB RAM`,

            storage: `${state.storage} GB NVMe SSD`,

            bandwidth: `${state.bandwidth} TB Bandwidth`,

            os: state.os

        };


        Object.entries(summary).forEach(([key, value]) => {

            const element = configurator.querySelector(

                `[data-config-summary="${key}"]`

            );


            if (element) {

                element.textContent = value;

            }

        });

    };


    /* =====================================================
       09. UPDATE BILLING BUTTONS
       ===================================================== */

    const updateBillingButtons = () => {

        billingButtons.forEach((button) => {

            const isActive =

                button.dataset.configBilling === state.billing;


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
       10. PREPARE CUSTOM VPS ENQUIRY

       Sends the selected configuration to CloudMate support.

       Replace this with a validated billing-system integration
       when custom VPS checkout becomes available.
       ===================================================== */

    const updateDeployLink = (price) => {

        if (!deployButton) return;


        const subject = "Custom VPS Hosting Enquiry";


        const message = [

            "Hello CloudMate Team,",

            "",

            "I am interested in the following custom VPS configuration:",

            "",

            `Processor: ${state.cpu} vCPU`,

            `RAM: ${state.ram} GB`,

            `Storage: ${state.storage} GB NVMe SSD`,

            `Bandwidth: ${state.bandwidth} TB`,

            `Operating System: ${state.os}`,

            `Billing: ${state.billing === "yearly"
                ? "Yearly"
                : "Monthly"}`,

            `Illustrative Monthly Estimate: ${formatCurrency(price.monthly)}`,

            `Illustrative Billing Total: ${formatCurrency(price.total)}`,

            "",

            "Please confirm availability, licensing charges, GST, final pricing and deployment details.",

            "",

            "Thank you."

        ].join("\n");


        deployButton.href =

            "mailto:support@cloudmate.in" +

            `?subject=${encodeURIComponent(subject)}` +

            `&body=${encodeURIComponent(message)}`;

    };


    /* =====================================================
       11. RENDER CURRENT CONFIGURATION
       ===================================================== */

    const render = () => {

        const price = calculatePrice();


        if (priceElement) {

            priceElement.textContent = formatCurrency(

                price.monthly

            );

        }


        if (billingNote) {

            billingNote.textContent = state.billing === "yearly"

                ? `Estimated ${formatCurrency(price.total)} billed yearly`

                : `Estimated ${formatCurrency(price.total)} billed monthly`;

        }


        updateSummary();

        updateBillingButtons();

        updateDeployLink(price);

    };


    /* =====================================================
       12. RESOURCE SLIDER EVENTS
       ===================================================== */

    sliders.forEach((slider) => {

        slider.addEventListener("input", () => {

            updateSliderValue(slider);

            render();

        });

    });


    /* =====================================================
       13. BILLING EVENTS
       ===================================================== */

    billingButtons.forEach((button) => {

        button.addEventListener("click", () => {

            const billing = button.dataset.configBilling;


            if (!["monthly", "yearly"].includes(billing)) {

                return;

            }


            state.billing = billing;

            render();

        });

    });


    /* =====================================================
       14. OPERATING SYSTEM EVENTS
       ===================================================== */

    osOptions.forEach((option) => {

        option.addEventListener("change", () => {

            if (!option.checked) return;


            state.os = option.value;

            render();

        });

    });


    /* =====================================================
       15. INITIALIZE CONFIGURATOR
       ===================================================== */

    sliders.forEach(updateSliderValue);


    const selectedOS = configurator.querySelector(

        "[data-config-os]:checked"

    );


    if (selectedOS) {

        state.os = selectedOS.value;

    }


    render();

});