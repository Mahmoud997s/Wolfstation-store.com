jQuery(function ($) {
    "use strict";
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("name");

        const activePage = $(".pagination .page-item.active .page-link").text();
        const currentPage = activePage ? parseInt(activePage) : 1;

        const perPageText = $(".dropdown-toggle").text();
        const match = perPageText.match(/\d+/);
        const perPage = match ? parseInt(match[0]) : 10;

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف القسم "${name}"؟`,
            function () {
                $.ajax({
                    url: `/admin/cats/${id}`,
                    type: "DELETE",
                    data: {
                        _token: csrfToken,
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

                            SweetAlertHelper.success("تم حذف القسم بنجاح");

                            if (window.updateBulkDeleteButton) window.updateBulkDeleteButton();
                            if (window.attachPaginationEvents) window.attachPaginationEvents();
                            if (window.attachPerPageEvents) window.attachPerPageEvents();
                            if (window.updateURL) window.updateURL(response.current_page, perPage);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف القسم");
                    },
                });
            }
        );
    });
});
