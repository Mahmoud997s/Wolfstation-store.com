$(document).ready(function () {
    // التحقق من تطابق كلمة المرور أثناء الكتابة
    const password = $("#password");
    const confirmPassword = $("#password_confirmation");

    if (password.length && confirmPassword.length) {
        confirmPassword.on("input", function () {
            if (password.val() !== $(this).val()) {
                $(this).addClass("is-invalid");
                const errorElement = $("#password_confirmation_error");
                if (errorElement.length) {
                    errorElement.text("كلمات المرور غير متطابقة").show();
                }
            } else {
                $(this).removeClass("is-invalid");
                const errorElement = $("#password_confirmation_error");
                if (errorElement.length) {
                    errorElement.hide();
                }
            }
        });

        password.on("input", function () {
            // التحقق من قوة كلمة المرور (اختياري)
            checkPasswordStrength($(this).val());

            // إعادة التحقق من التطابق إذا تم تغيير كلمة المرور
            if (confirmPassword.val()) {
                if (password.val() !== confirmPassword.val()) {
                    confirmPassword.addClass("is-invalid");
                    const errorElement = $("#password_confirmation_error");
                    if (errorElement.length) {
                        errorElement.text("كلمات المرور غير متطابقة").show();
                    }
                } else {
                    confirmPassword.removeClass("is-invalid");
                    const errorElement = $("#password_confirmation_error");
                    if (errorElement.length) {
                        errorElement.hide();
                    }
                }
            }
        });
    }

    // إرسال النموذج
    $("#registerForm").submit(function (e) {
        e.preventDefault();

        // إعادة تعيين الأخطاء
        $(".is-invalid").removeClass("is-invalid");
        $(".invalid-feedback").text("").hide();

        $("#alertMessage").addClass("d-none");
        $("#successMessage").addClass("d-none");

        // حالة التحميل
        const btn = $("#registerBtn");
        const text = $("#registerText");
        const spinner = $("#registerSpinner");

        btn.prop("disabled", true);
        text.addClass("d-none");
        spinner.removeClass("d-none");

        // إرسال البيانات
        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                if (response.success) {
                    $("#successMessage")
                        .text(response.message)
                        .removeClass("d-none");
                    // إعادة تعيين النموذج
                    $("#registerForm")[0].reset();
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

                            if (input.length) {
                                input.addClass("is-invalid");
                            }
                            if (error.length) {
                                error.text(messages[0]).show();
                            }
                        });
                    }
                }
            },
            error: function (xhr) {
                console.error("Error:", xhr);
                let errorMessage = "حدث خطأ في الخادم";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const firstError = Object.values(
                        xhr.responseJSON.errors
                    )[0];
                    if (firstError && firstError[0]) {
                        errorMessage = firstError[0];
                    }
                }

                $("#alertMessage").text(errorMessage).removeClass("d-none");
            },
            complete: function () {
                btn.prop("disabled", false);
                text.removeClass("d-none");
                spinner.addClass("d-none");
            },
        });
    });

    // دالة التحقق من قوة كلمة المرور (اختياري)
    function checkPasswordStrength(password) {
        let strength = 0;

        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[$@#&!]/.test(password)) strength++;

        return strength;
    }
});
