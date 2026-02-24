$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const $row = $(this).closest('tr');

        SweetAlertHelper.confirm("هل أنت متأكد من حذف هذا القسم؟", function () {
            $.ajax({
                url: `/admin/categories/${id}`,
                type: "DELETE",
                data: {
                    _token: csrfToken,
                },
                success: function (response) {
                    if (response.success) {
                        if (response.categories && response.categories.length > 0) {
                            let rows = "";
                            response.categories.forEach((cat) => {
                                rows += `
                                    <tr data-id="${cat.id}">
                                        <td><input class="form-check-input table-checkbox" type="checkbox" value="${cat.id}"></td>
                                        <td>${cat.id}</td>
                                        <td>${cat.en_name || '-'}</td>
                                        <td>${cat.ge_name || '-'}</td>
                                        <td>
                                            <img src="${cat.img ? '/' + cat.img : '/imgs/avatar1.png'}" 
                                                 alt="${cat.en_name}" 
                                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                                        </td>
                                        <td>
                                            <a href="" class="btn btn-outline-secondary btn-sm">
                                                عرض المقالات
                                            </a>
                                        </td>
                                        <td>${cat.updated_at ? cat.updated_at.split('T')[0] : 'N/A'}</td>
                                        <td>
                                            <div class="d-flex gap-2 justify-content-center">
                                                <button class="btn btn-success btn-sm"
                                                    onclick="showPreview('${cat.id}')"
                                                    style="width: 34px; height: 34px;">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="/admin/categories/${cat.id}/edit"
                                                    class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px;">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm table-delete-btn"
                                                        data-id="${cat.id}" 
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
                                    <td colspan="8" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="mb-0">لا توجد أقسام متاحة</p>
                                        </div>
                                    </td>
                                </tr>
                            `);
                        }
                        SweetAlertHelper.success(response.message);
                    }
                },
                error: function (xhr) {
                    SweetAlertHelper.error(xhr.responseJSON?.message || "حدث خطأ أثناء حذف القسم");
                },
            });
        });
    });
});
