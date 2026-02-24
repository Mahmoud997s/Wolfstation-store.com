$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");

        SweetAlertHelper.confirm(
            "هل أنت متأكد من حذف هذا المقال؟",
            function () {
                $.ajax({
                    url: `/admin/articles/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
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
                                            }" 
                                                 alt="${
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
                                                    style="width: 34px; height: 34px;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm table-delete-btn"
                                                        data-id="${article.id}" 
                                                        style="width: 34px; height: 34px;">
                                                    <i class="fas fa-trash"></i>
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
                            SweetAlertHelper.success(response.message);
                        }
                    },
                    error: function (xhr) {
                        SweetAlertHelper.error(
                            xhr.responseJSON?.message ||
                                "حدث خطأ أثناء حذف المقال"
                        );
                    },
                });
            }
        );
    });
});
