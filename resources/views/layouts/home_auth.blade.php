<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication')</title>
    <link rel="icon" href="{{ url('homecss/img/logo.png') }}" sizes="32x32">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Font Awesome 6.4.2 CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/main/loading.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/auth/dark-mode.css') }}">

    <style>
        /* إخفاء auth-wrapper في البداية */
        .auth-wrapper {
            display: none;
        }
    </style>
    @yield('head')
</head>

<body id="body">
    @include('home.shared.loading')
    <main class="auth-wrapper">
        @yield('content')
    </main>
    <script src="{{ url('homecss/js/jquery-3.5.1.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const loadingImages = [
                "{{ url('homecss/img/cross.png') }}",
                "{{ url('homecss/img/circle.png') }}",
                "{{ url('homecss/img/triangle.png') }}",
                "{{ url('homecss/img/square.png') }}"
            ];

            let loadingContainer = document.getElementById("loading-images");
            loadingImages.forEach((src) => {
                let img = document.createElement("img");
                img.src = src;
                loadingContainer.appendChild(img);
            });

            window.addEventListener("load", function() {
                let loading = document.getElementById("loading-container");
                let authWrapper = document.querySelector('.auth-wrapper');

                // إخفاء اللودينج وإظهار auth-wrapper
                setTimeout(function() {
                    loading.style.display = "none";
                    authWrapper.style.display = "block";
                }, 10);
            });
        });
    </script>
    <script src="{{ asset('js/Main/auth/dark-mode-toggle.js') }}"></script>

    @yield('scripts')
</body>

</html>
