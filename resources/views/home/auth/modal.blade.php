<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-light">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="loginModalLabel">{{ __('main.auth') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <img src="{{ url('homecss/img/wolf.gif') }}" alt="Wolf Logo" class="img-fluid"
                        style="max-height: 100px;">
                </div>

                <ul class="nav nav-pills nav-justified mb-4" id="authTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab-modal" data-bs-toggle="pill"
                            data-bs-target="#login-modal" type="button" role="tab">
                            {{ __('main.login') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="register-tab-modal" data-bs-toggle="pill"
                            data-bs-target="#register-modal" type="button" role="tab">
                            {{ __('main.register') }}
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="authTabsContent">
                    <!-- Login Form in Modal -->
                    <div class="tab-pane fade show active" id="login-modal" role="tabpanel"
                        aria-labelledby="login-tab-modal">
                        <form action="{{ route('logingo_user') }}" method="post" id="loginFormModal">
                            @csrf
                            <div class="mb-3">
                                <label for="email_modal" class="form-label">{{ __('auth.email') }}</label>
                                <input type="email" name="email"
                                    class="form-control bg-dark text-light border-secondary" id="email_modal"
                                    placeholder="{{ __('auth.email_placeholder') }}" required autocomplete="email">
                                <div id="email_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="mb-4">
                                <label for="pass_modal" class="form-label">{{ __('auth.password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="pass"
                                        class="form-control bg-dark text-light border-secondary" id="pass_modal"
                                        placeholder="{{ __('auth.password_placeholder') }}" required
                                        autocomplete="current-password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button"
                                        data-target="#pass_modal">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                                <div id="pass_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('main.login') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Register Form in Modal -->
                    <div class="tab-pane fade" id="register-modal" role="tabpanel" aria-labelledby="register-tab-modal">
                        <form action="{{ route('users.store') }}" method="post" id="registerFormModal">
                            @csrf
                            <div class="mb-3">
                                <label for="name_modal" class="form-label">{{ __('auth.name') }}</label>
                                <input type="text" name="name"
                                    class="form-control bg-dark text-light border-secondary" id="name_modal"
                                    placeholder="{{ __('auth.name_placeholder') }}" required autocomplete="name">
                                <div id="name_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="mb-3">
                                <label for="reg_email_modal" class="form-label">{{ __('auth.email') }}</label>
                                <input type="email" name="email"
                                    class="form-control bg-dark text-light border-secondary" id="reg_email_modal"
                                    placeholder="{{ __('auth.email_placeholder') }}" required autocomplete="email">
                                <div id="reg_email_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="mb-3">
                                <label for="phone_modal" class="form-label">{{ __('auth.phone') }}</label>
                                <input type="tel" name="phone"
                                    class="form-control bg-dark text-light border-secondary" id="phone_modal"
                                    placeholder="{{ __('auth.phone_placeholder') }}" required autocomplete="tel">
                                <div id="phone_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="mb-4">
                                <label for="reg_pass_modal" class="form-label">{{ __('auth.password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="pass"
                                        class="form-control bg-dark text-light border-secondary" id="reg_pass_modal"
                                        placeholder="{{ __('auth.password_placeholder') }}" required
                                        autocomplete="new-password">
                                    <button class="btn btn-outline-secondary toggle-password" type="button"
                                        data-target="#reg_pass_modal">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                </div>
                                <div id="reg_pass_modal_error" class="text-danger small mt-1"></div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('main.register') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <p class="text-center w-100 small mb-0">
                    <span id="switch-text">
                        {{ __('auth.dont_have_account') }}
                        <a href="#" class="text-primary switch-tab" data-target="#register-tab-modal">
                            {{ __('main.register') }}
                        </a>
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    // انتظار تحميل الصفحة
    document.addEventListener('DOMContentLoaded', function() {
        // تبديل التبويبات في المودال
        var switchTabs = document.querySelectorAll('.switch-tab');
        switchTabs.forEach(function(tab) {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                var target = this.getAttribute('data-target');
                var tabElement = document.querySelector(target);
                if (tabElement) {
                    // استخدام Bootstrap لتغيير التبويب
                    var tabInstance = new bootstrap.Tab(tabElement);
                    tabInstance.show();

                    // تغيير نص التبديل
                    var switchText = document.getElementById('switch-text');
                    if (target === '#register-tab-modal') {
                        switchText.innerHTML =
                            '{{ __('auth.already_have_account') }} <a href="#" class="text-primary switch-tab" data-target="#login-tab-modal">{{ __('main.login') }}</a>';
                    } else {
                        switchText.innerHTML =
                            '{{ __('auth.dont_have_account') }} <a href="#" class="text-primary switch-tab" data-target="#register-tab-modal">{{ __('main.register') }}</a>';
                    }
                }
            });
        });

        // عرض/إخفاء كلمة المرور
        var toggleButtons = document.querySelectorAll('.toggle-password');
        toggleButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                var target = this.getAttribute('data-target');
                var input = document.querySelector(target);
                var icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // إرسال نموذج تسجيل الدخول في المودال
        var loginForm = document.getElementById('loginFormModal');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                clearModalErrors();

                var formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            displayModalErrors(data.errors, 'login');
                        }
                    })
                    .catch(error => {
                        console.error('Login error:', error);
                    });
            });
        }

        // إرسال نموذج التسجيل في المودال
        var registerForm = document.getElementById('registerFormModal');
        if (registerForm) {
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                clearModalErrors();

                var formData = new FormData(this);

                fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            window.location.reload();
                        } else {
                            displayModalErrors(data.errors, 'register');
                        }
                    })
                    .catch(error => {
                        console.error('Register error:', error);
                    });
            });
        }

        function clearModalErrors() {
            var errorElements = document.querySelectorAll('.text-danger');
            errorElements.forEach(function(el) {
                el.textContent = '';
            });

            var invalidInputs = document.querySelectorAll('.is-invalid');
            invalidInputs.forEach(function(el) {
                el.classList.remove('is-invalid');
            });
        }

        function displayModalErrors(errors, formType) {
            if (errors) {
                Object.keys(errors).forEach(function(field) {
                    var fieldId = field + '_modal';
                    if (formType === 'register' && field === 'pass') {
                        fieldId = 'reg_pass_modal';
                    }
                    if (formType === 'register' && field === 'email') {
                        fieldId = 'reg_email_modal';
                    }

                    var errorElement = document.getElementById(fieldId + '_error');
                    var inputElement = document.getElementById(fieldId);

                    if (errorElement && inputElement) {
                        errorElement.textContent = errors[field][0];
                        errorElement.style.display = 'block';
                        inputElement.classList.add('is-invalid');
                    }
                });
            }
        }
    });
</script>
