$(document).ready(function () {
    // معالجة تغيير حالة السعر عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;

        // الحصول على post_id من الرابط
        const pathSegments = window.location.pathname.split("/");
        const postsIndex = pathSegments.indexOf("posts");
        const postId = postsIndex !== -1 ? pathSegments[postsIndex + 1] : null;

        if (!postId) {
            SweetAlertHelper.showAdminToast("خطأ: لم يتم العثور على رقم المنتج", "error");
            checkbox.prop("checked", !isChecked);
            return;
        }

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        $.ajax({
            url: `/admin/posts/${postId}/prices/${id}/change-status`,
            type: "POST",
            data: {
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    const msg = isChecked ? "تم تفعيل السعر بنجاح" : "تم إغلاق السعر بنجاح";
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
