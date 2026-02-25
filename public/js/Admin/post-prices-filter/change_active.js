$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // معالجة تغيير حالة السعر عند النقر على السويتش (Toggle)
    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const isChecked = checkbox.prop("checked");

        // الحصول على post_id من الرابط
        const pathSegments = window.location.pathname.split("/");
        const postsIndex = pathSegments.indexOf("posts");
        const postId = postsIndex !== -1 ? pathSegments[postsIndex + 1] : null;

        if (!postId) {
            SweetAlertHelper.error("خطأ: لم يتم العثور على رقم المنتج");
            checkbox.prop("checked", !isChecked);
            return;
        }

        // إيقاف السويتش مؤقتاً
        checkbox.prop("disabled", true);

        $.ajax({
            url: `/admin/posts/${postId}/prices/${id}/change-status`,
            type: "POST",
            data: {
                _token: csrfToken,
                status: statusValue
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.success("تم تغيير حالة السعر بنجاح", true);
                } else {
                    checkbox.prop("checked", !isChecked);
                    SweetAlertHelper.error("حدث خطأ أثناء تغيير الحالة");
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
