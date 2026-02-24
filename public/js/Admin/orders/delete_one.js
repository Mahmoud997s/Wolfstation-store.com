$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("name");
        const currentPage = getCurrentPage();
        const perPage = getPerPage();

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف الطلب رقم "${name}"؟`,
            function () {
                $.ajax({
                    url: `/admin/orders/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
                        page: currentPage,
                        per_page: perPage,
                    },
                    success: function (response) {
                        if (response.success) {
                            $("#dataTable tbody").html(response.html);
                            $("#pagination-container").html(response.pagination);
                            $("#info-container").html(response.info);

                            SweetAlertHelper.success("تم حذف الطلب بنجاح");
                            
                            if(typeof updateBulkDeleteButton === 'function') updateBulkDeleteButton();
                        }
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON ? xhr.responseJSON.message : "حدث خطأ أثناء حذف الطلب";
                        SweetAlertHelper.error(msg);
                    },
                });
            }
        );
    });

    function getCurrentPage() {
        const activePage = $(".pagination .page-item.active .page-link").text();
        return activePage ? parseInt(activePage) : 1;
    }

    function getPerPage() {
        const perPageText = $("#perPageToggle").text();
        const match = perPageText.match(/\d+/);
        return match ? parseInt(match[0]) : 10;
    }
});
