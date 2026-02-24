$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي مقالات للحذف");
            return;
        }

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} مقال/مقالات؟`,
            function () {
                $.ajax({
                    url: "/admin/articles/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.articles &&
                                response.articles.length > 0
                            ) {
                                let rows = "";
                                response.articles.forEach((article) => {
                                    rows += `
                                        <tr data-id="${article.id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                                article.id
                                            }"></td>
                                            <td>${article.id}</td>
                                            <td>${
                                                article.article_ar_name || "-"
                                            }</td>
                                            <td>${
                                                article.category_ar_name || "-"
                                            }</td>
                                            <td>
                                                <img src="${
                                                    article.img
                                                        ? "/" + article.img
                                                        : "/imgs/avatar1.png"
                                                }" alt="${
                                        article.article_ar_name
                                    }"
                                                    style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                            </td>
                                            <td>${
                                                article.updated_at
                                                    ? article.updated_at.split(
                                                          "T"
                                                      )[0]
                                                    : "N/A"
                                            }</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/articles/${
                                                        article.id
                                                    }/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${
                                                                article.id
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
                                        <td colspan="7" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد مقالات متاحة</p>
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
                            "حدث خطأ أثناء حذف المقالات المحددة"
                        );
                        console.error(
                            "Error deleting articles:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
