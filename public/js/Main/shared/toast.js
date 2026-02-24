window.WolfStation = window.WolfStation || {};

/**
 * Global Toast System
 * Handles both JS-triggered toasts and Laravel Flash Messages
 */
WolfStation.toast = function(message, type = 'info') {
    // 1. Create container if not exists
    let container = document.querySelector('.wolf-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'wolf-toast-container';
        document.body.appendChild(container);
    }

    // 2. Define Icons based on type
    const icons = {
        success: '<i class="fa-solid fa-circle-check"></i>',
        error: '<i class="fa-solid fa-circle-xmark"></i>',
        warning: '<i class="fa-solid fa-triangle-exclamation"></i>',
        info: '<i class="fa-solid fa-circle-info"></i>'
    };

    const icon = icons[type] || icons.info;

    // 3. Create Toast Element
    const toast = document.createElement('div');
    toast.className = `wolf-toast ${type}`;
    toast.innerHTML = `
        <div class="wolf-toast-content">
            <span class="wolf-toast-icon">${icon}</span>
            <span>${message}</span>
        </div>
        <button class="wolf-toast-close" onclick="this.parentElement.remove()">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="wolf-toast-progress">
            <div class="wolf-toast-progress-bar"></div>
        </div>
    `;

    // 4. Append to Container
    container.appendChild(toast);

    // 5. Auto Remove after 4s (3.6s animation + buffer)
    setTimeout(() => {
        if(toast.parentElement) toast.remove();
    }, 4000);
};

// 6. Check for Laravel Flash Messages on Load
document.addEventListener('DOMContentLoaded', () => {
    const flashContainer = document.getElementById('laravel-flash-messages');
    if (flashContainer) {
        const success = flashContainer.getAttribute('data-success');
        const error = flashContainer.getAttribute('data-error');
        const warning = flashContainer.getAttribute('data-warning');
        const info = flashContainer.getAttribute('data-info');

        if (success) WolfStation.toast(success, 'success');
        if (error) WolfStation.toast(error, 'error');
        if (warning) WolfStation.toast(warning, 'warning');
        if (info) WolfStation.toast(info, 'info');
    }
});
