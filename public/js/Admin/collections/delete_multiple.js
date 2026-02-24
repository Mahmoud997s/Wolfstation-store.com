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

        SweetAlertHelper.confirm(
            `هل أنت متأكد من حذف ${ids.length} مجموعة؟`,
            function () {
                $.ajax({
                    url: "/admin/collections/delete-multiple",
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
                                `تم حذف ${ids.length} مجموعة بنجاح`
                            );
                            updateBulkDeleteButton();
                        }
                    },
                    error: function () {
                        SweetAlertHelper.error("حدث خطأ أثناء حذف المجموعات");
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
