/* ==========================================================================
   Read2Recall – Landing Page JavaScript
   Handles navbar scroll state, active section highlighting, and mobile menu
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const navbar = document.getElementById("mainNavbar");
    const navCollapse = document.getElementById("navbarNav");
    const navLinks = document.querySelectorAll(".custom-navbar .nav-link");
    const sections = document.querySelectorAll("main section[id]");
    const modalWorkflowBtn = document.getElementById("modalHowItWorksBtn");

    /**
     * Add a subtle shadow to the fixed navbar when the page is scrolled.
     */
    function updateNavbarShadow() {
        if (!navbar) return;
        navbar.classList.toggle("scrolled", window.scrollY > 12);
    }

    /**
     * Highlight the navigation link matching the section currently in view.
     */
    function highlightActiveSection() {
        const scrollPosition = window.scrollY + 120;

        sections.forEach((section) => {
            const top = section.offsetTop;
            const bottom = top + section.offsetHeight;
            const id = section.getAttribute("id");

            if (scrollPosition >= top && scrollPosition < bottom) {
                navLinks.forEach((link) => {
                    const isMatch = link.getAttribute("href") === `#${id}`;
                    link.classList.toggle("active", isMatch);
                });
            }
        });
    }

    /**
     * Collapse the mobile navbar menu after clicking a navigation link.
     */
    navLinks.forEach((link) => {
        link.addEventListener("click", () => {
            if (navCollapse && navCollapse.classList.contains("show")) {
                const bsCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapse);
                bsCollapse.hide();
            }
        });
    });

    /**
     * Scroll smoothly to the How It Works section when clicked from the modal.
     */
    if (modalWorkflowBtn) {
        modalWorkflowBtn.addEventListener("click", () => {
            const target = document.getElementById("how-it-works");
            if (target) {
                target.scrollIntoView({ behavior: "smooth" });
            }
        });
    }

    window.addEventListener("scroll", () => {
        updateNavbarShadow();
        highlightActiveSection();
    });

    // Run once on initial page load
    updateNavbarShadow();
    highlightActiveSection();
});
