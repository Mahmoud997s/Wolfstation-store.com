// Dark/Light Mode Toggle Functionality
document.addEventListener("DOMContentLoaded", function () {
    const darkModeToggle = document.getElementById("darkModeToggle");
    const body = document.body;
    const savedTheme = localStorage.getItem("theme");
    const systemPrefersDark = window.matchMedia(
        "(prefers-color-scheme: dark)"
    ).matches;
    
    // Initialize theme on page load
    if (savedTheme === "dark" || (!savedTheme && systemPrefersDark)) {
        enableDarkMode();
    } else {
        disableDarkMode();
    }
    
    // Toggle button click event
    darkModeToggle.addEventListener("click", function () {
        if (body.classList.contains("dark-mode")) {
            disableDarkMode();
        } else {
            enableDarkMode();
        }
    });

    // Listen for system theme changes
    window
        .matchMedia("(prefers-color-scheme: dark)")
        .addEventListener("change", function (e) {
            // Only auto-switch if user hasn't manually set a preference
            if (!localStorage.getItem("theme")) {
                if (e.matches) {
                    enableDarkMode();
                } else {
                    disableDarkMode();
                }
            }
        });

    // Function to enable dark mode
    function enableDarkMode() {
        body.classList.add("dark-mode");
        darkModeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        darkModeToggle.setAttribute("data-tooltip", "Switch to Light Mode");
        localStorage.setItem("theme", "dark");
    }

    // Function to disable dark mode
    function disableDarkMode() {
        body.classList.remove("dark-mode");
        darkModeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        darkModeToggle.setAttribute("data-tooltip", "Switch to Dark Mode");
        localStorage.setItem("theme", "light");
    }
});