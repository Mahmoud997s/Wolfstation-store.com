
/**
 * Navbar Dropdowns Fixed Positioning Script
 * Handles strict positioning of dropdowns to avoid clipping and misalignment.
 */
document.addEventListener('DOMContentLoaded', function() {
    
    // Check for RTL direction
    const isRtl = document.documentElement.getAttribute('dir') === 'rtl' || document.body.getAttribute('dir') === 'rtl';
    
    // Select all navbar dropdown toggles by the class we added
    const navToggles = document.querySelectorAll('.nav-dd-toggle');

    // Positioning Function
    function positionDropdown(toggle, menu) {
        if (!toggle || !menu || !menu.classList.contains('show')) return;

        const toggleRect = toggle.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect(); // Get current dimensions
        const menuWidth = menuRect.width;

        // Reset basic styles for calculation
        menu.style.position = 'fixed';
        menu.style.zIndex = '3000';
        
        // Calculate Top
        let top = toggleRect.bottom + 10; // 10px gap
        
        // Calculate Left
        let left;
        if (isRtl) {
            // Align Right edge of menu to Right edge of toggle
            left = toggleRect.right - menuWidth;
        } else {
            // Align Left edge of menu to Left edge of toggle
            left = toggleRect.left;
        }

        // Viewport Constraint (Horizontal)
        // Ensure it doesn't overflow screen width
        const viewportWidth = window.innerWidth;
        const padding = 8;
        
        // Clamp left value
        // Min: padding
        // Max: viewportWidth - menuWidth - padding
        left = Math.max(padding, Math.min(left, viewportWidth - menuWidth - padding));

        // Viewport Constraint (Vertical - Bottom)
        // Check if menu goes off screen bottom
        const viewportHeight = window.innerHeight;
        const maxMenuHeight = viewportHeight - top - 12; // 12px bottom padding
        
        menu.style.top = `${top}px`;
        menu.style.left = `${left}px`;
        menu.style.maxHeight = `${maxMenuHeight}px`;
        menu.style.overflowY = 'auto';
    }

    // Attach Events
    navToggles.forEach(toggle => {
        const dropdownParent = toggle.closest('.dropdown');
        if (!dropdownParent) return;

        // Find the 'nav-dd-menu' inside this dropdown
        const menu = dropdownParent.querySelector('.nav-dd-menu');
        if (!menu) return;

        // BS Event: Shown
        dropdownParent.addEventListener('shown.bs.dropdown', function() {
            positionDropdown(toggle, menu);
            
            // Add scroll/resize listeners while open
            window.addEventListener('resize', handleResizeOrScroll);
            window.addEventListener('scroll', handleResizeOrScroll, { passive: true });
        });

        // BS Event: Hidden
        dropdownParent.addEventListener('hidden.bs.dropdown', function() {
            // Cleanup inline styles
            menu.style.position = '';
            menu.style.top = '';
            menu.style.left = '';
            menu.style.zIndex = '';
            menu.style.maxHeight = '';
            menu.style.overflowY = '';

            // Remove global listeners
            window.removeEventListener('resize', handleResizeOrScroll);
            window.removeEventListener('scroll', handleResizeOrScroll);
        });

        // Loop handler for resize/scroll with throttling requestAnimationFrame
        let ticking = false;
        function handleResizeOrScroll() {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    positionDropdown(toggle, menu);
                    ticking = false;
                });
                ticking = true;
            }
        }
    });
});
