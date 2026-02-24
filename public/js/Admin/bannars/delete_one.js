$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");

        SweetAlertHelper.confirm(
            "هل أنت متأكد من حذف هذا البانر؟",
            function () {
                $.ajax({
                    url: `/admin/bannars/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.bannars &&
                                response.bannars.length > 0
                            ) {
                                let rows = "";
                                response.bannars.forEach((bannar) => {
                                    const imgSrc = bannar.img
                                        ? `/imgs/Bannars/${bannar.img}`
                                        : "";
                                    const imgHtml = bannar.img
                                        ? `<img src="${imgSrc}" alt="بانر" style="width: 80px; height: 40px; object-fit: cover; border-radius: 4px;">`
                                        : '<span class="text-muted">بدون صورة</span>';

                                    rows += `
                                    <tr data-id="${bannar.Bannar_id}">
                                        <td><input class="form-check-input table-checkbox" type="checkbox" value="${
                                            bannar.Bannar_id
                                        }"></td>
                                        <td>${bannar.Bannar_id}</td>
                                        <td class="text-center">${
                                            bannar.link || ""
                                        }</td>
                                        <td class="text-center">${
                                            bannar.describe
                                                ? bannar.describe.substring(
                                                      0,
                                                      50
                                                  ) +
                                                  (bannar.describe.length > 50
                                                      ? "..."
                                                      : "")
                                                : ""
                                        }</td>
                                        <td class="text-center">${imgHtml}</td>
                                        <td class="text-center">
                                            ${
                                                bannar.is_active
                                                    ? `<span class="badge bg-success status-badge" style="cursor: pointer;"
                                                        data-id="${bannar.Bannar_id}" data-status="1">نشط</span>`
                                                    : `<span class="badge bg-secondary status-badge" style="cursor: pointer;"
                                                        data-id="${bannar.Bannar_id}" data-status="0">غير نشط</span>`
                                            }
                                        </td>
                                        <td>${
                                            bannar.updated_at
                                                ? bannar.updated_at.split(
                                                      "T"
                                                  )[0]
                                                : "N/A"
                                        }</td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="/admin/bannars/${
                                                    bannar.Bannar_id
                                                }/edit"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px; padding: 0;"
                                                    title="تعديل">
                                                    <i class="fas fa-edit m-0"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                        data-id="${
                                                            bannar.Bannar_id
                                                        }"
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
                                    <td colspan="9" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                            <p class="mb-0">لا توجد بانرات متاحة</p>
                                        </div>
                                    </td>
                                </tr>
                            `);
                            }

                            SweetAlertHelper.success(response.message);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف البانر");
                    },
                });
            }
        );
    });
});
