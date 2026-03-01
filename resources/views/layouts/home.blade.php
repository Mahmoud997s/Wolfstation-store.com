<!DOCTYPE html>
<html lang="{{ session('ramz') == 'En' ? 'en' : 'ar' }}" dir="{{ session('ramz') == 'En' ? 'ltr' : 'rtl' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <title>{{ $home_id->title }}</title> --}}
    <link rel="icon" href="{{ url('homecss/img/logo.png') }}" sizes="32x32">
    {{--
    <link rel="stylesheet" href="{{ url('homecss/css/styles.css') }}">
    <link rel="stylesheet" href="{{ url('homecss/css/main.css') }}"> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/main/home/dark-mode-home.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/loading.css') }}?v={{ time() }}">
    <script src="{{ asset('js/Main/home/interactions.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Main/shared/addToCartAnimation.js') }}?v={{ time() }}"></script>
    <link rel="stylesheet" href="{{ asset('css/main/shared/header.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/theme.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/toast.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/image_fit.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/statics.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/footer.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/settings.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/bannar.css') }}?v={{ time() }}">
    <!-- Bootstrap & Swiper CSS BEFORE page-specific styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Page-specific styles AFTER Bootstrap so they can override -->
    @yield('styles')
    <!-- Owl Carousel CSS -->
    {{--
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"> --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- SweetAlert2 & GSAP -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
</head>

<body id="body" class="{{ session('body_css') }}">

    <!-- Toast Flash Messages Render -->
    <div id="laravel-flash-messages" data-success="{{ session('success') }}" data-error="{{ session('error') }}"
        data-warning="{{ session('warning') }}" data-info="{{ session('info') }}" style="display:none;">
    </div>

    @include('home.shared.loading')
    <div class="app" id="App">
        @include('home.shared.header')
        @yield('content')
        @include('home.shared.statics')
        @include('home.shared.footer')
        @include('home.shared.settings')
    </div>

    {{--
    <script src="{{ url('homecss/js/jquery-3.5.1.min.js') }}"></script>

    <script type="text/javascript">
        if (typeof jQuery !== 'undefined') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>

    <script src="{{ url('homecss/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('homecss/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('homecss/js/all.min.js') }}"></script>
    <script src="{{ url('homecss/js/wow.min.js') }}"></script>

    <script src="{{ url('homecss/js/counter.js') }}"></script>
    <script src="{{ url('homecss/js/form_1.js') }}"></script> --}}
    <script src="{{ asset('js/Main/shared/loading.js') }}"></script>
    {{--
    <script src="{{ url('homecss/js/main.js') }}"></script>

    <script type="text/javascript">
        if (typeof jQuery !== 'undefined') {
            $(document).ready(function () {
                function updatePageDirection() {
                    const currentLocale = '{{ session('ramz', 'Ar') }}'.toLowerCase();
                    const html = document.documentElement;

                    if (currentLocale === 'ar') {
                        html.setAttribute('dir', 'rtl');
                        html.setAttribute('lang', 'ar');
                    } else {
                        html.setAttribute('dir', 'ltr');
                        html.setAttribute('lang', 'en');
                    }
                }

                updatePageDirection();

                if (typeof WOW !== 'undefined') {
                    new WOW().init();
                }

                $('#mySelect').on('change', function () {
                    const selectElement = this;
                    const selectedValue = selectElement.value;
                    const selectedText = selectElement.options[selectElement.selectedIndex].text;

                    $('#selectle').val(selectedValue);

                    $.ajax({
                        type: 'GET',
                        url: '{{ URL::to('ajaw') }}',
                        data: {
                            'search': selectedValue
                        },
                        success: function (data) {
                            $('#div_id_ajaw').html(data);
                        }
                    });
                });

                $('#mynewSelect').on('change', function () {
                    const selectedValue = this.value;
                    $('#myParagraph').text(selectedValue);
                });

                $('#out').on('click', function (e) {
                    e.preventDefault();
                    $('#popup').hide();
                });

                $('#loginModal').on('show.bs.modal', function () {
                    $('button[data-bs-target="#login"]').tab('show');
                });
            });
        }

        function clearSidebarErrors() {
            var errorMessages = document.querySelectorAll('.error-message');
            errorMessages.forEach(function (el) {
                el.textContent = '';
            });

            var invalidInputs = document.querySelectorAll('.is-invalid');
            invalidInputs.forEach(function (el) {
                el.classList.remove('is-invalid');
            });
        }
    </script> --}}
    <script src="{{ asset('js/Main/shared/theme.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('js/Main/shared/toast.js') }}?v={{ time() }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
    <script src="{{ asset('js/Main/shared/statics.js') }}?v={{ time() }}"></script>
    
    <!-- Custom Glassmorphism Alerts & Confirms -->
    <script src="{{ asset('js/Main/shared/luxury-alerts.js') }}?v={{ time() }}"></script>

    {{--
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script> --}}
</body>
</html>