$(document).ready(function () {
    $(document).on("click", ".toggle-password", function (e) {
        e.preventDefault();
        e.stopPropagation();

        const button = $(this);
        const passwordInput = button.siblings("input");
        const icon = button.find("i");
        const currentType = passwordInput.attr("type");
        if (currentType === "password") {
            passwordInput.attr("type", "text");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
        } else {
            passwordInput.attr("type", "password");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
        }
    });
});
$(document).ready(function () {
    $(document).on("click", ".toggle-password", function (e) {
        e.preventDefault();
        e.stopPropagation();

        const button = $(this);
        const inputGroup = button.closest(".input-group");
        const passwordInput = inputGroup.find(
            "input[type='password'], input[type='text']"
        );
        const icon = button.find("i");

        if (passwordInput.length > 0) {
            if (passwordInput.attr("type") === "password") {
                passwordInput.attr("type", "text");
                icon.removeClass("fa-eye").addClass("fa-eye-slash");
            } else {
                passwordInput.attr("type", "password");
                icon.removeClass("fa-eye-slash").addClass("fa-eye");
            }
        }
    });
});
