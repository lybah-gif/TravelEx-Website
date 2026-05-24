/**
 * TravelEx — Core Interaction Scripts
 * Version: 2026.3.0
 */

document.addEventListener("DOMContentLoaded", function () {

    /* ── 1. AOS Animation Init ───────────────────────────────────────── */
    AOS.init({
        once: true,
        duration: 900,
        easing: "ease-out-cubic",
        offset: 60,
        disable: "mobile",
    });

    /* ── 2. Sticky Navbar on Scroll ──────────────────────────────────── */
    const navbar = document.querySelector(".navbar-custom");

    function handleNavScroll() {
        if (window.scrollY > 60) {
            navbar.classList.add("py-2");
        } else {
            navbar.classList.remove("py-2");
        }
    }

    window.addEventListener("scroll", handleNavScroll, { passive: true });
    handleNavScroll(); // run on load in case page is already scrolled

    /* ── 3. Gallery / Package Filter Pills ───────────────────────────── */
    const filterPills   = document.querySelectorAll(".gallery-filter-pill");
    const packageItems  = document.querySelectorAll(".package-item");
    const categoryCards = document.querySelectorAll(".category-filter-trigger");

    filterPills.forEach(pill => {
        pill.addEventListener("click", function () {
            // Update active pill
            filterPills.forEach(p => p.classList.remove("active"));
            this.classList.add("active");

            const filter = this.getAttribute("data-filter");

            packageItems.forEach(item => {
                if (filter === "all" || item.classList.contains(filter)) {
                    item.style.display = "block";
                    item.classList.add("aos-animate");
                } else {
                    item.style.display = "none";
                    item.classList.remove("aos-animate");
                }
            });

            AOS.refresh();
        });
    });

    // Category cards also trigger the gallery filter
    categoryCards.forEach(card => {
        card.addEventListener("click", function () {
            const filter = this.getAttribute("data-filter");
            const gallerySection = document.getElementById("gallery");
            if (gallerySection) {
                gallerySection.scrollIntoView({ behavior: "smooth", block: "start" });
            }

            setTimeout(() => {
                filterPills.forEach(pill => {
                    pill.classList.remove("active");
                    if (pill.getAttribute("data-filter") === filter) {
                        pill.classList.add("active");
                    }
                });

                packageItems.forEach(item => {
                    if (filter === "all" || item.classList.contains(filter)) {
                        item.style.display = "block";
                        item.classList.add("aos-animate");
                    } else {
                        item.style.display = "none";
                        item.classList.remove("aos-animate");
                    }
                });

                AOS.refresh();
            }, 600);
        });
    });

    /* ── 4. Quick-Select Package → Pre-fill Form ─────────────────────── */
    const selectBtns           = document.querySelectorAll(".select-package-btn");
    const heroPackageDropdown  = document.getElementById("hero_package");
    const footerPackageDropdown= document.getElementById("contact_package");
    const heroSection          = document.getElementById("hero");

    selectBtns.forEach(btn => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();
            const pkg = this.getAttribute("data-package");

            if (heroPackageDropdown && pkg) {
                heroPackageDropdown.value = pkg;
                heroPackageDropdown.classList.add("is-valid");
                setTimeout(() => heroPackageDropdown.classList.remove("is-valid"), 2200);
            }
            if (footerPackageDropdown && pkg) {
                footerPackageDropdown.value = pkg;
            }

            if (heroSection) {
                heroSection.scrollIntoView({ behavior: "smooth", block: "start" });
            }
        });
    });

    /* ── 5. Phone Validation on Form Submit ──────────────────────────── */
    const forms = document.querySelectorAll("form");
    const phoneRegex = /^\+?[0-9]{10,15}$/;

    forms.forEach(form => {
        form.addEventListener("submit", function (e) {
            const phoneField = form.querySelector("input[type='tel']");
            if (!phoneField) return;

            const val = phoneField.value.trim();

            if (!phoneRegex.test(val)) {
                e.preventDefault();
                phoneField.classList.add("is-invalid");

                let feedback = form.querySelector(".invalid-feedback");
                if (!feedback) {
                    feedback = document.createElement("div");
                    feedback.className = "invalid-feedback small mt-1";
                    feedback.innerText =
                        "Please enter a valid phone number (e.g. +92 311 1444192).";
                    phoneField.parentNode.appendChild(feedback);
                }
            } else {
                phoneField.classList.remove("is-invalid");
                phoneField.classList.add("is-valid");
            }
        });
    });

    /* ── 6. Smooth Active Nav Highlighting on Scroll ─────────────────── */
    const sections  = document.querySelectorAll("section[id], footer[id]");
    const navLinks  = document.querySelectorAll(".navbar-custom .nav-link");

    const observerOpts = {
        rootMargin: "-40% 0px -55% 0px",
        threshold: 0,
    };

    const sectionObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navLinks.forEach(link => {
                    link.classList.remove("active");
                    if (link.getAttribute("href") === `#${entry.target.id}`) {
                        link.classList.add("active");
                    }
                });
            }
        });
    }, observerOpts);

    sections.forEach(sec => sectionObserver.observe(sec));

    /* ── 7. Umrah Packages Filter ────────────────────────────────────── */
    const umrahFilterBtns = document.querySelectorAll(".umrah-filter-btn");
    const umrahPackageCards = document.querySelectorAll(".umrah-package-card");

    umrahFilterBtns.forEach(btn => {
        btn.addEventListener("click", function () {
            // Update active button
            umrahFilterBtns.forEach(b => b.classList.remove("active"));
            this.classList.add("active");

            const filter = this.getAttribute("data-filter");

            umrahPackageCards.forEach(card => {
                const cardFilter = card.getAttribute("data-filter");
                if (filter === "all" || cardFilter === filter) {
                    card.classList.remove("hidden");
                    card.style.display = "block";
                    // Trigger animation
                    setTimeout(() => card.classList.add("aos-animate"), 10);
                } else {
                    card.classList.add("hidden");
                    card.style.display = "none";
                }
            });

            AOS.refresh();
        });
    });
});