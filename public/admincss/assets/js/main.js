// Removed $.noConflict() to allow global access to $ for other scripts

jQuery(document).ready(function ($) {
    "use strict";

    // تهيئة select boxes بأمان
    const selectElements = document.querySelectorAll("select.cs-select");
    if (selectElements.length > 0 && typeof SelectFx !== "undefined") {
        [].slice.call(selectElements).forEach(function (el) {
            new SelectFx(el);
        });
    }

    // selectpicker
    if (typeof $.fn.selectpicker !== "undefined") {
        $(".selectpicker").selectpicker();
    }

    // Menu Toggle
    const menuToggle = document.getElementById("menuToggle");
    if (menuToggle) {
        menuToggle.addEventListener("click", function (event) {
            document.body.classList.toggle("open");
        });
    }

    // Search Trigger
    const searchTrigger = document.querySelector(".search-trigger");
    if (searchTrigger) {
        searchTrigger.addEventListener("click", function (event) {
            event.preventDefault();
            event.stopPropagation();
            const headerLeft = searchTrigger.closest(".header-left");
            if (headerLeft) {
                headerLeft.classList.add("open");
            }
        });
    }

    // Search Close
    const searchClose = document.querySelector(".search-close");
    if (searchClose) {
        searchClose.addEventListener("click", function (event) {
            event.preventDefault();
            event.stopPropagation();
            const searchTrigger = document.querySelector(".search-trigger");
            if (searchTrigger) {
                const headerLeft = searchTrigger.closest(".header-left");
                if (headerLeft) {
                    headerLeft.classList.remove("open");
                }
            }
        });
    }

    // Large Menu Toggle
    const toglle_menu_large = document.getElementById("toglle_menu_large");
    const nav_sidebar = document.getElementById("nav_sidebar");
    const allssssss = document.getElementById("content");
    const nasaaaaa = document.getElementById("nasaaaaa");

    if (toglle_menu_large && nav_sidebar) {
        toglle_menu_large.addEventListener("click", function () {
            nav_sidebar.classList.toggle("nav_sidebar-colse");

            if (allssssss) {
                allssssss.classList.toggle("sssaaaaddff");
            }
            if (nasaaaaa) {
                nasaaaaa.classList.toggle("sssaaaaddff");
            }
        });
    }

    // Small Menu Toggle
    const toglle_menu = document.getElementById("toglle_menu");
    if (toglle_menu && nav_sidebar) {
        toglle_menu.addEventListener("click", function () {
            nav_sidebar.classList.toggle("open_nav_sidebar");
        });
    }
});

// Clear Function
function clearAll() {
    const clear = document.getElementById("clear");
    if (clear) {
        clear.classList.add("clear_2");
    }
}

// Preview Functions
function Preview() {
    const preview = document.getElementById("Preview");
    if (preview) {
        preview.classList.add("Show_Preview");
    }
}

function Close_Preview() {
    const preview = document.getElementById("Preview");
    if (preview) {
        preview.classList.remove("Show_Preview");
    }
}

// جعل الدوال متاحة globally
window.clearAll = clearAll;
window.Preview = Preview;
window.Close_Preview = Close_Preview;
