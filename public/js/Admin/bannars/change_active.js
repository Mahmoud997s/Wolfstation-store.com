$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // معالجة تغيير حالة البانر عند النقر على البادج
    $(document).on("click", ".status-badge", function (e) {
        e.preventDefault();

        const badge = $(this);
        const id = badge.data("id");
        const currentStatus = badge.data("status"); // 1 or 0
        const newStatus = currentStatus == 1 ? 0 : 1;

        // رسالة التأكيد
        const confirmMessage =
            currentStatus == 1
                ? "هل أنت متأكد من إلغاء تفعيل هذا البانر؟"
                : "هل أنت متأكد من تفعيل هذا البانر؟";

        SweetAlertHelper.confirm(confirmMessage, function () {
            // حفظ النص الأصلي للبادج
            const originalText = badge.text();
            const originalClass = badge.attr("class");

            // إضافة تأثير التحميل
            badge.text("جاري التحديث...");
            badge.css("opacity", "0.7");
            badge.css("pointer-events", "none");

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
                        // تحديث بيانات البادج
                        badge.data("status", newStatus);

                        // تغيير لون البادج بناءً على الحالة الجديدة
                        badge.removeClass("bg-success bg-secondary");

                        if (newStatus == 1) {
                            badge.addClass("bg-success").text("نشط");
                        } else {
                            badge.addClass("bg-secondary").text("غير نشط");
                        }

                        SweetAlertHelper.success(response.message);
                    } else {
                        SweetAlertHelper.error(
                            response.message || "حدث خطأ أثناء تغيير الحالة"
                        );
                        badge.text(originalText);
                        badge.attr("class", originalClass);
                    }
                },
                error: function () {
                    SweetAlertHelper.error("حدث خطأ في الاتصال بالخادم");
                    badge.text(originalText);
                    badge.attr("class", originalClass);
                },
                complete: function () {
                    badge.css("opacity", "1");
                    badge.css("pointer-events", "auto");
                },
            });
        });
    });
});
