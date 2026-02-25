$(document).ready(function () {
    console.log("🚀 DEPLOY_CHECK_2026_02_25_01: Admin JS Sync Active");

    // معالجة تغيير حالة القسم عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        $.ajax({
            url: `/admin/cats/${id}/change-status`,
            type: "POST",
            data: {
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    const msg = isChecked ? "تم تفعيل القسم بنجاح" : "تم إغلاق القسم بنجاح";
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
// END_OF_FILE_SYNC_CHECK_01

