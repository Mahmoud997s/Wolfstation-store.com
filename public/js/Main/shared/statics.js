document.addEventListener("DOMContentLoaded", function () {
    function animateCounter(element, target, duration) {
        let start = 0;
        const increment = target / (duration / 16);

        const timer = setInterval(() => {
            start += increment;

            if (start >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(start).toLocaleString();
            }
        }, 16);
    }

    const observerOptions = {
        threshold: 0.5,
        rootMargin: "-10% 0px -10% 0px",
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (
                entry.isIntersecting &&
                !entry.target.classList.contains("counted")
            ) {
                entry.target.classList.add("counted");

                const counters =
                    entry.target.querySelectorAll(".counter-value");

                counters.forEach((counter) => {
                    const target = parseInt(counter.getAttribute("data-count"));
                    const duration = 5000;
                    const delay = Array.from(counters).indexOf(counter) * 200;

                    setTimeout(() => {
                        animateCounter(counter, target, duration);
                    }, delay);
                });
            }
        });
    }, observerOptions);

    const statsSection = document.querySelector(".S6_home");
    if (statsSection) {
        observer.observe(statsSection);
    }

    if (!("IntersectionObserver" in window)) {
        let counted = false;

        window.addEventListener("scroll", function () {
            if (counted) return;

            const statsSection = document.querySelector(".S6_home");
            if (!statsSection) return;

            const rect = statsSection.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            const sectionTop = rect.top;
            const sectionBottom = rect.bottom;
            const viewportMiddle = windowHeight / 2;

            if (sectionTop < viewportMiddle && sectionBottom > viewportMiddle) {
                counted = true;

                const counters =
                    statsSection.querySelectorAll(".counter-value");
                counters.forEach((counter, index) => {
                    const target = parseInt(counter.getAttribute("data-count"));
                    const duration = 5000;
                    const delay = index * 200;

                    setTimeout(() => {
                        animateCounter(counter, target, duration);
                    }, delay);
                });
            }
        });
    }
});
