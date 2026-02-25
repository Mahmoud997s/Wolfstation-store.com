$(document).ready(function () {
    // معالجة تغيير حالة البانر عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;

        // إيقاف السويتش مؤقتاً لمنع النقر المتكرر
        checkbox.prop("disabled", true);

        $.ajax({
            url: `/admin/bannars/${id}/change-status`,
            type: "POST",
            data: {
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    const msg = isChecked ? "تم تفعيل البانر بنجاح" : "تم إغلاق البانر بنجاح";
                    SweetAlertHelper.showAdminToast(msg, "success");
                } else {
                    checkbox.prop("checked", !isChecked);
                    const msg = response.message || "حدث خطأ أثناء تغيير الحالة";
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
