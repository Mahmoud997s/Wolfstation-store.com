<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('main.login') }}</title>
    <link rel="icon" href="{{ url('homecss/img/logo.png') }}" sizes="32x32">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/main/shared/toast.css') }}">

    <style>
        :root {
            --primary-color: #d4af37;
            --primary-hover: #b4932a;
            --bg-color: #121212;
            --card-bg: #1e1e1e;
            --text-color: #e0e0e0;
            --text-muted: #aaaaaa;
            --border-color: #333333;
            --input-bg: #2d2d2d;
            --input-border: #444444;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* Light Mode (Optional) - can be toggled by adding class 'light-mode' to body */
        body.light-mode {
            --primary-color: #d4af37;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-color: #333333;
            --text-muted: #666666;
            --border-color: #e1e1e1;
            --input-bg: #f9f9f9;
            --input-border: #e1e1e1;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            direction: rtl;
        }

        html[dir="ltr"] body {
            direction: ltr;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 40px;
            width: 100%;
            max-width: 550px;
            text-align: center;
            transition: background 0.3s, color 0.3s;
            position: relative;
            margin: 20px;
        }

        .logo-container {
            width: 140px;
            height: 140px;
            margin: -60px auto 10px;
            /* Pull it up slightly */
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            z-index: 10;
            position: relative;
        }

        .login-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        h1 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
            color: var(--text-color);
        }

        .subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: right;
        }

        html[dir="ltr"] .form-group {
            text-align: left;
        }

        .label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            height: 50px;
            padding: 10px 45px 10px 15px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background-color: var(--input-bg);
            color: var(--text-color);
            font-size: 15px;
            font-family: 'Cairo', sans-serif;
            transition: all 0.3s;
            outline: none;
        }

        html[dir="ltr"] .form-control {
            padding: 10px 15px 10px 45px;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 136, 204, 0.1);
            background-color: var(--card-bg);
        }

        .input-icon {
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #ccc;
            font-size: 18px;
        }

        html[dir="ltr"] .input-icon {
            right: auto;
            left: 15px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: #ccc;
            cursor: pointer;
            padding: 5px;
        }

        html[dir="ltr"] .toggle-password {
            left: auto;
            right: 15px;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        .forgot-pass {
            display: block;
            text-align: left;
            margin-top: 8px;
            font-size: 13px;
            color: #0088cc;
            text-decoration: none;
        }

        html[dir="ltr"] .forgot-pass {
            text-align: right;
        }

        .forgot-pass:hover {
            text-decoration: underline;
        }

        .btn {
            display: block;
            width: 100%;
            height: 50px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Cairo', sans-serif;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 136, 204, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--border-color);
            color: var(--primary-color);
            margin-bottom: 25px;
            font-weight: 600;
        }

        .btn-outline:hover {
            background-color: var(--bg-color);
            border-color: #ccc;
        }

        .footer-link {
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 700;
        }

        /* Error messages */
        .error-msg {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
            display: block;
            text-align: right;
        }

        html[dir="ltr"] .error-msg {
            text-align: left;
        }

        /* Spinner */
        .spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            display: none;
            margin-right: 10px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Google Button & Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border-color);
        }

        .divider span {
            padding: 0 10px;
        }

        .btn-google {
            background: #fff;
            color: #3c4043;
            border: 1px solid #dadce0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-weight: 600;
        }

        .btn-google:hover {
            background: #f7f8f8;
            border-color: #d2e3fc;
            box-shadow: 0 4px 12px rgba(66, 133, 244, 0.15);
            transform: translateY(-2px);
            color: #3c4043;
        }

        body.dark-mode .btn-google {
            background: #131314;
            color: #e8eaed;
            border-color: #5f6368;
        }

        body.dark-mode .btn-google:hover {
            background: #1e1e1e;
            border-color: #8ab4f8;
            box-shadow: 0 4px 12px rgba(138, 180, 248, 0.1);
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        /* Wild Animation & Golden Hover */
        .wild-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: all 0.4s ease;
            animation: wild-breath 4s infinite ease-in-out;
            filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.2));
        }

        .wild-logo:hover {
            filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.9));
            transform: scale(1.05);
            animation: wild-rumble 0.5s infinite linear;
            /* Aggressive hover */
        }

        @keyframes wild-breath {

            0%,
            100% {
                transform: scale(1);
                filter: drop-shadow(0 0 2px rgba(212, 175, 55, 0.2));
            }

            50% {
                transform: scale(1.03);
                filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.5));
            }
        }

        @keyframes wild-rumble {
            0% {
                transform: translate(0, 0) rotate(0deg) scale(1.05);
            }

            25% {
                transform: translate(-1px, 1px) rotate(-1deg) scale(1.05);
            }

            50% {
                transform: translate(1px, -1px) rotate(1deg) scale(1.05);
            }

            75% {
                transform: translate(-1px, -1px) rotate(-1deg) scale(1.05);
            }

            100% {
                transform: translate(1px, 1px) rotate(1deg) scale(1.05);
            }
        }
    </style>
