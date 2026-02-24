document.addEventListener("DOMContentLoaded", function () {
    const swiperContainer = document.querySelector(".all-products-swiper");
    if (swiperContainer) {
        const slideCount = swiperContainer.querySelectorAll('.swiper-slide').length;
        new Swiper(".all-products-swiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            loop: slideCount > 4, /* Infinite Loop only if enough slides */
            watchOverflow: true,
            speed: 800, /* Smooth transition speed */
            autoplay: slideCount > 4 ? {
                delay: 4000,
                disableOnInteraction: true, /* Pause on touch/interaction */
                pauseOnMouseEnter: true  /* Pause on hover (Desktop) */
            } : false,
            navigation: {
                nextEl: ".next-product",
                prevEl: ".prev-product",
            },
            breakpoints: {
                0: {
                    slidesPerView: 2, /* [تعليق عربي] عرض منتجين بدلاً من منتج ضخم واحد على الموبايل */
                    spaceBetween: 10,
                },
                576: {
                    slidesPerView: 2,
                    spaceBetween: 15,
                },
                992: {
                    slidesPerView: 4,
                    spaceBetween: 20,
                },
                1200: {
                    slidesPerView: 4,
                    spaceBetween: 25,
                }
            },
            grabCursor: true
        });
    }
});
