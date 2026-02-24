document.addEventListener("DOMContentLoaded", function () {
    const reviewsSliderFn = document.querySelector(".reviews-slider");

    if (reviewsSliderFn) {
        new Swiper(".reviews-slider", {
            slidesPerView: 3,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: true, /* Pause on interaction */
                pauseOnMouseEnter: true
            },
            navigation: {
                nextEl: ".next-review",
                prevEl: ".prev-review",
            },
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                }
            },
            grabCursor: true
        });
    }
});
