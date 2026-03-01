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

    /* =========================================
        WS OVERLAY SYSTEM - INTELLIGENT HANDLER
        تعليق عربي: نظام القوائم العائمة الذكي - يتعامل مع التموضع والإغلاق التلقائي
       ========================================= */
    const portal = $('#ui-portal');

    $(document).on('click', '[data-overlay-target]', function (e) {
        e.preventDefault();
        e.stopPropagation();

        const btn = $(this);
        const targetId = btn.data('overlay-target');
        const template = document.getElementById(targetId);

        if (!template) return;

        // Close any existing
        closeAllOverlays();

        // Create backdrop and card
        const backdrop = $('<div class="ws-overlay-backdrop"></div>');
        const card = $('<div class="ws-overlay-card"></div>');
        
        card.html(template.innerHTML);
        portal.append(backdrop).append(card);

        // Calculate Position
        const rect = btn[0].getBoundingClientRect();
        const cardWidth = 220; // assumed min-width
        const spaceBelow = window.innerHeight - rect.bottom;
        const spaceAbove = rect.top;

        let top = rect.bottom + 8;
        let left = rect.left + (rect.width / 2) - (cardWidth / 2);

        // Keep inside horizontal bounds
        if (left < 10) left = 10;
        if (left + cardWidth > window.innerWidth - 10) {
            left = window.innerWidth - cardWidth - 10;
        }

        // Smart Vertical Flipping
        if (spaceBelow < 250 && spaceAbove > spaceBelow) {
            top = rect.top - 10;
            card.css('transform-origin', 'bottom center');
            card.css('top', 'auto').css('bottom', (window.innerHeight - rect.top + 8) + 'px');
        } else {
            card.css('transform-origin', 'top center');
            card.css('top', top + 'px');
        }

        card.css('left', left + 'px');
        card.css('width', cardWidth + 'px');

        // Show with animation
        setTimeout(() => card.addClass('active'), 10);

        // Bind Close Events
        backdrop.on('click', closeAllOverlays);
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') closeAllOverlays();
    });

    function closeAllOverlays() {
        const overlays = $('.ws-overlay-card');
        const backdrops = $('.ws-overlay-backdrop');

        overlays.removeClass('active');
        setTimeout(() => {
            overlays.remove();
            backdrops.remove();
        }, 200);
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
