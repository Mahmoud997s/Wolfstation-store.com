jQuery(function ($) {
    "use strict";
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $("#tableBulkDelete").on("click", function (e) {
        e.preventDefault();

        const checkboxes = $(".table-checkbox:checked");
        const ids = checkboxes
            .map(function () {
                return $(this).val();
            })
            .get();

        if (ids.length === 0) return;

        const activePage = $(".pagination .page-item.active .page-link").text();
        const currentPage = activePage ? parseInt(activePage) : 1;

        const perPageText = $(".dropdown-toggle").text();
        const match = perPageText.match(/\d+/);
        const perPage = match ? parseInt(match[0]) : 10;

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${ids.length} قسم؟`,
            function () {
                $.ajax({
                    url: "/admin/cats/delete-multiple",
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
                            $("#pagination-container .pagination").replaceWith(
                                response.pagination
                            );
                            $("#info-container").html(response.info);

                            SweetAlertHelper.success(
                                `تم حذف ${ids.length} قسم بنجاح`
                            );

                            if (window.updateBulkDeleteButton) window.updateBulkDeleteButton();
                            if (window.attachPaginationEvents) window.attachPaginationEvents();
                            if (window.attachPerPageEvents) window.attachPerPageEvents();
                            if (window.updateURL) window.updateURL(response.current_page, perPage);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف الأقسام");
                    },
                });
            }
        );
    });
});
