class ThemeManager {
    constructor() {
        this.themeToggle = document.getElementById("darkModeToggle");
        this.body = document.body;
        // Force dark mode
        this.enableDarkMode(); 
    }

    init() {
        if (!this.themeToggle) return;

        this.loadTheme();
        this.bindEvents();
        this.setupSystemListener();
    }

    loadTheme() {
        const savedTheme = localStorage.getItem("home_theme");
        const systemPrefersDark = window.matchMedia(
            "(prefers-color-scheme: dark)"
        ).matches;

        if (savedTheme === "dark" || (!savedTheme && systemPrefersDark)) {
            this.enableDarkMode();
        } else {
            this.disableDarkMode();
        }
    }

    bindEvents() {
        this.themeToggle.addEventListener("click", () => this.toggleTheme());
        this.themeToggle.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                this.toggleTheme();
            }
        });
    }

    setupSystemListener() {
        window
            .matchMedia("(prefers-color-scheme: dark)")
            .addEventListener("change", (e) => {
                if (!localStorage.getItem("home_theme")) {
                    if (e.matches) {
                        this.enableDarkMode();
                    } else {
                        this.disableDarkMode();
                    }
                }
            });
    }

    toggleTheme() {
        if (this.body.classList.contains("dark_mode")) {
            this.disableDarkMode();
        } else {
            this.enableDarkMode();
        }
        const event = new CustomEvent("themeChanged", {
            detail: { isDarkMode: this.body.classList.contains("dark_mode") },
        });
        window.dispatchEvent(event);
    }

    enableDarkMode() {
        this.body.classList.add("dark_mode");
        this.body.classList.remove("root");
        
        // [تعديل] تحديث الأيقونة فقط للحفاظ على النص + استخدام fa-solid
        const iconSpan = this.themeToggle.querySelector('.theme-icon');
        if (iconSpan) {
             iconSpan.innerHTML = '<i class="fa-solid fa-sun"></i>';
        } else {
             this.themeToggle.innerHTML = '<i class="fa-solid fa-sun"></i>';
        }

        this.themeToggle.setAttribute("data-tooltip", "Switch to Light Mode");
        this.themeToggle.setAttribute("aria-label", "Switch to Light Mode");
        this.themeToggle.classList.add("sun-active");
        this.themeToggle.classList.remove("moon-active");
        localStorage.setItem("home_theme", "dark");
        this.themeToggle.setAttribute("aria-pressed", "true");
    }

    disableDarkMode() {
        this.body.classList.remove("dark_mode");
        this.body.classList.add("root");

        // [تعديل] تحديث الأيقونة فقط للحفاظ على النص + استخدام fa-solid
        const iconSpan = this.themeToggle.querySelector('.theme-icon');
        if (iconSpan) {
             iconSpan.innerHTML = '<i class="fa-solid fa-moon"></i>';
        } else {
             this.themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
        }

        this.themeToggle.setAttribute("data-tooltip", "Switch to Dark Mode");
        this.themeToggle.setAttribute("aria-label", "Switch to Dark Mode");
        this.themeToggle.classList.add("moon-active");
        this.themeToggle.classList.remove("sun-active");
        localStorage.setItem("home_theme", "light");
        this.themeToggle.setAttribute("aria-pressed", "false");
    }
}
document.addEventListener("DOMContentLoaded", () => {
    new ThemeManager();
});
if (typeof module !== "undefined" && module.exports) {
    module.exports = ThemeManager;
}
