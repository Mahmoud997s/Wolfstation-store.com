jQuery(function ($) {
    "use strict";

    attachPaginationEvents();
    attachPerPageEvents();
    updateURL();

    function attachPaginationEvents() {
        $(document)
            .off("click", ".pagination-link")
            .on("click", ".pagination-link", function (e) {
                e.preventDefault();
                const page = $(this).data("page");
                const perPage = getPerPage();

                loadPage(page, perPage);
                updateURL(page, perPage);
            });
    }

    function attachPerPageEvents() {
        $(document)
            .off("click", ".per-page-item")
            .on("click", ".per-page-item", function (e) {
                e.preventDefault();
                const perPage = $(this).data("per-page");
                const currentPage = 1;

                loadPage(currentPage, perPage);
                updateURL(currentPage, perPage);
            });
    }

    function loadPage(page, perPage) {
        const csrfToken = $('meta[name="csrf-token"]').attr("content");

        $.ajax({
            url: "/admin/cats",
            type: "GET",
            data: {
                _token: csrfToken,
                page: page,
                per_page: perPage,
            },
            success: function (response) {
                if (response.success) {
                    $("#dataTable tbody").html(response.html);
                    $("#pagination-container .pagination").replaceWith(
                        response.pagination
                    );
                    $("#info-container").html(response.info);

                    $("#perPageToggle").text(perPage + " لكل صفحة");

                    if (window.updateBulkDeleteButton) window.updateBulkDeleteButton();
                    attachPaginationEvents();
                    attachPerPageEvents();
                }
            },
            error: function () {
                SweetAlertHelper.error("حدث خطأ أثناء تحميل الصفحة");
            },
        });
    }

    function getPerPage() {
        const perPageText = $(".dropdown-toggle").text();
        const match = perPageText.match(/\d+/);
        return match ? parseInt(match[0]) : 10;
    }

    function updateURL(page = null, perPage = null) {
        const activePage = $(".pagination .page-item.active .page-link").text();
        const currentPage = page || (activePage ? parseInt(activePage) : 1);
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

    window.attachPaginationEvents = attachPaginationEvents;
    window.attachPerPageEvents = attachPerPageEvents;
    window.updateURL = updateURL;

    $(window).on("popstate", function (e) {
        const urlParams = new URLSearchParams(window.location.search);
        const page = urlParams.get("page") || 1;
        const perPage = urlParams.get("per_page") || 10;

        loadPage(parseInt(page), parseInt(perPage));
        $("#perPageToggle").text(perPage + " لكل صفحة");
    });
});
