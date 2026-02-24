(function loadSweetAlert() {
    if (!window.Swal) {
        const script = document.createElement("script");
        script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
        script.async = false;
        document.head.appendChild(script);
    }
})();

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
