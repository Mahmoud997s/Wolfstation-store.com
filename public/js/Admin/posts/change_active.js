$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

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
                _token: csrfToken,
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success(response.message || "تم التحديث بنجاح", true);
                } else {
                    checkbox.prop("checked", !isChecked);
                    SweetAlertHelper.error("حدث خطأ أثناء التحديث");
                }
            },
            error: function () {
                checkbox.prop("checked", !isChecked);
                SweetAlertHelper.error("حدث خطأ في الاتصال بالخادم");
            },
            complete: function () {
                checkbox.prop("disabled", false);
            }
        });
    });
});
