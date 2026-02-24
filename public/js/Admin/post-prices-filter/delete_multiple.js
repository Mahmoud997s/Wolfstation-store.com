$(document).ready(function () {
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

        const currentPage = getCurrentPage();
        const perPage = getPerPage();

        // الحصول على post_id من الرابط
        const pathSegments = window.location.pathname.split("/");
        const postId = pathSegments[pathSegments.indexOf("posts") + 1];

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${ids.length} سعر؟`,
            function () {
                $.ajax({
                    url: `/admin/posts/${postId}/prices/delete-multiple`,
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
                                `تم حذف ${ids.length} سعر بنجاح`
                            );

                            updateBulkDeleteButton();
                            attachPaginationEvents();
                            attachPerPageEvents();
                            updateURL(response.current_page, perPage);
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف الأسعار");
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
