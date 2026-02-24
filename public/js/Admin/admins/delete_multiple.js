$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // دالة لتصفية الـ IDs وإزالة الأدمن الحالي
    function getFilteredAdminIds() {
        const selectedIds = tableSelectAll.getSelectedIds();
        return selectedIds.filter((id) => id != currentAdminId);
    }

    // دالة للتحقق مما إذا كان المستخدم قد حدد نفسه
    function hasSelfSelected() {
        const selectedIds = tableSelectAll.getSelectedIds();
        return selectedIds.some((id) => id == currentAdminId);
    }

    // تحديث عدد المحددين مع استبعاد الأدمن الحالي
    function updateSelectedCount() {
        const filteredCount = getFilteredAdminIds().length;
        const hasSelf = hasSelfSelected();

        $("#tableSelectedCount").text(filteredCount);

        if (filteredCount > 0) {
            $("#tableBulkDelete").prop("disabled", false);
        } else {
            $("#tableBulkDelete").prop("disabled", true);
        }

        // إظهار تحذير إذا كان المستخدم قد حدد نفسه
        if (hasSelf) {
            $("#tableSelectedCount").parent().addClass("text-warning");
            $("#tableSelectedCount").html(
                `${filteredCount} <small>(لا يشمل حسابك)</small>`
            );
        } else {
            $("#tableSelectedCount").parent().removeClass("text-warning");
        }
    }

    // تحديث العدد عند التحديد أو إلغاء التحديد
    $(document).on("change", ".table-checkbox", function () {
        setTimeout(updateSelectedCount, 0);
    });

    $(document).on("click", "#tableSelectAll", function () {
        setTimeout(updateSelectedCount, 0);
    });

    // الحذف المتعدد
    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const filteredIds = getFilteredAdminIds();
        const hasSelf = hasSelfSelected();

        if (filteredIds.length === 0) {
            if (hasSelf) {
                SweetAlertHelper.warning(
                    "لا يمكنك حذف حسابك الخاص",
                    "حدد إدمنز آخرين للحذف"
                );
            } else {
                SweetAlertHelper.error("لم يتم تحديد أي إدمنز للحذف");
            }
            return;
        }

        let message = `هل أنت متأكد من حذف ${filteredIds.length} أدمن/إدمنز؟`;

        // إذا كان المستخدم قد حدد نفسه بالإضافة إلى آخرين
        if (hasSelf) {
            message = `
                <div class="text-start">
                    <p class="mb-2">لاحظ: لا يمكن حذف حسابك الخاص.</p>
                    <p class="mb-0">هل أنت متأكد من حذف ${filteredIds.length} أدمن/إدمنز؟</p>
                </div>
            `;
        }

        SweetAlertHelper.confirm(message, function () {
            $.ajax({
                url: "/admin/admins/delete-multiple",
                type: "POST",
                data: {
                    _token: csrfToken,
                    ids: filteredIds,
                },
                success: function (response) {
                    if (response.success) {
                        if (response.admins && response.admins.length > 0) {
                            let rows = "";
                            response.admins.forEach((admin) => {
                                const isCurrentAdmin =
                                    admin.admin_id == currentAdminId;
                                const adminImage = admin.img
                                    ? `/${admin.img}`
                                    : "/images/default-avatar.png";

                                rows += `
                                    <tr data-id="${admin.admin_id}" ${
                                    isCurrentAdmin
                                        ? 'data-current-admin="true"'
                                        : ""
                                }>
                                        <td>
                                            ${
                                                !isCurrentAdmin
                                                    ? `<input class="form-check-input table-checkbox" type="checkbox" value="${admin.admin_id}">`
                                                    : `<input class="form-check-input" type="checkbox" disabled title="لا يمكنك حذف حسابك الخاص">`
                                            }
                                        </td>
                                        <td>${admin.admin_id}</td>
                                        <td>
                                            ${admin.name}
                                            ${
                                                isCurrentAdmin
                                                    ? '<span class="badge bg-primary me-2">حسابك</span>'
                                                    : ""
                                            }
                                        </td>
                                        <td>${admin.email}</td>
                                        <td>
                                            ${
                                                admin.settings
                                                    ? `<span class="badge bg-info">${admin.settings.name}</span>`
                                                    : '<span class="badge bg-secondary">بدون وظيفة</span>'
                                            }
                                        </td>
                                        <td>
                                            <img src="${adminImage}" alt="${
                                    admin.name
                                }"
                                                style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                        </td>
                                        <td>${
                                            admin.updated_at
                                                ? admin.updated_at.split("T")[0]
                                                : "N/A"
                                        }</td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="/admin/admins/${
                                                    admin.admin_id
                                                }/edit"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px; padding: 0;">
                                                    <i class="fas fa-edit m-0"></i>
                                                </a>
                                                ${
                                                    !isCurrentAdmin
                                                        ? `<button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                        data-id="${admin.admin_id}"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-trash m-0"></i>
                                                    </button>`
                                                        : ""
                                                }
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            });
                            $("#dataTable tbody").html(rows);
                        } else {
                            $("#dataTable tbody").html(`
                                <tr class="no-results">
                                    <td colspan="8" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                            <p class="mb-0">لا توجد مشرفين متاحين</p>
                                        </div>
                                    </td>
                                </tr>
                            `);
                        }

                        // ✅ تصفير التحديد بعد إعادة بناء الجدول
                        tableSelectAll.clearSelection();
                        updateSelectedCount();

                        SweetAlertHelper.success(response.message);
                    } else {
                        SweetAlertHelper.error(
                            response.message || "حدث خطأ أثناء الحذف"
                        );
                    }
                },
                error: function (xhr) {
                    SweetAlertHelper.error(
                        "حدث خطأ أثناء حذف المشرفين المحددين"
                    );
                    console.error("Error deleting admins:", xhr.responseText);
                },
            });
        });
    });

    // تهيئة العدد عند تحميل الصفحة
    updateSelectedCount();
});
