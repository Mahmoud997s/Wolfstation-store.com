$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".best-seller-badge", function (e) {
        e.preventDefault();

        const id = $(this).data("id");
        const currentStatus = $(this).data("status");
        const currentText = $(this).text();
        const newStatus = currentStatus == "1" ? "لا" : "نعم";

        const postOptionRow = $(this).closest("tr");
        const postOptionName = postOptionRow
            .find("td:nth-child(3)")
            .text()
            .trim(); // Adjust column index if necessary (Name is 3rd)

        SweetAlertHelper.confirm(
            `هل تريد تغيير حالة الأكثر مبيعاً للمنتج "<strong>${postOptionName}</strong>" من "${currentText}" إلى "${newStatus}"؟`,
            function () {
                $.ajax({
                    url: `/admin/posts/${id}/change-best-seller`,
                    type: "POST",
                    data: {
                        _token: csrfToken,
                    },
                    success: function (response) {
                        if (response.success) {
                            const badge = $(`[data-id="${id}"].best-seller-badge`);
                            if (response.is_best_seller) {
                                badge
                                    .removeClass("bg-secondary")
                                    .addClass("bg-success");
                                badge.data("status", "1");
                                badge.text("نعم");
                            } else {
                                badge
                                    .removeClass("bg-success")
                                    .addClass("bg-secondary");
                                badge.data("status", "0");
                                badge.text("لا");
                            }

                            SweetAlertHelper.success(
                                "تم تغيير حالة الأكثر مبيعاً بنجاح",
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
