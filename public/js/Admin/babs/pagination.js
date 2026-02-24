$(document).ready(function () {
    window.attachPaginationEvents = function () {
        $(document)
            .off("click", ".pagination-link")
            .on("click", ".pagination-link", function (e) {
                e.preventDefault();
                const page = $(this).data("page");
                const perPage = getPerPage();
                loadPage(page, perPage);
                updateURL(page, perPage);
            });
    };

    window.attachPerPageEvents = function () {
        $(document)
            .off("click", ".per-page-item")
            .on("click", ".per-page-item", function (e) {
                e.preventDefault();
                const perPage = $(this).data("per-page");
                const currentPage = 1;
                loadPage(currentPage, perPage);
                updateURL(currentPage, perPage);
            });
    };

    attachPaginationEvents();
    attachPerPageEvents();
    updateURL();

    function loadPage(page, perPage) {
        const csrfToken = $('meta[name="csrf-token"]').attr("content");
        const loadingHTML = `
            <tr>
                <td colspan="8" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">جار التحميل...</span>
                    </div>
                    <p class="mt-2 text-muted">جار تحميل البيانات...</p>
                </td>
            </tr>
        `;
        $("#dataTable tbody").html(loadingHTML);

        $.ajax({
            url: "/admin/babs",
            type: "GET",
            data: {
                _token: csrfToken,
                page: page,
                per_page: perPage,
            },
            success: function (response) {
                if (response.success) {
                    $("#dataTable tbody").html(response.html);
                    $("#pagination-container").html(response.pagination);
                    $("#info-container").html(response.info);
                    $("#perPageToggle").text(perPage + " لكل صفحة");

                    if (typeof updateBulkDeleteButton === "function") {
                        updateBulkDeleteButton();
                    }
                    attachPaginationEvents();
                    attachPerPageEvents();
                }
            },
            error: function () {
                SweetAlertHelper.error("حدث خطأ أثناء تحميل الصفحة");
                loadPage(getCurrentPage(), getPerPage());
            },
        });
    }

    function getCurrentPage() {
        const activePage = $(".pagination .page-item.active .page-link").text();
        return activePage ? parseInt(activePage) : 1;
    }

    function getPerPage() {
        const perPageText = $("#perPageToggle").text();
        const match = perPageText.match(/\d+/);
        return match ? parseInt(match[0]) : 10;
    }

    function updateURL(page = null, perPage = null) {
        const currentPage = page || getCurrentPage();
        const currentPerPage = perPage || getPerPage();
        const url = new URL(window.location);

        if (currentPage > 1) {
            url.searchParams.set("page", currentPage);
        } else {
            url.searchParams.delete("page");
        }

        if (currentPerPage !== 10) {
            url.searchParams.set("per_page", currentPerPage);
        } else {
            url.searchParams.delete("per_page");
        }

        window.history.pushState({}, "", url.toString());
    }

    $(window).on("popstate", function (e) {
        const urlParams = new URLSearchParams(window.location.search);
        const page = urlParams.get("page") || 1;
        const perPage = urlParams.get("per_page") || 10;
        loadPage(parseInt(page), parseInt(perPage));
        $("#perPageToggle").text(perPage + " لكل صفحة");
    });
});
