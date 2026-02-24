$(document).ready(function () {
    // 1. الحصول على توكن الحماية من الميتا تاج
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // 2. ربط حدث النقر على زر "حذف المحدد" للبانرات
    $(document).on("click", "#tableBulkDelete", function (e) {
        e.preventDefault();

        // 3. جلب مصفوفة معرفات البانرات المحددة
        const selectedIds = tableSelectAll.getSelectedIds();
        if (selectedIds.length === 0) {
            SweetAlertHelper.error("لم يتم تحديد أي بانرات للحذف");
            return;
        }

        // 4. عرض تحذير تأكيد قبل الحذف
        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${selectedIds.length} بانر؟`,
            function () {
                // 5. إرسال طلب AJAX POST للحذف المتعدد
                $.ajax({
                    url: "/admin/bannars/delete-multiple", // ⬅️ المسار المطابق للروت
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: selectedIds, // ⬅️ المصفوفة ترسل كما هي
                    },
                    success: function (response) {
                        if (response.success) {
                            // 6. إذا كانت الاستجابة ناجحة، أعِد بناء الجدول
                            if (
                                response.bannars &&
                                response.bannars.length > 0
                            ) {
                                let rows = "";
                                response.bannars.forEach((bannar) => {
                                    // تنسيق التاريخ
                                    const updatedAt = bannar.updated_at
                                        ? bannar.updated_at.split("T")[0]
                                        : "N/A";
                                    // بناء وسم الحالة النشط/غير النشط
                                    const statusBadge = bannar.is_active
                                        ? '<span class="badge bg-success status-badge" style="cursor: pointer;" data-id="' +
                                          bannar.Bannar_id +
                                          '" data-status="1">نشط</span>'
                                        : '<span class="badge bg-secondary status-badge" style="cursor: pointer;" data-id="' +
                                          bannar.Bannar_id +
                                          '" data-status="0">غير نشط</span>';
                                    // تقليم الوصف إذا كان طويلاً
                                    const shortDescribe = bannar.describe
                                        ? bannar.describe.length > 50
                                            ? bannar.describe.substring(0, 50) +
                                              "..."
                                            : bannar.describe
                                        : "بدون وصف";
                                    // عرض الصورة المصغرة إذا وجدت
                                    const imageThumb = bannar.img
                                        ? `<img src="/imgs/Bannars/${bannar.img}" alt="بانر" style="width: 80px; height: 40px; object-fit: cover; border-radius: 4px;">`
                                        : '<span class="text-muted">بدون صورة</span>';

                                    // ⬇️ بناء صف الجدول الجديد (يجب أن يتطابق مع هيكل blade)
                                    rows += `
                                        <tr data-id="${bannar.Bannar_id}">
                                            <td><input class="form-check-input table-checkbox" type="checkbox" value="${bannar.Bannar_id}"></td>
                                            <td>${bannar.Bannar_id}</td>
                                            <td class="text-center">${bannar.link}</td>
                                            <td class="text-center">${shortDescribe}</td>
                                            <td class="text-center">${imageThumb}</td>
                                            <td class="text-center">${statusBadge}</td>
                                            <td>${updatedAt}</td>
                                            <td>
                                                <div class="d-flex gap-2 justify-content-center">
                                                    <a href="/admin/bannars/${bannar.Bannar_id}/edit"
                                                        class="btn btn-warning btn-sm d-flex align-items-center justify-content-center"
                                                        style="width: 34px; height: 34px; padding: 0;"
                                                        title="تعديل">
                                                        <i class="fas fa-edit m-0"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm table-delete-btn d-flex align-items-center justify-content-center"
                                                            data-id="${bannar.Bannar_id}"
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
                                // 7. إذا لم توجد بانرات بعد الحذف، عرض رسالة فارغة
                                $("#dataTable tbody").html(`
                                    <tr class="no-results">
                                        <td colspan="8" class="text-center py-4">
                                            <div class="empty-state">
                                                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                                <p class="mb-0">لا توجد بانرات متاحة</p>
                                            </div>
                                        </td>
                                    </tr>
                                `);
                            }

                            // 8. تصفير التحديد بعد إعادة بناء الجدول
                            tableSelectAll.clearSelection();

                            // 9. عرض رسالة نجاح
                            SweetAlertHelper.success(response.message);
                        } else {
                            // 10. إذا فشل الحذف، عرض رسالة خطأ
                            SweetAlertHelper.error(
                                response.message || "حدث خطأ أثناء الحذف"
                            );
                        }
                    },
                    error: function (xhr) {
                        // 11. معالجة أخطاء الاتصال أو الخادم
                        SweetAlertHelper.error(
                            "حدث خطأ أثناء حذف البانرات المحددة"
                        );
                    },
                });
            }
        );
    });
});
