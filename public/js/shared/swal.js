(function loadSweetAlert() {
    if (!window.Swal) {
        const script = document.createElement("script");
        script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
        script.async = false;
        document.head.appendChild(script);
    }
})();

// ✅ AJAX Global Setup for consistency & CSRF
if (window.jQuery) {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    });
}

class SweetAlertHelper {
    static async ensureLoaded() {
        if (!window.Swal) {
            await new Promise((resolve) => {
                const check = setInterval(() => {
                    if (window.Swal) {
                        clearInterval(check);
                        resolve();
                    }
                }, 50);
            });
        }
    }

    static async success(message) {
        await this.ensureLoaded();
        Swal.fire({
            icon: "success",
            title: "نجاح",
            html: message,
            confirmButtonText: "حسناً",
        });
    }

    static async error(message) {
        await this.ensureLoaded();
        Swal.fire({
            icon: "error",
            title: "فشل",
            html: message,
            confirmButtonText: "موافق",
        });
    }

    // ✅ Centered Premium Toast for Admin Toggles
    static async showAdminToast(message, type = 'success') {
        await this.ensureLoaded();
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        const color = type === 'success' ? '#D4AF37' : '#e53e3e';
        
        const popup = document.createElement('div');
        Object.assign(popup.style, {
            position: 'fixed',
            top: '50%',
            left: '50%',
            transform: 'translate(-50%, -50%) scale(0.9)',
            padding: '20px 40px',
            background: 'rgba(20, 20, 20, 0.9)',
            backdropFilter: 'blur(10px)',
            border: `1px solid ${color}4d`, // 30% opacity
            borderRadius: '12px',
            boxShadow: `0 8px 32px rgba(0,0,0,0.5), 0 0 15px ${color}1a`,
            zIndex: '100000',
            textAlign: 'center',
            color: '#fff',
            fontFamily: 'Tajawal, sans-serif',
            opacity: '0',
            transition: 'all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
            direction: 'rtl',
            pointerEvents: 'none'
        });

        popup.innerHTML = `
            <div style="margin-bottom: 10px;">
                <i class="fas ${icon}" style="color: ${color}; font-size: 32px; text-shadow: 0 0 10px ${color}4d;"></i>
            </div>
            <div style="font-size: 16px; font-weight: 600;">${message}</div>
        `;

        document.body.appendChild(popup);

        // Animation in
        setTimeout(() => {
            popup.style.opacity = '1';
            popup.style.transform = 'translate(-50%, -50%) scale(1)';
        }, 10);

        // Animation out & cleanup
        setTimeout(() => {
            popup.style.opacity = '0';
            popup.style.transform = 'translate(-50%, -40%) scale(0.9)';
            setTimeout(() => popup.remove(), 400);
        }, 2000);
    }

    static async confirm(message, callback) {
        await this.ensureLoaded();
        Swal.fire({
            title: "هل أنت متأكد؟",
            html: message,
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "نعم",
            cancelButtonText: "إلغاء",
        }).then((result) => {
            if (result.isConfirmed && typeof callback === "function") {
                callback();
            }
        });
    }

    // ✅ نافذة مخصصة لإدخال الرابط + خيار target
    static async getLinkInput(defaultText = "", defaultUrl = "") {
        await this.ensureLoaded();
        const result = await Swal.fire({
            title: "إدراج رابط",
            html: `
                <div style="text-align:right">
                    <label class="form-label" style="font-size:14px;">🔗 الرابط:</label>
                    <input type="url" id="swal_link_url" class="swal2-input" placeholder="https://example.com" value="${defaultUrl}">
                    <label class="form-label" style="font-size:14px;">📝 نص الرابط:</label>
                    <input type="text" id="swal_link_text" class="swal2-input" placeholder="مثلاً: اضغط هنا" value="${defaultText}">
                    <div style="margin-top:10px; text-align:right;">
                        <input type="checkbox" id="swal_link_target" checked>
                        <label for="swal_link_target" style="font-size:14px;">فتح في تبويب جديد</label>
                    </div>
                </div>
            `,
            confirmButtonText: "إدراج",
            cancelButtonText: "إلغاء",
            showCancelButton: true,
            focusConfirm: false,
            preConfirm: () => {
                const url = document
                    .getElementById("swal_link_url")
                    .value.trim();
                const text = document
                    .getElementById("swal_link_text")
                    .value.trim();
                const newTab =
                    document.getElementById("swal_link_target").checked;
                if (!url) {
                    Swal.showValidationMessage("يُرجى إدخال الرابط");
                    return false;
                }
                return { url, text, newTab };
            },
        });
        return result;
    }
}

window.SweetAlertHelper = SweetAlertHelper;
