(function (jQuery) {
    "use strict";
    const $ = jQuery;

    class SearchTable {
        constructor(options = {}) {
            this.tableId = options.tableId || "dataTable";
            this.searchInputId = options.searchInputId || "tableSearch";
            this.entriesSelectId = options.entriesSelectId || "tableEntries";
            this.rowSelector =
                options.rowSelector || "tbody tr:not(.no-results-row, .empty-row)";
            this.noResultsSelector = options.noResultsSelector || ".no-results-row";

            this.currentPage = 1;
            this.entriesPerPage = 10;
            this.allRows = [];
            this.filteredRows = [];

            this.init();
        }

        init() {
            this.refreshRows();
            this.bindEvents();
        }

        refreshRows() {
            this.allRows = Array.from(
                document.querySelectorAll(`#${this.tableId} ${this.rowSelector}`)
            );
            this.filteredRows = [...this.allRows];
            this.updateDisplay();
        }

        bindEvents() {
            $(`#${this.searchInputId}`).on("keyup", () => this.handleSearch());
            $(`#${this.entriesSelectId}`).on("change", () =>
                this.handleEntriesChange()
            );
            $("#tablePrevBtn").on("click", () => this.previousPage());
            $("#tableNextBtn").on("click", () => this.nextPage());
        }

        handleSearch() {
            const searchValue = $(`#${this.searchInputId}`)
                .val()
                .toLowerCase()
                .trim();
            if (searchValue === "") {
                this.filteredRows = [...this.allRows];
            } else {
                this.filteredRows = this.allRows.filter((row) =>
                    $(row).text().toLowerCase().includes(searchValue)
                );
            }
            this.currentPage = 1;
            this.updateDisplay();
        }

        handleEntriesChange() {
            this.entriesPerPage = parseInt($(`#${this.entriesSelectId}`).val());
            this.currentPage = 1;
            this.updateDisplay();
        }

        updateDisplay() {
            const startIndex = (this.currentPage - 1) * this.entriesPerPage;
            const endIndex = startIndex + this.entriesPerPage;
            const visibleRows = this.filteredRows.slice(startIndex, endIndex);

            this.allRows.forEach((row) => (row.style.display = "none"));
            visibleRows.forEach((row) => (row.style.display = ""));

            const noResultsRow = document.querySelector(
                `#${this.tableId} ${this.noResultsSelector}`
            );
            if (noResultsRow)
                noResultsRow.style.display =
                    this.filteredRows.length === 0 ? "" : "none";

            this.updatePagination();
        }

        updatePagination() {
            const totalPages = Math.ceil(
                this.filteredRows.length / this.entriesPerPage
            );
            const startIndex = (this.currentPage - 1) * this.entriesPerPage + 1;
            const endIndex = Math.min(
                this.currentPage * this.entriesPerPage,
                this.filteredRows.length
            );

            $("#tableShowingFrom").text(
                this.filteredRows.length > 0 ? startIndex : 0
            );
            $("#tableShowingTo").text(endIndex);
            $("#tableTotalEntries").text(this.filteredRows.length);

            $("#tablePrevBtn").prop("disabled", this.currentPage === 1);
            $("#tableNextBtn").prop(
                "disabled",
                this.currentPage >= totalPages || this.filteredRows.length === 0
            );
        }

        previousPage() {
            if (this.currentPage > 1) {
                this.currentPage--;
                this.updateDisplay();
            }
        }

        nextPage() {
            const totalPages = Math.ceil(
                this.filteredRows.length / this.entriesPerPage
            );
            if (this.currentPage < totalPages) {
                this.currentPage++;
                this.updateDisplay();
            }
        }

        getCurrentPageRows() {
            const startIndex = (this.currentPage - 1) * this.entriesPerPage;
            const endIndex = startIndex + this.entriesPerPage;
            return this.filteredRows.slice(startIndex, endIndex);
        }

        removeRow(row) {
            this.allRows = this.allRows.filter((r) => r !== row);
            this.filteredRows = this.filteredRows.filter((r) => r !== row);
            this.updateDisplay();
        }

        removeRowById(selector, id) {
            const row = this.allRows.find(
                (r) => $(r).find(selector).val() == id || $(r).data("id") == id
            );
            if (row) this.removeRow(row);
        }
    }

    // Export to global scope
    window.SearchTable = SearchTable;

    // ✅ Auto initialize SearchTable for every table with required elements
    $(function () {
        const table = document.getElementById("dataTable");
        const searchInput = document.getElementById("tableSearch");
        const entriesSelect = document.getElementById("tableEntries");

        if (table && searchInput && entriesSelect) {
            window.searchTable = new SearchTable({
                tableId: "dataTable",
                searchInputId: "tableSearch",
                entriesSelectId: "tableEntries",
            });
        }
    });
})(jQuery);
