document.addEventListener("DOMContentLoaded", function () {
    class FavoriteManager {
        constructor() {
            this.token =
                document.querySelector('meta[name="csrf-token"]')?.content ||
                "";
            this.processing = false;
            this.setup();
        }

        setup() {
            this.initButtons();
            this.bindEvents();
        }

        bindEvents() {
            document.addEventListener("click", (e) => {
                const heartBtn = e.target.closest(".heart.favorite-btn");
                if (heartBtn && !this.processing) {
                    e.preventDefault();
                    e.stopPropagation();
                    this.handleClick(heartBtn);
                }
            });
        }

        initButtons() {
            document.querySelectorAll(".heart.favorite-btn").forEach((btn) => {
                const liked = btn.getAttribute("data-is-liked") === "true";
                if (liked) {
                    btn.classList.add("active");
                    const icon = btn.querySelector("i");
                    if (icon) {
                        icon.className = "fas fa-heart";
                        icon.style.color = "#e53e3e";
                    }
                }
            });
        }

        async handleClick(button) {
            if (this.processing) return;
            this.processing = true;

            const userId = this.getUserId();
            if (!userId) {
                window.location.href = "/user/login";
                this.processing = false;
                return;
            }

            const postId = button.getAttribute("data-post-id");
            const isLiked = button.classList.contains("active");

            this.showLoading(button);

            try {
                const response = await this.toggleFavorite(postId, isLiked);

                if (response.success) {
                    this.updateButton(button, !isLiked);
                    this.updateCounter(response.count);
                    this.showMessage(response.message, "success");
                } else {
                    throw new Error(response.message);
                }
            } catch (error) {
                this.showMessage(error.message, "error");
                this.resetButton(button, isLiked);
            } finally {
                this.processing = false;
            }
        }

        showLoading(button) {
            button.classList.add("loading");
            const icon = button.querySelector("i");
            if (icon) {
                icon.className = "fas fa-spinner fa-spin";
            }
            button.style.pointerEvents = "none";
        }

        updateButton(button, isNowLiked) {
            button.classList.remove("loading");
            button.classList.toggle("active", isNowLiked);
            button.setAttribute("data-is-liked", isNowLiked);

            const icon = button.querySelector("i");
            if (icon) {
                if (isNowLiked) {
                    icon.className = "fas fa-heart";
                    icon.style.color = "#e53e3e";
                } else {
                    icon.className = "fa-regular fa-heart";
                    icon.style.color = "";
                }
            }
            button.style.pointerEvents = "auto";
        }

        resetButton(button, wasLiked) {
            button.classList.remove("loading");
            button.classList.toggle("active", wasLiked);
            button.setAttribute("data-is-liked", wasLiked);

            const icon = button.querySelector("i");
            if (icon) {
                if (wasLiked) {
                    icon.className = "fas fa-heart";
                    icon.style.color = "#e53e3e";
                } else {
                    icon.className = "fa-regular fa-heart";
                    icon.style.color = "";
                }
            }
            button.style.pointerEvents = "auto";
        }

        getUserId() {
            return document.querySelector(".logout") ? 1 : null;
        }

        async toggleFavorite(postId, isLiked) {
            const url = "/fav";
            const method = "POST";

            const formData = new FormData();
            formData.append("_token", this.token);
            formData.append("post_id", postId);

            const response = await fetch(url, {
                method: method,
                body: formData,
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
            });

            return await response.json();
        }

        updateCounter(count) {
            // تحديث بادج المفضلة في الشريط العلوي فقط
            const favBadges = document.querySelectorAll(
                "#favCountBadge, #favnum"
            );

            favBadges.forEach((badge) => {
                badge.textContent = count;
                badge.style.transform = "scale(1.2)";
                setTimeout(() => (badge.style.transform = "scale(1)"), 300);
            });
        }

        showMessage(message, type) {
            const existing = document.querySelectorAll(
                ".favorite-notification"
            );
            existing.forEach((el) => el.remove());

            const notification = document.createElement("div");
            notification.className = `favorite-notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${type === "success" ? "check" : "times"}"></i>
                <span>${message}</span>
            `;

            Object.assign(notification.style, {
                position: "fixed",
                top: "20px",
                right: "20px",
                padding: "12px 20px",
                background: type === "success" ? "#38a169" : "#e53e3e",
                color: "white",
                borderRadius: "8px",
                boxShadow: "0 4px 12px rgba(0,0,0,0.15)",
                zIndex: "9999",
                display: "flex",
                alignItems: "center",
                gap: "10px",
                fontWeight: "500",
                animation: "slideIn 0.3s ease",
            });

            const style = document.createElement("style");
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = "slideOut 0.3s ease";
                setTimeout(() => {
                    notification.remove();
                    if (style.parentNode) style.remove();
                }, 300);
            }, 3000);
        }
    }

    window.favoriteManager = new FavoriteManager();
});
