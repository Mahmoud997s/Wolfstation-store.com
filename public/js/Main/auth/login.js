$(document).ready(function () {
    // إرسال النموذج
    $("#loginForm").submit(function (e) {
        e.preventDefault();

        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("");
        $("#alertMessage").addClass("d-none");
        $("#successMessage").addClass("d-none");

        const btn = $("#loginBtn");
        const text = $("#loginText");
        const spinner = $("#loginSpinner");

        btn.prop("disabled", true);
        text.addClass("d-none");
        spinner.removeClass("d-none");

        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                if (response.success) {
                    $("#successMessage")
                        .text(response.message)
                        .removeClass("d-none");
                    setTimeout(() => {
                        window.location.href = response.redirect || "/";
                    }, 1500);
                } else {
                    if (response.message) {
                        $("#alertMessage")
                            .text(response.message)
                            .removeClass("d-none");
                    }
                    if (response.errors) {
                        $.each(response.errors, function (field, messages) {
                            const input = $("#" + field);
                            const error = $("#" + field + "_error");
                            input.addClass("is-invalid");
                            error.text(messages[0]);
                        });
                    }
                }
            },
            error: function (xhr) {
                $("#alertMessage")
                    .text("حدث خطأ في الخادم")
                    .removeClass("d-none");
            },
            complete: function () {
                btn.prop("disabled", false);
                text.removeClass("d-none");
                spinner.addClass("d-none");
            },
        });
    });
});
