$(document).ready(function () {
    // معالجة تغيير حالة المنتج أو الأكثر مبيعاً
    $(document).on("change", ".status-toggle, .best-seller-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;
        
        const isStatusToggle = checkbox.hasClass("status-toggle");
        const url = isStatusToggle 
            ? `/admin/posts/${id}/change-status` 
            : `/admin/posts/${id}/change-best-seller`;

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        $.ajax({
            url: url,
            type: "POST",
            data: {
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    let msg = "";
                    if (isStatusToggle) {
                        msg = isChecked ? "تم تفعيل المنتج بنجاح" : "تم إغلاق المنتج بنجاح";
                    } else {
                        msg = isChecked ? "تم تفعيل حالة الأكثر مبيعاً" : "تم إلغاء حالة الأكثر مبيعاً";
                    }
                    SweetAlertHelper.showAdminToast(msg, "success");
                } else {
                    checkbox.prop("checked", !isChecked);
                    const msg = response.message || "حدث خطأ أثناء التحديث";
                    SweetAlertHelper.showAdminToast(msg, "error");
                }
            },
            error: function () {
                checkbox.prop("checked", !isChecked);
                SweetAlertHelper.showAdminToast("حدث خطأ في الاتصال بالخادم", "error");
            },
            complete: function () {
                checkbox.prop("disabled", false);
            }
        });
    });
});
