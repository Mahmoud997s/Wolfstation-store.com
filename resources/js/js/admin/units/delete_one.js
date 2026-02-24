$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const unitName = $(this)
            .closest("tr")
            .find("td:nth-child(3)")
            .text()
            .trim();

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف العقار "${unitName}"؟`,
            function () {
                $.ajax({
                    url: `/admin/units/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (
                                response.units &&
                                response.units.length > 0
                            ) {
                                let rows = "";
                                response.units.forEach((unit) => {
                                    const arTranslation = unit.langs.find(
                                        (lang) => lang.language?.ramz === "ar"
                                    );

                                    rows += `
                                    <tr data-id="${unit.id}" 
                                        data-image="${unit.main_img || ''}"
                                        data-ar-name="${arTranslation?.name || "N/A"}"
                                        data-price="${unit.price}"
                                        data-updated-at="${unit.updated_at ? unit.updated_at.split("T")[0] : "N/A"}">
                                        <td>
                                            <input class="form-check-input table-checkbox" type="checkbox" value="${unit.id}">
                                        </td>
                                        <td>${unit.id}</td>
                                        <td>${arTranslation?.name || "N/A"}</td>
                                        <td>
                                            ${unit.main_img
                                                ? `<img src="/${unit.main_img}" alt="${arTranslation?.name || "Unit"}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">`
                                                : '<div class="text-muted">لا توجد صورة</div>'
                                            }
                                        </td>
                                        <td>
                                            <span class="badge bg-success fs-6">
                                                ${parseFloat(unit.price).toFixed(2)} $
                                            </span>
                                        </td>
                                        <td>${unit.updated_at ? unit.updated_at.split("T")[0] : "N/A"}</td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <a href="/admin/units/${unit.id}/edit"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                        data-id="${unit.id}"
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

                            SweetAlertHelper.success(response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                        SweetAlertHelper.error("حدث خطأ أثناء حذف العقار");
                    },
                });
            }
        );
    });
});