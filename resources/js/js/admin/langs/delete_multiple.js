$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي لغات للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} لغة(لغات)؟`,
            function () {
                $.ajax({
                    url: "/admin/languages/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.languages &&
                                response.languages.length > 0
                            ) {
                                let rows = "";
                                response.languages.forEach((lang) => {
                                    rows += `
                                        <tr data-id="${lang.id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                                lang.id
                                            }"></td>
                                            <td>${lang.id}</td>
                                            <td class="text-center">${
                                                lang.name
                                            }</td>
                                            <td class="text-center">${
                                                lang.ramz
                                            }</td>
                                            <td class="text-center">${
                                                lang.name_site
                                            }</td>
                                            <td>${
                                                lang.updated_at
                                                    ? lang.updated_at.split(
                                                          "T"
                                                      )[0]
                                                    : "N/A"
                                            }</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/languages/${
                                                        lang.id
                                                    }/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${lang.id}"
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
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد لغات متاحة</p>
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
                            "حدث خطأ أثناء حذف اللغات المحددة"
                        );
                        console.error(
                            "Error deleting languages:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
