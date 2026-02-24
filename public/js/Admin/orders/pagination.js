$(document).ready(function () {
    const csrfToken = $('meta[name="csrf-token"]').attr("content");

    // Pagination events
    $(document).on("click", ".pagination-link", function (e) {
        e.preventDefault();
        const page = $(this).data("page");
        const perPage = getPerPage();
        const search = $("#tableSearch").val();
        fetchOrders(page, perPage, search);
    });

    // Per page events
    $(document).on("click", ".per-page-item", function (e) {
        e.preventDefault();
        const perPage = $(this).data("per-page");
        $("#perPageToggle").text(`${perPage} لكل صفحة`);
        const search = $("#tableSearch").val();
        fetchOrders(1, perPage, search);
    });

    function fetchOrders(page, perPage, search) {
        $.ajax({
            url: "/admin/orders",
            type: "GET",
            data: {
                page: page,
                per_page: perPage,
                search: search
            },
            success: function (response) {
                if (response.success) {
                    $("#dataTable tbody").html(response.html);
                    $("#pagination-container").html(response.pagination);
                    $("#info-container").html(response.info);
                    
                    window.history.pushState(null, "", `?page=${page}&per_page=${perPage}${search ? '&search='+search : ''}`);
                }
            }
        });
    }

    function getPerPage() {
        const perPageText = $("#perPageToggle").text();
        const match = perPageText.match(/\d+/);
        return match ? parseInt(match[0]) : 10;
    }
});
