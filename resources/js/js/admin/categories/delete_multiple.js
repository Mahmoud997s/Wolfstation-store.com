$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي أقسام للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} قسم/أقسام؟`,
            function () {
                $.ajax({
                    url: "/admin/categories/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.categories &&
                                response.categories.length > 0
                            ) {
                                let rows = "";
                                response.categories.forEach((cat) => {
                                    rows += `
                                        <tr data-id="${cat.id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                                cat.id
                                            }"></td>
                                            <td>${cat.id}</td>
                                            <td>${cat.en_name}</td>
                                            <td>${cat.ge_name}</td>
                                            <td>
                                                <img src="/${cat.img}" alt="${
                                        cat.en_name
                                    }"
                                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                            </td>
                                            <td>
                                                <a href="" class="btn btn-outline-secondary btn-sm">
                                                    عرض المقالات
                                                </a>
                                            </td>
                                            <td>${
                                                cat.updated_at
                                                    ? cat.updated_at.split(
                                                          "T"
                                                      )[0]
                                                    : "N/A"
                                            }</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <button class="btn btn-success btn-sm"
                                                        onclick="showPreview('${
                                                            cat.id
                                                        }')"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-eye m-0"></i>
                                                    </button>
                                                    <a href="/admin/categories/${
                                                        cat.id
                                                    }/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${cat.id}"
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
                                        <td colspan="8" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد أقسام متاحة</p>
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
                            "حدث خطأ أثناء حذف الأقسام المحددة"
                        );
                        console.error(
                            "Error deleting categories:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
