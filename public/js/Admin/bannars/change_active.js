$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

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
                _token: csrfToken,
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success(response.message || "تم تغيير حالة البانر بنجاح", true);
                } else {
                    // إرجاع السويتش لحالته الأصلية في حالة فشل السيرفر
                    checkbox.prop("checked", !isChecked);
                    SweetAlertHelper.error(response.message || "حدث خطأ أثناء تغيير الحالة");
                }
            },
            error: function () {
                // إرجاع السويتش لحالته الأصلية في حالة خطأ الاتصال
                checkbox.prop("checked", !isChecked);
                SweetAlertHelper.error("حدث خطأ في الاتصال بالخادم");
            },
            complete: function () {
                // إعادة تفعيل السويتش
                checkbox.prop("disabled", false);
            }
        });
    });
});
