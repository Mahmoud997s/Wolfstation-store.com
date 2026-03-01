/**
 * Sections Slider Initialization
 * Transforms the "Our Sections" grid into a circular slider.
 */
document.addEventListener('DOMContentLoaded', function () {
    const sectionsSlider = new Swiper('#sections-slider', {
        slidesPerView: "auto",
        spaceBetween: 25, // Equal horizontal spacing between items
        loop: false, // As requested: No looping
        grabCursor: true,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        centerInsufficientSlides: true, // Centers the slides perfectly when they don't fill the screen completely!
        speed: 800,
        watchSlidesProgress: true,
    });
});
