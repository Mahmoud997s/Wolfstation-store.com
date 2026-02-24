$(document).ready(function () {
    let optionCounter = 0;
    let selectCounter = 0;

    $("#optionType").on("change", function () {
        const type = $(this).val();

        $("#optionsSection, #selectSection, #inputSection").addClass("d-none");
        $(
            "#optionsSection input, #selectSection input, #inputSection input"
        ).prop("required", false);

        if (type === "options") {
            $("#optionsSection").removeClass("d-none");
            $(
                "#optionsTable tbody tr:not(#optionRowTemplate) .option-name"
            ).prop("required", true);
            if (
                $("#optionsTable tbody tr:not(#optionRowTemplate)").length === 0
            ) {
                addOptionRow();
            }
        } else if (type === "select") {
            $("#selectSection").removeClass("d-none");
            $(
                "#selectTable tbody tr:not(#selectRowTemplate) .select-name"
            ).prop("required", true);
            if (
                $("#selectTable tbody tr:not(#selectRowTemplate)").length === 0
            ) {
                addSelectRow();
            }
        } else if (type === "input") {
            $("#inputSection").removeClass("d-none");
            $("#inputPlaceholder").prop("required", true);
        }
    });

    $("#addOptionRow").on("click", function () {
        addOptionRow();
    });

    $("#addSelectRow").on("click", function () {
        addSelectRow();
    });

    $(document).on("click", ".remove-option", function () {
        const visibleRows = $("#optionsTable tbody tr:not(#optionRowTemplate)");
        if (visibleRows.length > 1) {
            $(this).closest("tr").remove();
            updateOptionIndices();
        } else {
            alert("يجب أن يحتوي على خيار واحد على الأقل");
        }
    });

    $(document).on("click", ".remove-select", function () {
        const visibleRows = $("#selectTable tbody tr:not(#selectRowTemplate)");
        if (visibleRows.length > 1) {
            $(this).closest("tr").remove();
            updateSelectIndices();
        } else {
            alert("يجب أن يحتوي على عنصر واحد على الأقل");
        }
    });

    function addOptionRow() {
        const template = $("#optionRowTemplate").clone();
        template.removeClass("d-none").removeAttr("id");

        template
            .find(".option-name")
            .attr("name", `options[${optionCounter}][name]`)
            .val("") // تنظيف القيمة
            .prop("required", true);
        template
            .find(".option-price")
            .attr("name", `options[${optionCounter}][price]`)
            .val(""); // تنظيف القيمة

        $("#optionsTable tbody").append(template);
        optionCounter++;
    }

    function addSelectRow() {
        const template = $("#selectRowTemplate").clone();
        template.removeClass("d-none").removeAttr("id");

        template
            .find(".select-name")
            .attr("name", `selects[${selectCounter}][name]`)
            .val("") // تنظيف القيمة
            .prop("required", true);

        $("#selectTable tbody").append(template);
        selectCounter++;
    }

    function updateOptionIndices() {
        optionCounter = 0; // إعادة التعيين
        $("#optionsTable tbody tr:not(#optionRowTemplate)").each(function () {
            $(this)
                .find(".option-name")
                .attr("name", `options[${optionCounter}][name]`);
            $(this)
                .find(".option-price")
                .attr("name", `options[${optionCounter}][price]`);
            optionCounter++;
        });
    }

    function updateSelectIndices() {
        selectCounter = 0; // إعادة التعيين
        $("#selectTable tbody tr:not(#selectRowTemplate)").each(function () {
            $(this)
                .find(".select-name")
                .attr("name", `selects[${selectCounter}][name]`);
            selectCounter++;
        });
    }

    // منطق الربط الشرطي (Depends On)
    $("#dependsOn").on("change", function () {
        const optionId = $(this).val();
        const wrapper = $("#dependsOnValueWrapper");
        const valueSelect = $("#dependsOnValue");

        if (optionId) {
            // جلب القيم عبر AJAX
            $.ajax({
                url: `/admin/posts/options-values/${optionId}`,
                method: "GET",
                success: function (response) {
                    valueSelect.empty().append('<option value="">-- اختر القيمة --</option>');
                    if (response.success && response.values.length > 0) {
                        response.values.forEach(val => {
                            valueSelect.append(`<option value="${val}">${val}</option>`);
                        });
                        wrapper.removeClass("d-none");
                        valueSelect.prop("required", true);
                    } else {
                        wrapper.addClass("d-none");
                        valueSelect.prop("required", false);
                    }
                }
            });
        } else {
            wrapper.addClass("d-none");
            valueSelect.prop("required", false);
        }
    });
});
