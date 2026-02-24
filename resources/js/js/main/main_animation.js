// script.js
// منفصل كما طلبت: يحتوي على تهيئة AOS، التحكم في الموبايل منيو، وزر التصفح السلس

document.addEventListener("DOMContentLoaded", function () {
    /* ========== تهيئة AOS ========== */
    if (typeof AOS !== "undefined") {
        AOS.init({
            once: true, // عرض الأنيميشن مرة واحدة فقط لكل عنصر
            duration: 700, // مدة الأنيميشن الافتراضية بالملي ثانية
            easing: "ease-out-cubic",
        });
    }

    /* ========== Mobile Menu Toggle ========== */
    const mobileBtn = document.getElementById("mobileMenuBtn");
    const mobileMenu = document.getElementById("mobileMenu");
    if (mobileBtn && mobileMenu) {
        mobileBtn.addEventListener("click", function () {
            mobileMenu.classList.toggle("hidden");
        });
    }

    /* ========== Smooth scroll to featured when clicking browse button ========== */
    const browseBtn = document.getElementById("browseBtn");
    const featuredSection = document.getElementById("featured");
    if (browseBtn && featuredSection) {
        browseBtn.addEventListener("click", function () {
            featuredSection.scrollIntoView({
                behavior: "smooth",
                block: "start",
            });
        });
    }

    /* ========== Small on-load animation using animate.css classes (optional) ========== */
    // Example: add a tiny pulse to the browse button after 1.2s to attract user attention
    setTimeout(() => {
        if (browseBtn) {
            browseBtn.classList.add("animate__animated", "animate__pulse");
            // remove pulse after a bit to avoid constant motion
            setTimeout(() => {
                browseBtn.classList.remove("animate__pulse");
            }, 1400);
        }
    }, 1200);
});

// التحكم في القائمة على الموبايل
const menuBtn = document.getElementById("menu-button");
const mobileMenu = document.getElementById("mobile-menu");

menuBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
});

document.addEventListener("DOMContentLoaded", () => {
    const menuButton = document.getElementById("mobileMenuBtn");
    const mobileMenu = document.getElementById("mobileMenu");

    if (menuButton && mobileMenu) {
        menuButton.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    }
});

// Helper: add animation class and remove it after animation ends
function animateOnce(el, animationClass, keep = false) {
    if (!el) return;
    el.classList.add("animate__animated", animationClass);
    function handleAnimationEnd() {
        if (!keep) el.classList.remove("animate__animated", animationClass);
        el.removeEventListener("animationend", handleAnimationEnd);
    }
    el.addEventListener("animationend", handleAnimationEnd);
}

// Inputs focus -> pulse
document
    .querySelectorAll("#contactForm input, #contactForm textarea")
    .forEach((input) => {
        input.addEventListener("focus", (e) => {
            animateOnce(e.currentTarget, "animate__pulse");
        });
        // optional: small animation on blur for subtle feedback
        input.addEventListener("blur", (e) => {
            // uncomment next line if you want blur animation
            // animateOnce(e.currentTarget, 'animate__fadeOutUp');
        });
    });

// Button hover -> pulse (fast)
const submitBtn = document.getElementById("submitBtn");
if (submitBtn) {
    submitBtn.addEventListener("mouseenter", () => {
        // make pulse faster while hovering
        submitBtn.classList.add(
            "animate__animated",
            "animate__pulse",
            "animate__fast"
        );
    });
    submitBtn.addEventListener("mouseleave", () => {
        submitBtn.classList.remove(
            "animate__animated",
            "animate__pulse",
            "animate__fast"
        );
    });

    // On click: small feedback (rubberBand)
    submitBtn.addEventListener("click", (e) => {
        // prevent actual submit for demo; remove next line in production
        // e.preventDefault();

        animateOnce(submitBtn, "animate__rubberBand");
    });
}

// Optional: when the card scrolls into view, play entrance animation (AOS alternative)
// Simple IntersectionObserver to trigger a one-time 'animate__fadeInRight' if not in view already
const card = document.getElementById("contactCard");
if (card && "IntersectionObserver" in window) {
    const obs = new IntersectionObserver(
        (entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // ensure the entrance animation runs (in case user navigated directly to the form)
                    card.classList.add(
                        "animate__animated",
                        "animate__fadeInRight"
                    );
                    observer.unobserve(card);
                }
            });
        },
        { threshold: 0.2 }
    );
    obs.observe(card);
}

const firstCard = document.getElementById("property1-card");

firstCard.addEventListener("click", (e) => {
    e.currentTarget.classList.add("clicked");
    setTimeout(() => e.currentTarget.classList.remove("clicked"), 800);
});
