$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // معالجة تغيير حالة اللغة عند النقر على البادج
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
                _token: csrfToken,
                status: statusValue,
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success(response.message || "تم تغيير حالة اللغة بنجاح", true);
                } else {
                    checkbox.prop("checked", !isChecked);
                    SweetAlertHelper.error(response.message || "حدث خطأ أثناء تغيير الحالة");
                }
            },
            error: function () {
                checkbox.prop("checked", !isChecked);
                SweetAlertHelper.error("حدث خطأ في الاتصال بالخادم");
            },
            complete: function () {
                checkbox.prop("disabled", false);
            },
        });
    });
});
