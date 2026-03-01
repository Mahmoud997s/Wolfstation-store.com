/**
 * AddToCartAnimation.js - Ultimate Consolidated Premium GSAP Version
 * Handles multi-signature calls for Category, Product, and Legacy pages.
 */
class AddToCartAnimation {
    constructor() {
        this.cartIcon = null;
        this.init();
    }

    init() {
        const findHeaderIcon = () => {
            const navbar = document.querySelector(".wolf-navbar") || document.querySelector(".navbar");
            if (!navbar) return null;
            // Target the visible cart shopping icon specifically in the header
            const icons = Array.from(navbar.querySelectorAll(".fa-cart-shopping, .fa-bag-shopping, .cart-badge"));
            return icons.find(el => {
                const rect = el.getBoundingClientRect();
                return rect.width > 0 && rect.height > 0 && window.getComputedStyle(el).display !== "none";
            });
        };
        this.cartIcon = findHeaderIcon();
    }

    /**
     * Unified addToCart handler
     * Supports signatures:
     * 1. (postId, imageElement, routeUrl) -> Category/Home cards
     * 2. (url, postId) -> Legacy patterns
     * 3. (postId, redirectAfter) -> Product Detail page
     */
    async addToCart(arg1, arg2, arg3, arg4) {
        let postId, imageElement, route, options = null, redirectAfter = null;

        // Detect signature
        if (typeof arg1 === 'string' && arg1.includes('/')) {
            // Signature (url, postId)
            route = arg1;
            postId = arg2;
        } else if (arg2 && (arg2 instanceof HTMLElement || arg2.jquery)) {
            // Signature (postId, imageElement, route, redirectAfter)
            postId = arg1;
            imageElement = arg2.jquery ? arg2[0] : arg2;
            route = arg3;
            redirectAfter = arg4;
        } else {
            // Signature (postId, redirectAfter) -> Usually Product Detail
            postId = arg1;
            redirectAfter = arg2;
        }

        // Always check for product options if on product detail page
        if (window.productConfig) {
            options = this.collectProductOptions();
        }

        if (!this.cartIcon) this.init();

        // 1. Loading State on Button
        const button = this.findTriggerButton(postId, imageElement);
        let originalContent = "";
        if (button) {
            originalContent = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        }

        try {
            // 2. Start AJAX Parallel to Animation
            const ajaxPromise = this.sendAjaxRequest(postId, options, route, redirectAfter);

            /* 3. Trigger "Fly to Cart" if we have an image
            if (imageElement && this.cartIcon && typeof gsap !== 'undefined') {
                this.animateFlyToCart(imageElement);
            } */

            const response = await ajaxPromise;

            if (response.success) {
                // 4. Success State
                if (button) {
                    button.innerHTML = '<i class="fas fa-check"></i>';
                    gsap.to(button, { scale: 1.1, duration: 0.2, yoyo: true, repeat: 1 });
                }

                this.updateCartCount(response.count);
                // this.triggerLightningEffect();

                if (redirectAfter) {
                    setTimeout(() => window.location.href = redirectAfter, 800);
                } else {
                    this.showSuccessMessage(response.message || "تمت إضافة المنتج بنجاح");
                }
            } else {
                throw new Error(response.message || "فشلت العملية");
            }
        } catch (error) {
            // 5. Error State
            if (button) {
                button.innerHTML = '<i class="fas fa-times"></i>';
                gsap.to(button, { x: 5, repeat: 3, yoyo: true, duration: 0.1 });
            }
            this.showErrorMessage(error.message || "حدث خطأ");
        } finally {
            if (button) {
                setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = originalContent;
                }, 1500);
            }
        }
    }

    findTriggerButton(postId, imageElement) {
        if (imageElement) {
            const card = imageElement.closest(".product-card-login-style") || imageElement.closest(".product-card");
            if (card) return card.querySelector("button[onclick*='addToCart']");
        }
        return document.querySelector(`button[data-post-id="${postId}"]`) ||
               document.querySelector(`button[onclick*="addToCart(${postId}"]`);
    }

    collectProductOptions() {
        const options = {};

        // 1. Paid options (Checkboxes with price)
        document.querySelectorAll('.option-price-checkbox:checked').forEach(cb => {
            const optId = cb.id.replace('option-', '');
            if (!options[`opt_${optId}`]) options[`opt_${optId}`] = [];
            options[`opt_${optId}`].push(optId);
        });

        // 2. Custom text inputs
        document.querySelectorAll('.custom-option-input').forEach(input => {
            if (input.value.trim() !== '') {
                // Try several ways to get the name
                const name = input.dataset.inputName || input.getAttribute('name') || `input_${input.dataset.inputId}`;
                options[name] = input.value.trim();
            }
        });

        // 3. Selection groups (Selects or other checkboxes)
        document.querySelectorAll('.custom-option-select:checked').forEach(cb => {
            const groupName = cb.dataset.optionName || cb.getAttribute('name') || `select_${cb.dataset.optionId}`;
            if (!options[groupName]) options[groupName] = [];
            options[groupName].push(cb.dataset.name || cb.value);
        });

        return Object.keys(options).length > 0 ? options : null;
    }

    animateFlyToCart(sourceImg) {
        const imgRect = sourceImg.getBoundingClientRect();
        const cartRect = this.cartIcon.getBoundingClientRect();
        const clone = sourceImg.cloneNode(true);

        Object.assign(clone.style, {
            position: 'fixed',
            top: `${imgRect.top}px`,
            left: `${imgRect.left}px`,
            width: `${imgRect.width}px`,
            height: `${imgRect.height}px`,
            zIndex: '2000000',
            pointerEvents: 'none',
            borderRadius: '10px',
            boxShadow: '0 10px 30px rgba(0,0,0,0.5)',
            opacity: '1',
            objectFit: 'cover'
        });

        document.body.appendChild(clone);

        const targetX = cartRect.left + (cartRect.width / 2);
        const targetY = cartRect.top + (cartRect.height / 2);

        gsap.to(clone, {
            duration: 0.8,
            left: targetX - 25,
            top: targetY - 25,
            width: 50,
            height: 50,
            opacity: 0.2,
            borderRadius: '50%',
            rotation: 360,
            ease: "power2.inOut",
            onComplete: () => {
                clone.remove();
                this.bounceCart();
            }
        });
    }

    bounceCart() {
        const target = this.cartIcon.closest("a") || this.cartIcon;
        gsap.to(target, {
            scale: 1.5,
            duration: 0.3,
            ease: "elastic.out(1, 0.3)",
            onComplete: () => gsap.to(target, { scale: 1, duration: 0.2 })
        });
    }

    triggerLightningEffect() {
        const target = this.cartIcon.closest(".nav-icon-btn") || this.cartIcon;
        // Lightning Flash Effect
        const flash = document.createElement("div");
        Object.assign(flash.style, {
            position: 'absolute',
            top: '-10px',
            left: '-10px',
            right: '-10px',
            bottom: '-10px',
            background: 'white',
            borderRadius: '50%',
            opacity: '0',
            pointerEvents: 'none',
            zIndex: '10'
        });
        target.appendChild(flash);

        gsap.fromTo(flash, { opacity: 0.8, scale: 0.5 }, {
            opacity: 0,
            scale: 2,
            duration: 0.4,
            onComplete: () => flash.remove()
        });
    }

    async sendAjaxRequest(postId, options, route, redirectAfter) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        
        // Prioritize productConfig.cartStoreRoute if on product page
        let url = route;
        if (!url && window.productConfig && window.productConfig.cartStoreRoute) {
            url = window.productConfig.cartStoreRoute;
        }
        
        if (!url) {
            url = `/user/addcartpost/${postId}`;
        }
        
        // Fix URL if it's dynamic
        if (url.includes('addcartpost') && !url.match(/\d+$/)) {
            url = url.endsWith('/') ? url + postId : url + '/' + postId;
        }

        const body = options ? { post_id: postId, options: options } : { post_id: postId, add: 1 };

        return new Promise((resolve, reject) => {
            $.ajax({
                url: url,
                type: 'POST',
                data: body,
                headers: {
                    'X-CSRF-TOKEN': window.productConfig?.csrfToken || token,
                    "X-Requested-With": "XMLHttpRequest",
                    Accept: "application/json",
                },
                success: (response) => {
                    resolve(response);
                },
                error: (jqXHR, textStatus, errorThrown) => {
                    reject(new Error(jqXHR.responseJSON?.message || errorThrown || "AJAX request failed"));
                }
            });
        });
    }

    updateCartCount(count) {
        const badges = document.querySelectorAll(".cart-badge, .cart-num-badge, #countcart");
        badges.forEach(badge => {
            badge.textContent = count;
            badge.style.display = count > 0 ? "flex" : "none";
        });
    }

    showSuccessMessage(message) {
        if (window.WolfStation?.toast) {
            window.WolfStation.toast(message, 'success');
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'success', title: message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        }
    }

    showErrorMessage(message) {
        if (window.WolfStation?.toast) {
            window.WolfStation.toast(message, 'error');
        } else if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
        }
    }
}

// Global Launcher
(function launch() {
    window.addToCartManager = new AddToCartAnimation();
    // Overwrite global function safely
    window.addToCart = function(a, b, c) {
        return window.addToCartManager.addToCart(a, b, c);
    };
})();
