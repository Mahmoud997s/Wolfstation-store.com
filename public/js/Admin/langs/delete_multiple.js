$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي صفحات رئيسية للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} صفحة رئيسية؟`,
            function () {
                $.ajax({
                    url: "/admin/homes/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.homes && response.homes.length > 0) {
                                let rows = "";
                                response.homes.forEach((home) => {
                                    const updatedAt = home.updated
                                        ? home.updated.split("T")[0]
                                        : "N/A";
                                    const languageName = home.language
                                        ? home.language.name
                                        : "غير محدد";
                                    const statusBadge = home.shoo
                                        ? '<span class="badge bg-success">منشور</span>'
                                        : '<span class="badge bg-secondary">غير منشور</span>';

                                    rows += `
                                        <tr data-id="${home.home_id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${home.home_id}"></td>
                                            <td>${home.home_id}</td>
                                            <td class="text-center">${languageName}</td>
                                            <td class="text-center">${home.title}</td>
                                            <td class="text-center">${statusBadge}</td>
                                            <td>${updatedAt}</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/homes/${home.home_id}/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;"
                                                        title="تعديل">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-info btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;" 
                                                        title="معاينة"
                                                        onclick="Preview${home.home_id}()">
                                                        <i class="fas fa-eye m-0"></i>
                                                    </button>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${home.home_id}"
                                                            style="width: 34px; height: 34px; padding: 0;"
                                                            title="حذف">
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
                                                <p class="mb-0">لا توجد صفحات رئيسية متاحة</p>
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
                            "حدث خطأ أثناء حذف الصفحات الرئيسية المحددة"
                        );
                        console.error(
                            "Error deleting homes:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
