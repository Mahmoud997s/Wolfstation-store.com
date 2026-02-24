$(document).ready(function () {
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
                const postId = $('meta[name="post-id"]').attr("content");

                loadPage(page, perPage, postId);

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
                const postId = $('meta[name="post-id"]').attr("content");

                loadPage(currentPage, perPage, postId);

                updateURL(currentPage, perPage);
            });
    }

    function loadPage(page, perPage, postId) {
        const csrfToken = $('meta[name="csrf-token"]').attr("content");

        $.ajax({
            url: `/admin/posts/${postId}/options`,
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

                    updateBulkDeleteButton();
                    attachPaginationEvents();
                    attachPerPageEvents();
                }
            },
            error: function () {
                SweetAlertHelper.error("حدث خطأ أثناء تحميل الصفحة");
            },
        });
    }

    function getCurrentPage() {
        const activePage = $(".pagination .page-item.active .page-link").text();
        return activePage ? parseInt(activePage) : 1;
    }

    function getPerPage() {
        const perPageText = $(".dropdown-toggle").text();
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
        const postId = $('meta[name="post-id"]').attr("content");

        loadPage(parseInt(page), parseInt(perPage), postId);

        $("#perPageToggle").text(perPage + " لكل صفحة");
    });
});
