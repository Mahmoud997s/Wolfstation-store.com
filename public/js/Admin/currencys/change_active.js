$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".status-badge", function (e) {
        e.preventDefault();

        const id = $(this).data("id");
        const currentStatus = $(this).data("status");
        const currentText = $(this).text();
        const newStatus = currentStatus == "1" ? "غير نشط" : "نشط";

        const currencyRow = $(this).closest("tr");
        const currencyName = currencyRow.find("td:nth-child(3)").text().trim();

        SweetAlertHelper.confirm(
            `هل تريد تغيير حالة العملة "<strong>${currencyName}</strong>" من "${currentText}" إلى "${newStatus}"؟`,
            function () {
                $.ajax({
                    url: `/admin/currencys/${id}/change-status`,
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
