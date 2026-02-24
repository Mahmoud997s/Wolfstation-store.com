$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const $row = $(this).closest("tr");

        SweetAlertHelper.confirm(
            "هل أنت متأكد من حذف هذا المشرف؟",
            function () {
                $.ajax({
                    url: `/admin/admins/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
                    },
                    success: function (response) {
                        if (response.success) {
                            if (response.admins && response.admins.length > 0) {
                                let rows = "";
                                response.admins.forEach((admin) => {
                                    // استخدام المسار الصحيح للصور
                                    const adminImage = admin.img
                                        ? `/${admin.img}`
                                        : "/images/default-avatar.png";

                                    rows += `
                                    <tr data-id="${admin.id}">
                                        <td>
                                            ${
                                                currentAdminId != admin.id
                                                    ? `<input class="form-check-input table-checkbox" type="checkbox" value="${admin.id}">`
                                                    : `<input class="form-check-input" type="checkbox" disabled title="لا يمكنك حذف حسابك الخاص">`
                                            }
                                        </td>
                                        <td>${admin.id}</td>
                                        <td>
                                            ${admin.name}
                                            ${
                                                currentAdminId == admin.id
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
                                            <img src="${adminImage}" 
                                                 alt="${admin.name}" 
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
                                                    admin.id
                                                }/edit"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                ${
                                                    currentAdminId != admin.id
                                                        ? `<button class="btn btn-danger btn-sm table-delete-btn"
                                                            data-id="${admin.id}" 
                                                            style="width: 34px; height: 34px;">
                                                        <i class="fas fa-trash"></i>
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

                            // إعادة تعيين التحديدات
                            if (typeof tableSelectAll !== "undefined") {
                                tableSelectAll.clearSelection();
                            }

                            SweetAlertHelper.success(response.message);
                        } else {
                            SweetAlertHelper.error(
                                response.message || "حدث خطأ أثناء الحذف"
                            );
                        }
                    },
                    error: function (xhr) {
                        SweetAlertHelper.error(
                            xhr.responseJSON?.message ||
                                "حدث خطأ أثناء حذف المشرف"
                        );
                        console.error(
                            "Error deleting admin:",
                            xhr.responseText
                        );
                    },
                });
            }
        );
    });
});
