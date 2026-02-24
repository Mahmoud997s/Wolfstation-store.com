$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("name");
        const currentPage = getCurrentPage();
        const perPage = getPerPage();
        const pathSegments = window.location.pathname.split("/");
        const postId = pathSegments[pathSegments.indexOf("posts") + 1];

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف السعر "${name}"؟`,
            function () {
                $.ajax({
                    url: `/admin/posts/${postId}/prices/${id}`,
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

                            SweetAlertHelper.success("تم حذف السعر بنجاح");

                            updateBulkDeleteButton();
                            attachPaginationEvents();
                            attachPerPageEvents();
                            updateURL(response.current_page, perPage);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف السعر");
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
        const perPageText = $(".dropdown-toggle").text();
        const match = perPageText.match(/\d+/);
        return match ? parseInt(match[0]) : 10;
    }
});
