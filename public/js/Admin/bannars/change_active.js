$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // معالجة تغيير حالة البانر عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const newStatus = isChecked ? 1 : 0;

        // إيقاف السويتش مؤقتاً لمنع النقر المتعدد
        checkbox.prop("disabled", true);

        // إرسال طلب AJAX
        $.ajax({
            url: `/admin/bannars/${id}/change-status`,
            type: "POST",
            data: {
                _token: csrfToken,
                status: newStatus,
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success(response.message, true);
                } else {
                    // إرجاع الحالة الأصلية لو فشل
                    checkbox.prop("checked", !isChecked);
                    SweetAlertHelper.error(response.message || "حدث خطأ أثناء تغيير الحالة");
                }
            },
            error: function () {
                // إرجاع الحالة الأصلية لو حصل خطأ في الاتصال
                checkbox.prop("checked", !isChecked);
                SweetAlertHelper.error("حدث خطأ في الاتصال بالخادم");
            },
            complete: function () {
                checkbox.prop("disabled", false);
            },
        });
    });
});
