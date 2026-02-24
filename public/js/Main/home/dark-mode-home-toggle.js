// Dark/Light Mode Toggle Functionality for Home Layout
document.addEventListener("DOMContentLoaded", function () {
    const body = document.body;
    const darkModeCheckbox = document.querySelector(".form-check-input");
    const moonIcon = document.getElementById("moon_icon");

    // Check if elements exist
    if (!darkModeCheckbox || !moonIcon) {
        console.warn("Dark mode toggle elements not found");
        return;
    }

    // Get saved theme from localStorage or use system preference
    const savedTheme = localStorage.getItem("home_theme");
    const systemPrefersDark = window.matchMedia(
        "(prefers-color-scheme: dark)"
    ).matches;

    // Initialize theme on page load
    if (savedTheme === "dark" || (!savedTheme && systemPrefersDark)) {
        enableDarkMode(false); // false = don't trigger AJAX on initial load
    } else {
        disableDarkMode(false);
    }

    // Listen for system theme changes
    window
        .matchMedia("(prefers-color-scheme: dark)")
        .addEventListener("change", function (e) {
            // Only auto-switch if user hasn't manually set a preference
            if (!localStorage.getItem("home_theme")) {
                if (e.matches) {
                    enableDarkMode(true);
                } else {
                    disableDarkMode(true);
                }
            }
        });

    // Function to enable dark mode
    function enableDarkMode(triggerAjax = true) {
        body.classList.remove("root");
        body.classList.add("dark_mode");
        darkModeCheckbox.checked = true;
        moonIcon.src = moonIcon.src.replace("sun.png", "moon.png");
        moonIcon.classList.add("sun_icon");
        localStorage.setItem("home_theme", "dark");

        // Trigger AJAX if needed (for server-side session update)
        if (triggerAjax && typeof chengemode === "function") {
            // Don't call chengemode directly to avoid recursion
            // Just update the server
            updateServerTheme();
        }
    }

    // Function to disable dark mode
    function disableDarkMode(triggerAjax = true) {
        body.classList.remove("dark_mode");
        body.classList.add("root");
        darkModeCheckbox.checked = false;
        moonIcon.src = moonIcon.src.replace("moon.png", "sun.png");
        moonIcon.classList.remove("sun_icon");
        localStorage.setItem("home_theme", "light");

        // Trigger AJAX if needed (for server-side session update)
        if (triggerAjax && typeof chengemode === "function") {
            updateServerTheme();
        }
    }

    // Function to update server theme via AJAX
    function updateServerTheme() {
        if (typeof $ !== "undefined" && $.ajax) {
            $.ajax({
                type: "get",
                url: "/mode",
                success: function (data) {
                    console.log("Theme updated on server");
                },
                error: function (error) {
                    console.error("Failed to update theme on server:", error);
                },
            });
        }
    }

    // Add smooth icon rotation animation
    moonIcon.addEventListener("click", function () {
        this.style.transform = "rotate(360deg)";
        setTimeout(() => {
            this.style.transform = "rotate(0deg)";
        }, 300);
    });

    // Add keyboard accessibility
    darkModeCheckbox.addEventListener("keypress", function (e) {
        if (e.key === "Enter" || e.key === " ") {
            e.preventDefault();
            this.click();
        }
    });

    // Smooth transition for theme changes
    body.style.transition = "background-color 0.3s ease, color 0.3s ease";
});

// Override the original chengemode function to work with our new system
window.chengemode = function () {
    const body = document.body;
    const darkModeCheckbox = document.querySelector(".form-check-input");
    const moonIcon = document.getElementById("moon_icon");

    if (!darkModeCheckbox || !moonIcon) return;

    // Toggle classes
    if (body.classList.contains("dark_mode")) {
        body.classList.remove("dark_mode");
        body.classList.add("root");
        moonIcon.src = moonIcon.src.replace("moon.png", "sun.png");
        moonIcon.classList.remove("sun_icon");
        localStorage.setItem("home_theme", "light");
    } else {
        body.classList.remove("root");
        body.classList.add("dark_mode");
        moonIcon.src = moonIcon.src.replace("sun.png", "moon.png");
        moonIcon.classList.add("sun_icon");
        localStorage.setItem("home_theme", "dark");
    }

    // Update server via AJAX
    if (typeof $ !== "undefined" && $.ajax) {
        $.ajax({
            type: "get",
            url: "/mode",
            success: function (data) {
                console.log("Theme updated successfully");
            },
            error: function (error) {
                console.error("Failed to update theme:", error);
            },
        });
    }
};

// Add additional utility functions
window.getTheme = function () {
    return localStorage.getItem("home_theme") || "light";
};

window.setTheme = function (theme) {
    if (theme === "dark") {
        document.body.classList.remove("root");
        document.body.classList.add("dark_mode");
        localStorage.setItem("home_theme", "dark");
    } else {
        document.body.classList.remove("dark_mode");
        document.body.classList.add("root");
        localStorage.setItem("home_theme", "light");
    }
};

// Prevent flash of unstyled content (FOUC)
(function () {
    const savedTheme = localStorage.getItem("home_theme");
    if (savedTheme === "dark") {
        document.documentElement.classList.add("dark_mode");
    }
})();
