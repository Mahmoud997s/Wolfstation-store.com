(function (jQuery) {
    "use strict";
    const $ = jQuery;

    class TableSelectAll {
        constructor(options) {
            this.tableId = options.tableId;
            this.bulkDeleteBtnId = options.bulkDeleteBtnId;
            this.selectedCountId = options.selectedCountId;
            this.selectAllId = options.selectAllId;
            this.init();
        }

        init() {
            this.table = document.getElementById(this.tableId);
            this.selectAll = document.getElementById(this.selectAllId);
            this.bulkDeleteBtn = document.getElementById(this.bulkDeleteBtnId);
            this.selectedCount = document.getElementById(this.selectedCountId);

            if (!this.table || !this.selectAll) return;
            this.bindEvents();
        }

        bindEvents() {
            const self = this;

            $(this.selectAll).on("change", function () {
                const isChecked = $(this).prop("checked");
                $(self.table)
                    .find(".table-checkbox:visible")
                    .prop("checked", isChecked);
                self.updateBulkDelete();
            });

            $(document).on("change", ".table-checkbox", function () {
                const total = $(self.table).find(".table-checkbox:visible").length;
                const checked = $(self.table).find(
                    ".table-checkbox:visible:checked"
                ).length;
                $(self.selectAll).prop("checked", total === checked && total > 0);
                self.updateBulkDelete();
            });
        }

        updateBulkDelete() {
            const count = $(".table-checkbox:checked").length;
            $(this.selectedCount).text(count);
            $(this.bulkDeleteBtn).prop("disabled", count === 0);
        }

        getSelectedIds() {
            return $(".table-checkbox:checked")
                .map(function () {
                    return $(this).val();
                })
                .get();
        }

        clearSelection() {
            $(".table-checkbox").prop("checked", false);
            $(this.selectAll).prop("checked", false);
            this.updateBulkDelete();
        }

        static autoInit() {
            const tables = document.querySelectorAll("[data-select-all]");
            tables.forEach((table) => {
                const tableId = table.id;
                const selectAllId = table.dataset.selectAll;
                const bulkDeleteBtnId = table.dataset.bulkDeleteBtn;
                const selectedCountId = table.dataset.selectedCount;

                if (tableId && selectAllId && bulkDeleteBtnId && selectedCountId) {
                    window.tableSelectAll = new TableSelectAll({
                        tableId,
                        selectAllId,
                        bulkDeleteBtnId,
                        selectedCountId,
                    });
                }
            });
        }
    }

    // Export to global scope
    window.TableSelectAll = TableSelectAll;
    window.updateBulkDeleteButton = function() {
        if (window.tableSelectAll) window.tableSelectAll.updateBulkDelete();
    };

    $(function () {
        TableSelectAll.autoInit();
    });
})(jQuery);
