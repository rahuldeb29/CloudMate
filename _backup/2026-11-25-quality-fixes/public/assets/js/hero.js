
/* ==========================================
   CLOUDMATE - INTERACTIVE HOSTING SELECTOR
   File: js/hero.js
   ========================================== */

document.addEventListener("DOMContentLoaded", () => {

    // Hosting plan information
    // Replace example prices with your actual CloudMate prices.

    const hostingPlans = {
        web: {
            title: "Web Hosting",
            description:
                "Fast, secure and easy hosting for websites, blogs and online stores.",

            features: [
                "NVMe SSD storage",
                "Free SSL & daily backups",
                "One-click app installation",
                "99.95% uptime SLA"
            ],

            price: "₹1,101",
            period: "/month",
            billing: "Billed ₹13,216 yearly",

            button: "Explore Web Hosting",
            link: "/web-hosting"
        },

        vps: {
            title: "VPS Hosting",
            description:
                "Scalable virtual private servers with dedicated resources and full control.",

            features: [
                "Dedicated CPU and RAM",
                "High-speed NVMe SSD storage",
                "Full root access",
                "Flexible resource upgrades"
            ],

            price: "4,799",
            period: "/month",
            billing: "Billed Yearly",

            button: "Explore VPS Hosting",
            link: "/vps-hosting"
        },

        dedicated: {
            title: "Dedicated Servers",
            description:
                "Powerful bare-metal servers for demanding workloads, applications and businesses.",

            features: [
                "Dedicated physical hardware",
                "Full root or administrator access",
                "1 Gbps port with unlimited traffic",
                "DDoS protection"
            ],

            price: "₹6,500",
            period: "/month",
            billing: "Plans starting from ₹6,500/month",

            button: "Explore Dedicated Servers",
            link: "/dedi-servers"
        },

        wordpress: {
            title: "WordPress Hosting",
            description:
                "Optimized WordPress hosting for faster websites, improved security and easy management.",

            features: [
                "WordPress-optimized environment",
                "NVMe SSD storage",
                "Free SSL certificate",
                "Easy WordPress installation"
            ],

            price: "3,499",
            period: "/month",
            billing: "Explore available WordPress plans",

            button: "Explore WordPress Hosting",
            link: "/wordpress-hosting"
        }
    };


    // DOM elements
    const tabs = Array.from(
        document.querySelectorAll(".cm-hosting-tab")
    );

    const panel = document.getElementById("cm-hosting-panel");
    const title = document.getElementById("cm-plan-title");
    const description = document.getElementById("cm-plan-description");
    const features = document.getElementById("cm-plan-features");

    const price = document.getElementById("cm-plan-price");
    const period = document.getElementById("cm-price-period");
    const billing = document.getElementById("cm-price-billing");
    const prefix = document.getElementById("cm-price-prefix");
    const button = document.getElementById("cm-plan-link");

    if (
        !tabs.length ||
        !panel ||
        !title ||
        !description ||
        !features ||
        !price ||
        !period ||
        !billing ||
        !prefix ||
        !button
    ) {
        return;
    }


    // SVG check icon used in feature lists
    function createFeature(text) {
        const li = document.createElement("li");

        const check = document.createElement("span");
        check.className = "cm-feature-check";

        check.innerHTML = `
            <svg class="cm-icon" aria-hidden="true">
                <use href="#cm-i-check"></use>
            </svg>
        `;

        const label = document.createElement("span");
        label.textContent = text;

        li.append(check, label);

        return li;
    }


    // Update selected hosting plan
    function selectHostingPlan(planKey, focusTab = false) {

        const plan = hostingPlans[planKey];

        if (!plan) return;

        // Update tab states
        tabs.forEach(tab => {

            const isActive = tab.dataset.plan === planKey;

            tab.classList.toggle("is-active", isActive);

            tab.setAttribute(
                "aria-selected",
                String(isActive)
            );

            tab.tabIndex = isActive ? 0 : -1;

            if (isActive) {
                panel.setAttribute(
                    "aria-labelledby",
                    tab.id
                );

                if (focusTab) {
                    tab.focus();
                }
            }
        });


        // Update content
        title.textContent = plan.title;
        description.textContent = plan.description;

        // Update features safely
        features.replaceChildren(
            ...plan.features.map(createFeature)
        );

        // Update pricing
        prefix.textContent =
            plan.price === "View Plans" ? "" : "From";

        price.textContent = plan.price;
        period.textContent = plan.period;
        billing.textContent = plan.billing;

        // Update CTA
        button.href = plan.link;

        // Preserve arrow icon
        button.replaceChildren();

        const buttonText = document.createElement("span");
        buttonText.textContent = plan.button;

        const arrow = document.createElement("span");
        arrow.innerHTML = `
            <svg class="cm-icon" aria-hidden="true">
                <use href="#cm-i-arrow"></use>
            </svg>
        `;

        button.append(buttonText, arrow);
    }


    // Click functionality
    tabs.forEach(tab => {

        tab.addEventListener("click", () => {
            selectHostingPlan(tab.dataset.plan);
        });

        // Accessible keyboard navigation
        tab.addEventListener("keydown", event => {

            const currentIndex = tabs.indexOf(tab);
            let nextIndex;

            switch (event.key) {
                case "ArrowRight":
                    nextIndex = (currentIndex + 1) % tabs.length;
                    break;

                case "ArrowLeft":
                    nextIndex =
                        (currentIndex - 1 + tabs.length) % tabs.length;
                    break;

                case "Home":
                    nextIndex = 0;
                    break;

                case "End":
                    nextIndex = tabs.length - 1;
                    break;

                default:
                    return;
            }

            event.preventDefault();

            selectHostingPlan(
                tabs[nextIndex].dataset.plan,
                true
            );
        });
    });


    // Initialize default plan
    const defaultTab =
        tabs.find(tab => tab.classList.contains("is-active")) ||
        tabs[0];

    selectHostingPlan(defaultTab.dataset.plan);

});

function syncHeroTrustpilot() {
    const sourceRating =
        document.getElementById("trustpilotRating");

    const sourceCount =
        document.getElementById("trustpilotReviewCount");

    const heroRating =
        document.getElementById("heroTrustpilotRating");

    const heroCount =
        document.getElementById("heroTrustpilotReviewCount");

    if (sourceRating && heroRating) {
        heroRating.textContent =
            sourceRating.textContent.trim();
    }

    if (sourceCount && heroCount) {
        heroCount.textContent =
            sourceCount.textContent.trim();
    }
}

document.addEventListener("DOMContentLoaded", () => {
    syncHeroTrustpilot();

    const sources = [
        document.getElementById("trustpilotRating"),
        document.getElementById("trustpilotReviewCount")
    ].filter(Boolean);

    const observer = new MutationObserver(syncHeroTrustpilot);

    sources.forEach(source => {
        observer.observe(source, {
            childList: true,
            characterData: true,
            subtree: true
        });
    });
});
