<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>تسجيل دخول المدير - Wolf Station</title>
  <link rel="icon" href="{{ url('homecss/img/logo.png') }}" sizes="32x32">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #d4af37;
      --primary-hover: #b4932a;
      --bg-color: #000000;
      --card-bg: #121212;
      --text-color: #e0e0e0;
      --text-muted: #aaaaaa;
      --border-color: #333333;
      --input-bg: #1f1f1f;
      --input-border: #444444;
      --shadow: 0 10px 40px rgba(212, 175, 55, 0.1);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Cairo', sans-serif;
      background-color: var(--bg-color);
      background-image: radial-gradient(circle at 50% 50%, #1a1a1a 0%, #000000 100%);
      color: var(--text-color);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      direction: rtl;
    }

    .login-card {
      background: var(--card-bg);
      border-radius: 20px;
      box-shadow: var(--shadow);
      padding: 40px;
      width: 100%;
      max-width: 480px;
      text-align: center;
      border: 1px solid rgba(212, 175, 55, 0.2);
      position: relative;
      overflow: hidden;
    }

    /* شريط علوي ذهبي لتمييز الأدمن */
    .login-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #80703cff, #fdf5e6, #d4af37);
    }

    .logo-container {
      width: 120px;
      height: 120px;
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-logo {
      width: 100%;
      height: 100%;
      object-fit: contain;
      filter: drop-shadow(0 0 5px rgba(212, 175, 55, 0.5));
    }

    h1 {
      font-size: 24px;
      font-weight: 700;
      margin-bottom: 5px;
      color: var(--primary-color);
    }

    .subtitle {
      font-size: 14px;
      color: var(--text-muted);
      margin-bottom: 30px;
    }

    .admin-badge {
      background: rgba(212, 175, 55, 0.15);
      color: #d4af37;
      padding: 5px 15px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      display: inline-block;
      margin-bottom: 20px;
      border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .form-group {
      margin-bottom: 20px;
      text-align: right;
    }

    .label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      font-weight: 600;
      color: #ccc;
    }

    .input-wrapper {
      position: relative;
    }

    .form-control {
      width: 100%;
      height: 50px;
      padding: 10px 45px 10px 15px;
      border-radius: 10px;
      border: 1px solid var(--border-color);
      background-color: var(--input-bg);
      color: var(--text-color);
      font-size: 15px;
      font-family: 'Cairo', sans-serif;
      transition: all 0.3s;
      outline: none;
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
      background-color: #252525;
    }

    .input-icon {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      color: #666;
      font-size: 18px;
      transition: color 0.3s;
    }

    .form-control:focus+.input-icon,
    .form-control:focus~.input-icon {
      color: var(--primary-color);
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #666;
      cursor: pointer;
      padding: 5px;
    }

    .toggle-password:hover {
      color: var(--primary-color);
    }

    .btn {
      display: block;
      width: 100%;
      height: 50px;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Cairo', sans-serif;
      border: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, #d4af37 0%, #b98c0a 100%);
      color: #000;
      margin-top: 25px;
      box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #ffd700 0%, #d4af37 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
    }

    .error-msg {
      color: #ff4d4d;
      font-size: 13px;
      margin-top: 5px;
      display: block;
      text-align: right;
    }

    /* Spinner */
    .spinner {
      width: 20px;
      height: 20px;
      border: 3px solid rgba(0, 0, 0, 0.3);
      border-radius: 50%;
      border-top-color: #000;
      animation: spin 1s ease-in-out infinite;
      display: none;
      margin-right: 10px;
    }

    @keyframes spin {
      to {
        transform: rotate(360deg);
      }
    }

    .copyright {
      margin-top: 30px;
      font-size: 12px;
      color: #666;
    }
  </style>
</head>

<body>

  <div class="login-card">
    <div class="logo-container">
      <img src="{{ url('homecss/img/logo.png') }}" alt="Wolf Station" class="login-logo">
    </div>

    <div class="admin-badge">Admin Dashboard</div>

    <h1>تسجيل الدخول</h1>
    <p class="subtitle">قم بتسجيل الدخول للوصول إلى لوحة التحكم</p>

    @if(session('error'))
      <div
        style="background: rgba(220, 53, 69, 0.15); border: 1px solid #dc3545; color: #ff6b6b; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        {{ session('error') }}
      </div>
    @endif

    @if(session('success'))
      <div
        style="background: rgba(25, 135, 84, 0.15); border: 1px solid #198754; color: #20c997; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('admin.authenticate') }}" method="POST" id="loginForm">
      @csrf

      <div class="form-group">
        <label class="label">البريد الإلكتروني</label>
        <div class="input-wrapper">
          <i class="fas fa-envelope input-icon"></i>
          <input type="email" name="email" class="form-control" required placeholder="admin@wolf-station.com"
            value="{{ old('email') }}">
        </div>
        @error('email')
          <span class="error-msg">{{ $message }}</span>
        @enderror
      </div>

      <div class="form-group">
        <label class="label">كلمة المرور</label>
        <div class="input-wrapper">
          <i class="fas fa-lock input-icon"></i>
          <!-- انتبه: اسم الحقل هنا هو pass وليس password ليتوافق مع AdminAuthController -->
          <input type="password" name="pass" id="password" class="form-control" required placeholder="........">
          <span class="toggle-password" onclick="togglePassword()">
            <i class="fas fa-eye" id="eyeIcon"></i>
          </span>
        </div>
        @error('pass')
          <span class="error-msg">{{ $message }}</span>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary" id="loginBtn">
        <span>دخول مديرين</span>
        <div class="spinner" id="btnSpinner"></div>
      </button>

      <div class="copyright">
        © {{ date('Y') }} Wolf Station. جميع الحقوق محفوظة.
      </div>
    </form>
  </div>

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

    document.getElementById('loginForm').addEventListener('submit', function () {
      document.getElementById('loginBtn').style.opacity = '0.8';
      document.getElementById('loginBtn').style.pointerEvents = 'none';
      document.getElementById('btnSpinner').style.display = 'block';
    });
  </script>
</body>

</html>