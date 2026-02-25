$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");
    const postId = $('meta[name="post-id"]').attr("content");

    // معالجة تغيير حالة الخيار عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");

        if (!postId) {
            SweetAlertHelper.error("خطأ في البيانات: لم يتم العثور على المنتج");
            checkbox.prop("checked", !isChecked);
            return;
        }

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        $.ajax({
            url: `/admin/posts/${postId}/options/${id}/change-status`,
            type: "POST",
            data: {
                _token: csrfToken,
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success("تم تغيير الحالة بنجاح", true);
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
            }
        });
    });
});
