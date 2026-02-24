$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي إعدادات للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} إعدادات؟`,
            function () {
                $.ajax({
                    url: "/admin/settings/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.settings &&
                                response.settings.length > 0
                            ) {
                                let rows = "";
                                response.settings.forEach((setting) => {
                                    // إعداد badges للأذونات
                                    const langsPermissions = [
                                        {
                                            key: "show",
                                            value: setting.langs_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.langs_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.langs_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.langs_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.langs_delete_multiple,
                                        },
                                    ];

                                    const homePermissions = [
                                        {
                                            key: "show",
                                            value: setting.home_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.home_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.home_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.home_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.home_delete_multiple,
                                        },
                                    ];

                                    const categoriesPermissions = [
                                        {
                                            key: "show",
                                            value: setting.categories_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.categories_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.categories_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.categories_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.categories_delete_multiple,
                                        },
                                    ];

                                    const articlesPermissions = [
                                        {
                                            key: "show",
                                            value: setting.articles_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.articles_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.articles_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.articles_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.articles_delete_multiple,
                                        },
                                    ];

                                    const flightsPermissions = [
                                        {
                                            key: "show",
                                            value: setting.flights_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.flights_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.flights_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.flights_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.flights_delete_multiple,
                                        },
                                    ];

                                    const adminsPermissions = [
                                        {
                                            key: "show",
                                            value: setting.admins_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.admins_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.admins_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.admins_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.admins_delete_multiple,
                                        },
                                    ];

                                    const settingsPermissions = [
                                        {
                                            key: "show",
                                            value: setting.settings_show,
                                        },
                                        {
                                            key: "create",
                                            value: setting.settings_create,
                                        },
                                        {
                                            key: "edit",
                                            value: setting.settings_edit,
                                        },
                                        {
                                            key: "delete",
                                            value: setting.settings_delete,
                                        },
                                        {
                                            key: "delete_multiple",
                                            value: setting.settings_delete_multiple,
                                        },
                                    ];

                                    rows += `
                                        <tr data-id="${setting.id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                                setting.id
                                            }"></td>
                                            <td>${setting.id}</td>
                                            <td>${setting.name}</td>
                                            <td>
                                                <span class="badge bg-${
                                                    setting.categories_ai
                                                        ? "success"
                                                        : "danger"
                                                }">
                                                    ${
                                                        setting.categories_ai
                                                            ? "مفعل"
                                                            : "غير مفعل"
                                                    }
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-${
                                                    setting.articles_ai
                                                        ? "success"
                                                        : "danger"
                                                }">
                                                    ${
                                                        setting.articles_ai
                                                            ? "مفعل"
                                                            : "غير مفعل"
                                                    }
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${langsPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${homePermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${categoriesPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${articlesPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${flightsPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${adminsPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1 justify-content-center">
                                                    ${settingsPermissions
                                                        .map(
                                                            (perm) =>
                                                                `<span class="badge bg-${
                                                                    perm.value
                                                                        ? "success"
                                                                        : "secondary"
                                                                }" title="${
                                                                    perm.key
                                                                }">${perm.key.substring(
                                                                    0,
                                                                    1
                                                                )}</span>`
                                                        )
                                                        .join("")}
                                                </div>
                                            </td>
                                            <td>${
                                                setting.updated_at
                                                    ? setting.updated_at.split(
                                                          "T"
                                                      )[0]
                                                    : "N/A"
                                            }</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/settings/${
                                                        setting.id
                                                    }/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${
                                                                setting.id
                                                            }"
                                                            style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-trash m-0"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    `;
                                });
                                $("#dataTable tbody").html(rows);
                            } else {
                                $("#dataTable tbody").html(`
                                    <tr class="no-results">
                                        <td colspan="14" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-gear fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد إعدادات متاحة</p>
                                            </div>
                                        </td>
                                    </tr>
                                `);
                            }

                            // ✅ تصفير التحديد بعد إعادة بناء الجدول
                            tableSelectAll.clearSelection();

                            SweetAlertHelper.success(response.message);
                        } else {
                            SweetAlertHelper.error(
                                response.message || "حدث خطأ أثناء الحذف"
                            );
                        }
                    },
                    error: function (xhr) {
                        SweetAlertHelper.error(
                            "حدث خطأ أثناء حذف الإعدادات المحددة"
                        );
                        console.error(
                            "Error deleting settings:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
