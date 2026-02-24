$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");
    const postId = $('meta[name="post-id"]').attr("content");

    $(document).on("click", ".status-badge", function (e) {
        e.preventDefault();

        const id = $(this).data("id");
        const currentStatus = $(this).data("status");
        const currentText = $(this).text();
        const newStatus = currentStatus == "1" ? "غير نشط" : "نشط";

        if (!postId) {
            SweetAlertHelper.error("خطأ في البيانات: لم يتم العثور على المنتج");
            return;
        }

        const postOptionRow = $(this).closest("tr");
        const postOptionName = postOptionRow
            .find("td:nth-child(3)")
            .text()
            .trim();

        SweetAlertHelper.confirm(
            `هل تريد تغيير حالة الخيار "<strong>${postOptionName}</strong>" من "${currentText}" إلى "${newStatus}"؟`,
            function () {
                $.ajax({
                    url: `/admin/posts/${postId}/options/${id}/change-status`,
                    type: "POST",
                    data: {
                        _token: csrfToken,
                    },
                    success: function (response) {
                        if (response.success) {
                            const badge = $(`[data-id="${id}"].status-badge`);
                            if (response.is_active) {
                                badge
                                    .removeClass("bg-secondary")
                                    .addClass("bg-success");
                                badge.data("status", "1");
                                badge.text("نشط");
                            } else {
                                badge
                                    .removeClass("bg-success")
                                    .addClass("bg-secondary");
                                badge.data("status", "0");
                                badge.text("غير نشط");
                            }

                            SweetAlertHelper.success(
                                "تم تغيير الحالة بنجاح",
                                true
                            );
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء تغيير الحالة");
                    },
                });
            },
            {
                title: "تأكيد تغيير الحالة",
                confirmButtonText: "نعم، غير الحالة",
                cancelButtonText: "إلغاء",
            }
        );
    });
});
