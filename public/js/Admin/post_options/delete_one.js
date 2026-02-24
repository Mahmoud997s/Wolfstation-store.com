$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    $(document).on("click", ".table-delete-btn", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("name");
        const currentPage = getCurrentPage();
        const perPage = getPerPage();
        const postId =
            $(this).data("post-id") ||
            $('meta[name="post-id"]').attr("content");

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف الخيار "${name}"؟`,
            function () {
                $.ajax({
                    url: `/admin/posts/${postId}/options/${id}`,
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

                            SweetAlertHelper.success("تم حذف الخيار بنجاح");

                            updateBulkDeleteButton();
                            attachPaginationEvents();
                            attachPerPageEvents();
                            updateURL(response.current_page, perPage);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف الخيار");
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
