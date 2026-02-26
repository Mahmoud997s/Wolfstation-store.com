jQuery(function ($) {
    "use strict";
    console.log("🚀 Admin Status Unified JS Active");

    $(document).on("change", ".status-toggle", function (e) {
        const checkbox = $(this);
        const id = checkbox.data("id");
        const model = checkbox.data("model");
        const column = checkbox.data("column") || 'is_active';
        const isChecked = checkbox.prop("checked");
        const statusValue = isChecked ? 1 : 0;

        if (!model || !id) {
            console.error("Missing data-model or data-id on toggle switch");
            return;
        }

        checkbox.prop("disabled", true);

        $.ajax({
            url: "/admin/change-status",
            type: "POST",
            data: {
                model: model,
                id: id,
                column: column,
                status: statusValue,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response.success) {
                    SweetAlertHelper.showAdminToast("تم التحديث بنجاح", "success");
                } else {
                    checkbox.prop("checked", !isChecked);
                    const msg = response.message || "حدث خطأ أثناء تغيير الحالة";
                    SweetAlertHelper.showAdminToast(msg, "error");
                    console.error("Status Update Error:", response);
                }
            },
            error: function (xhr) {
                checkbox.prop("checked", !isChecked);
                const errorMsg = xhr.responseJSON?.message || "حدث خطأ في الاتصال بالخادم";
                SweetAlertHelper.showAdminToast(errorMsg, "error");
                console.error("AJAX Error:", xhr);
            },
            complete: function () {
                checkbox.prop("disabled", false);
            }
        });
    });
});
