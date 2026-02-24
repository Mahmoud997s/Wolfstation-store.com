$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $("#tableBulkDelete").on("click", function (e) {
        e.preventDefault();

        const checkboxes = $(".table-checkbox:checked");
        const ids = checkboxes.map(function () { return $(this).val(); }).get();

        if (ids.length === 0) return;

        const currentPage = getCurrentPage();
        const perPage = getPerPage();

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${ids.length} طلب؟`,
            function () {
                $.ajax({
                    url: "/admin/orders/delete-multiple",
                    type: "POST",
                    data: {
                        _token: csrfToken,
                        ids: ids.join(","),
                        page: currentPage,
                        per_page: perPage,
                    },
                    success: function (response) {
                        if (response.success) {
                            $("#dataTable tbody").html(response.html);
                            $("#pagination-container").html(response.pagination);
                            $("#info-container").html(response.info);

                            SweetAlertHelper.success(`تم حذف ${ids.length} طلب بنجاح`);
                            
                            if(typeof updateBulkDeleteButton === 'function') updateBulkDeleteButton();
                        }
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON ? xhr.responseJSON.message : "حدث خطأ أثناء حذف الطلبات";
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
