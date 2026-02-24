document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('[id^="collection-"]').forEach((container) => {
        const slidesCount = container.querySelectorAll(".swiper-slide").length;
        const sliderId = container.id;

        const collectionId = sliderId.split('-')[1];

        new Swiper(`#${sliderId}`, {
            slidesPerView: 4,
            spaceBetween: 25,
            loop: slidesCount > 5,
            autoplay: {
                delay: 7000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: `.next-collection-${collectionId}`,
                prevEl: `.prev-collection-${collectionId}`,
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
                    slidesPerView: 3,
                    spaceBetween: 20,
                },
                1200: {
                    slidesPerView: 4,
                    spaceBetween: 25,
                }
            },
        });
    });
});
