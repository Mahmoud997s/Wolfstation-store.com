document.addEventListener("DOMContentLoaded", function () {
    let optionCounter = 0;
    let selectCounter = 0;

    const optionType = document.getElementById("optionType");
    const optionsSection = document.getElementById("optionsSection");
    const selectSection = document.getElementById("selectSection");
    const inputSection = document.getElementById("inputSection");
    const addOptionRowBtn = document.getElementById("addOptionRow");
    const addSelectRowBtn = document.getElementById("addSelectRow");
    const optionsTable = document.getElementById("optionsTable");
    const selectTable = document.getElementById("selectTable");
    const optionRowTemplate = document.getElementById("optionRowTemplate");
    const selectRowTemplate = document.getElementById("selectRowTemplate");
    const optionForm = document.getElementById("optionForm");

    initializeCounters();
    initializeSection();

    if (optionType) {
        optionType.addEventListener("change", function () {
            const type = this.value;
            showSection(type);
        });
    }

    if (addOptionRowBtn) {
        addOptionRowBtn.addEventListener("click", addOptionRow);
    }

    if (addSelectRowBtn) {
        addSelectRowBtn.addEventListener("click", addSelectRow);
    }

    if (optionsTable) {
        optionsTable.addEventListener("click", function (e) {
            if (e.target.closest(".remove-option")) {
                const row = e.target.closest("tr");
                removeOptionRow(row);
            }
        });
    }

    if (selectTable) {
        selectTable.addEventListener("click", function (e) {
            if (e.target.closest(".remove-select")) {
                const row = e.target.closest("tr");
                removeSelectRow(row);
            }
        });
    }

    if (optionForm) {
        optionForm.addEventListener("submit", function (e) {
            removeRequiredFromHiddenInputs();

            if (!validateVisibleInputs()) {
                e.preventDefault();
                return false;
            }
        });
    }

    function initializeCounters() {
        const visibleOptionRows = document.querySelectorAll(
            "#optionsTable tbody tr:not(#optionRowTemplate)"
        );
        const visibleSelectRows = document.querySelectorAll(
            "#selectTable tbody tr:not(#selectRowTemplate)"
        );
        optionCounter = visibleOptionRows.length;
        selectCounter = visibleSelectRows.length;
    }

    function initializeSection() {
        if (optionType && optionType.value) {
            showSection(optionType.value);
        }
    }

    function showSection(type) {
        hideAllSections();
        removeRequiredFromAllInputs();

        if (type === "options") {
            showOptionsSection();
            if (getVisibleOptionRows().length === 0) {
                addOptionRow();
            }
        } else if (type === "select") {
            showSelectSection();
            if (getVisibleSelectRows().length === 0) {
                addSelectRow();
            }
        } else if (type === "input") {
            showInputSection();
        }
    }

    function hideAllSections() {
        if (optionsSection) optionsSection.classList.add("d-none");
        if (selectSection) selectSection.classList.add("d-none");
        if (inputSection) inputSection.classList.add("d-none");
    }

    function removeRequiredFromAllInputs() {
        const allInputs = document.querySelectorAll(
            "#optionsSection input, #selectSection input, #inputSection input"
        );
        allInputs.forEach((input) => {
            input.removeAttribute("required");
            input.required = false;
        });
    }

    function removeRequiredFromHiddenInputs() {
        const hiddenSections = document.querySelectorAll(
            "#optionsSection.d-none, #selectSection.d-none, #inputSection.d-none"
        );
        hiddenSections.forEach((section) => {
            const inputs = section.querySelectorAll("input, select, textarea");
            inputs.forEach((input) => {
                input.removeAttribute("required");
                input.required = false;
            });
        });
    }

    function validateVisibleInputs() {
        const currentType = optionType ? optionType.value : "";

        if (currentType === "options") {
            const optionNames = document.querySelectorAll(
                "#optionsTable tbody tr:not(#optionRowTemplate) .option-name"
            );
            for (let i = 0; i < optionNames.length; i++) {
                if (optionNames[i].value.trim() === "") {
                    alert("يرجى ملء جميع أسماء الخيارات المطلوبة");
                    optionNames[i].focus();
                    return false;
                }
            }
        } else if (currentType === "select") {
            const selectNames = document.querySelectorAll(
                "#selectTable tbody tr:not(#selectRowTemplate) .select-name"
            );
            for (let i = 0; i < selectNames.length; i++) {
                if (selectNames[i].value.trim() === "") {
                    alert("يرجى ملء جميع عناصر القائمة المنسدلة المطلوبة");
                    selectNames[i].focus();
                    return false;
                }
            }
        } else if (currentType === "input") {
            const inputPlaceholder =
                document.getElementById("inputPlaceholder");
            if (inputPlaceholder && inputPlaceholder.value.trim() === "") {
                alert("يرجى ملء تلميح الحقل النصي");
                inputPlaceholder.focus();
                return false;
            }
        }

        return true;
    }

    function showOptionsSection() {
        if (optionsSection) {
            optionsSection.classList.remove("d-none");
            const optionNames = document.querySelectorAll(
                "#optionsTable tbody tr:not(#optionRowTemplate) .option-name"
            );
            optionNames.forEach((input) => (input.required = true));
        }
    }

    function showSelectSection() {
        if (selectSection) {
            selectSection.classList.remove("d-none");
            const selectNames = document.querySelectorAll(
                "#selectTable tbody tr:not(#selectRowTemplate) .select-name"
            );
            selectNames.forEach((input) => (input.required = true));
        }
    }

    function showInputSection() {
        if (inputSection) {
            inputSection.classList.remove("d-none");
            const inputPlaceholder =
                document.getElementById("inputPlaceholder");
            if (inputPlaceholder) inputPlaceholder.required = true;
        }
    }

    function getVisibleOptionRows() {
        return document.querySelectorAll(
            "#optionsTable tbody tr:not(#optionRowTemplate)"
        );
    }

    function getVisibleSelectRows() {
        return document.querySelectorAll(
            "#selectTable tbody tr:not(#selectRowTemplate)"
        );
    }

    function addOptionRow() {
        if (!optionRowTemplate) return;

        const template = optionRowTemplate.cloneNode(true);
        template.classList.remove("d-none");
        template.removeAttribute("id");

        const optionNameInput = template.querySelector(".option-name");
        const optionPriceInput = template.querySelector(".option-price");

        if (optionNameInput) {
            optionNameInput.name = `options[${optionCounter}][name]`;
            optionNameInput.value = "";
        }

        if (optionPriceInput) {
            optionPriceInput.name = `options[${optionCounter}][price]`;
            optionPriceInput.value = "";
        }

        if (optionsTable && optionsTable.querySelector("tbody")) {
            optionsTable.querySelector("tbody").appendChild(template);

            if (
                optionsSection &&
                !optionsSection.classList.contains("d-none")
            ) {
                if (optionNameInput) optionNameInput.required = true;
            }
        }

        optionCounter++;
    }

    function addSelectRow() {
        if (!selectRowTemplate) return;

        const template = selectRowTemplate.cloneNode(true);
        template.classList.remove("d-none");
        template.removeAttribute("id");

        const selectNameInput = template.querySelector(".select-name");

        if (selectNameInput) {
            selectNameInput.name = `selects[${selectCounter}][name]`;
            selectNameInput.value = "";
        }

        if (selectTable && selectTable.querySelector("tbody")) {
            selectTable.querySelector("tbody").appendChild(template);

            if (selectSection && !selectSection.classList.contains("d-none")) {
                if (selectNameInput) selectNameInput.required = true;
            }
        }

        selectCounter++;
    }

    function removeOptionRow(row) {
        const visibleRows = getVisibleOptionRows();
        if (visibleRows.length > 1) {
            row.remove();
            updateOptionIndices();
        } else {
            alert("يجب أن يحتوي على خيار واحد على الأقل");
        }
    }

    function removeSelectRow(row) {
        const visibleRows = getVisibleSelectRows();
        if (visibleRows.length > 1) {
            row.remove();
            updateSelectIndices();
        } else {
            alert("يجب أن يحتوي على عنصر واحد على الأقل");
        }
    }

    function updateOptionIndices() {
        optionCounter = 0;
        const rows = getVisibleOptionRows();
        rows.forEach((row) => {
            const nameInput = row.querySelector(".option-name");
            const priceInput = row.querySelector(".option-price");

            if (nameInput) nameInput.name = `options[${optionCounter}][name]`;
            if (priceInput)
                priceInput.name = `options[${optionCounter}][price]`;

            optionCounter++;
        });
    }

    function updateSelectIndices() {
        selectCounter = 0;
        const rows = getVisibleSelectRows();
        rows.forEach((row) => {
            const nameInput = row.querySelector(".select-name");
            if (nameInput) nameInput.name = `selects[${selectCounter}][name]`;
            selectCounter++;
        });
    }

    // منطق الربط الشرطي (Depends On)
    const dependsOnSelect = document.getElementById("dependsOn");
    const dependsOnValueWrapper = document.getElementById("dependsOnValueWrapper");
    const dependsOnValueSelect = document.getElementById("dependsOnValue");

    if (dependsOnSelect) {
        dependsOnSelect.addEventListener("change", function () {
            const optionId = this.value;

            if (optionId) {
                // جلب القيم عبر AJAX
                fetch(`/admin/posts/options-values/${optionId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (dependsOnValueSelect) {
                            dependsOnValueSelect.innerHTML = '<option value="">-- اختر القيمة --</option>';
                            if (data.success && data.values.length > 0) {
                                data.values.forEach(val => {
                                    const option = document.createElement("option");
                                    option.value = val;
                                    option.textContent = val;
                                    dependsOnValueSelect.appendChild(option);
                                });
                                if (dependsOnValueWrapper) dependsOnValueWrapper.classList.remove("d-none");
                                dependsOnValueSelect.required = true;
                            } else {
                                if (dependsOnValueWrapper) dependsOnValueWrapper.classList.add("d-none");
                                dependsOnValueSelect.required = false;
                            }
                        }
                    });
            } else {
                if (dependsOnValueWrapper) dependsOnValueWrapper.classList.add("d-none");
                if (dependsOnValueSelect) {
                    dependsOnValueSelect.required = false;
                    dependsOnValueSelect.value = "";
                }
            }
        });
    }
});
