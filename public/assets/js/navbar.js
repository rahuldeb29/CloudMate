/*
| NAVBAR (components/navbar.blade.php; loaded on every page by layouts/app.blade.php)
| - Mobile (<= 1100px): the burger opens and closes the menu, locks page scrolling
|   (class "cm-menu-open" on <body>) and shows the blurred overlay #cmNavOverlay.
| - Dropdowns: clicking a trigger opens it as an accordion; one open at a time.
| - Esc, a click on the overlay, or widening the window past 1100px closes everything.
| Styles: public/assets/css/styles.css ("NAVBAR" sections). Menu items: top of navbar.blade.php.
*/
document.addEventListener("DOMContentLoaded", function () {

    const navbar  = document.getElementById("cmNavbar");
    const toggle  = document.getElementById("cmMobileToggle");
    const overlay = document.getElementById("cmNavOverlay");

    if (!navbar || !toggle || !overlay) return;

    const mobileBreakpoint = window.matchMedia("(max-width: 1100px)");

    function closeDropdowns() {
        navbar.querySelectorAll(".cm-nav-dropdown.is-open").forEach(item => {
            item.classList.remove("is-open");

            const trigger = item.querySelector(".cm-dropdown-trigger");
            if (trigger) trigger.setAttribute("aria-expanded", "false");
        });
    }

    function closeMobileMenu() {
        navbar.classList.remove("mobile-open");
        toggle.setAttribute("aria-expanded", "false");
        toggle.setAttribute("aria-label", "Open navigation menu");

        const icon = toggle.querySelector("i");
        if (icon) icon.className = "fa-solid fa-bars";

        closeDropdowns();
        document.body.classList.remove("cm-menu-open");
    }

    toggle.addEventListener("click", function () {
        const isOpen = navbar.classList.toggle("mobile-open");

        toggle.setAttribute("aria-expanded", String(isOpen));
        toggle.setAttribute("aria-label", isOpen ? "Close navigation menu" : "Open navigation menu");

        const icon = toggle.querySelector("i");
        if (icon) icon.className = isOpen ? "fa-solid fa-xmark" : "fa-solid fa-bars";

        document.body.classList.toggle("cm-menu-open", isOpen);
    });

    navbar.querySelectorAll(".cm-dropdown-trigger").forEach(trigger => {
        trigger.addEventListener("click", function (event) {
            event.preventDefault();

            const parent = trigger.closest(".cm-nav-dropdown");
            const wasOpen = parent.classList.contains("is-open");

            closeDropdowns();

            if (!wasOpen) {
                parent.classList.add("is-open");
                trigger.setAttribute("aria-expanded", "true");
            }
        });
    });

    document.addEventListener("click", function (event) {
        if (!navbar.contains(event.target)) closeDropdowns();
    });

    overlay.addEventListener("click", closeMobileMenu);

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") closeMobileMenu();
    });

    mobileBreakpoint.addEventListener("change", closeMobileMenu);
});