$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي عقارات للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} عقار/عقارات؟`,
            function () {
                $.ajax({
                    url: "/admin/units/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: JSON.stringify(selectedIds), // 🔥 حول ال array إلى JSON string
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.units && response.units.length > 0) {
                                let rows = "";
                                response.units.forEach((unit) => {
                                    const arTranslation = unit.langs.find(
                                        (lang) => lang.language?.ramz === "ar"
                                    );

                                    rows += `
                                        <tr data-id="${unit.id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                                unit.id
                                            }"></td>
                                            <td>${unit.id}</td>
                                            <td>${
                                                arTranslation?.name || "N/A"
                                            }</td>
                                            <td>
                                                ${
                                                    unit.main_img
                                                        ? `<img src="/${
                                                              unit.main_img
                                                          }" alt="${
                                                              arTranslation?.name ||
                                                              "Unit"
                                                          }" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">`
                                                        : '<div class="text-muted">لا توجد صورة</div>'
                                                }
                                            </td>
                                            <td>
                                                <span class="badge bg-success fs-6">
                                                    ${parseFloat(
                                                        unit.price
                                                    ).toFixed(2)} $
                                                </span>
                                            </td>
                                            <td>${
                                                unit.updated_at
                                                    ? unit.updated_at.split(
                                                          "T"
                                                      )[0]
                                                    : "N/A"
                                            }</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/units/${
                                                        unit.id
                                                    }/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${unit.id}"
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
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد عقارات متاحة</p>
                                                <a href="/admin/units/create" class="btn btn-primary mt-3">
                                                    <i class="fas fa-plus me-1"></i> إضافة أول عقار
                                                </a>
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
                            "حدث خطأ أثناء حذف العقارات المحددة"
                        );
                        console.error(
                            "Error deleting units:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