</head>

<body class="{{ session('body_css') == 'dark' ? 'dark-mode' : '' }}">

    <div class="login-card">
        <div class="logo-container">
            <img src="{{ url('homecss/img/wolf_logo_gold.png') }}" alt="Wolf Station" class="wild-logo">
        </div>

        <h1>{{ __('تسجيل الدخول') }}</h1>
        <p class="subtitle">{{ __('أهلاً بعودتك') }}</p>

        @if(session('error'))
            <div
                style="background: #ffe3e6; color: #dc3545; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('user.login.post') }}" method="POST" id="loginForm">
            @csrf

            <div class="form-group">
                <label class="label">{{ __('البريد الإلكتروني') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-control" required placeholder="example@email.com"
                        value="{{ old('email') }}">
                </div>
                @error('email')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="label">{{ __('كلمة المرور') }}</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control" required
                        placeholder="........">
                    <span class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye" id="eyeIcon"></i>
                    </span>
                </div>
                <a href="{{ route('user.forget_password') }}" class="forgot-pass">{{ __('هل نسيت كلمة المرور؟') }}</a>
                @error('password')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" id="loginBtn">
                <span>{{ __('دخول') }}</span>
                <div class="spinner" id="btnSpinner"></div>
            </button>

            <div class="divider">
                <span>{{ __('أو') }}</span>
            </div>

            <a href="{{ route('user.auth.google') }}" class="btn btn-google">
                <svg class="google-icon" viewBox="0 0 48 48" width="48px" height="48px">
                    <path fill="#FFC107"
                        d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.341,43.611,20.083z" />
                    <path fill="#FF3D00"
                        d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z" />
                    <path fill="#4CAF50"
                        d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z" />
                    <path fill="#1976D2"
                        d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.341,43.611,20.083z" />
                </svg>
                <span>{{ __('المتابعة باستخدام Google') }}</span>
            </a>

            <a href="{{ route('guest_continue') }}" class="btn btn-outline">
                {{ __('متابعة كزائر') }}
            </a>

            <div class="footer-link">
                {{ __('ليس لديك حساب؟') }}
                <a href="{{ route('user.register') }}">{{ __('إنشاء حساب') }}</a>
            </div>
        </form>
    </div>

    <!-- Dark Mode Toggle Script (Optional if needed) -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => data[key] = value);

            $.ajax({
                url: this.action,
                method: 'POST',
                data: data,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (res) {
                    if (res.success) {
                        // Toast fallback if WolfStation.toast is missing
                        if (typeof WolfStation !== 'undefined' && WolfStation.toast) {
                            WolfStation.toast('{{ __("auth.login_success") }}', 'success');
                        } else {
                            // Simple alert or custom UI update could go here, but redirect is fast
                        }

                        // Show success message in UI
                        const btn = document.getElementById('loginBtn');
                        const spinner = document.getElementById('btnSpinner');
                        if (btn) btn.disabled = true;
                        if (spinner) spinner.style.display = 'block';

                        setTimeout(() => window.location.href = res.redirect || '/', 1000);
                    } else {
                        // Handle success: false cases (e.g. invalid credentials handled by controller returning 200 OK but success false)
                        document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
                        if (res.message) {
                            // Create or update a general error alert
                            let alertBox = document.querySelector('.alert-box');
                            if (!alertBox) {
                                alertBox = document.createElement('div');
                                alertBox.className = 'alert-box';
                                alertBox.style.cssText = 'background: #ffe3e6; color: #dc3545; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;';
                                document.querySelector('h1').after(alertBox);
                            }
                            alertBox.textContent = res.message;
                        }
                    }
                },
                error: function (xhr) {
                    // Handle validation errors (422) or server errors (500)
                    const res = xhr.responseJSON;
                    if (res && res.errors) {
                        // Clear previous errors
                        document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
                        // Show new errors
                        Object.keys(res.errors).forEach(key => {
                            // Find the error span for this specific input
                            const input = document.querySelector(`[name="${key}"]`);
                            if (input) {
                                const errorEl = input.closest('.form-group').querySelector('.error-msg');
                                if (errorEl) errorEl.textContent = res.errors[key][0];
                            }
                        });
                    } else if (res && res.message) {
                        let alertBox = document.querySelector('.alert-box');
                        if (!alertBox) {
                            alertBox = document.createElement('div');
                            alertBox.className = 'alert-box';
                            alertBox.style.cssText = 'background: #ffe3e6; color: #dc3545; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px;';
                            document.querySelector('h1').after(alertBox);
                        }
                        alertBox.textContent = res.message;
                    } else {
                        alert('حدث خطأ غير متوقع: ' + xhr.status);
                    }
                }
            });
        });
    </script>
    <script src="{{ asset('js/Main/shared/toast.js') }}"></script>
</body>

</html>