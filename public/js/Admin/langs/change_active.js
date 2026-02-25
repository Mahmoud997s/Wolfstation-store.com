$(document).ready(function () {
    // معالجة تغيير حالة اللغة عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        // إرسال طلب AJAX
        $.ajax({
            url: `/admin/langs/${id}/change-status`,
            type: "POST",
            data: {
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    const msg = isChecked ? "تم تفعيل اللغة بنجاح" : "تم إغلاق اللغة بنجاح";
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
            },
        });
    });
});
