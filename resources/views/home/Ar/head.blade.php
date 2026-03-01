<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> {{ $home_id->title ?? 'المتجر الرسمي' }}</title>
    <link rel="icon" href="{{url('homecss/img/logo.png')}}" sizes="32x32">
    
    <!-- Shared CSS Assets (Standardized) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <link rel="stylesheet" href="{{ asset('css/main/home/dark-mode-home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/loading.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/header.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/toast.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/statics.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/shared/settings.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main/home/bannar.css') }}">
    
    <link rel="stylesheet" href="{{url('homecss/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{url('homecss/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{url('homecss/css/styles.css')}}">
    <link rel="stylesheet" href="{{url('homecss/css/main.css')}}?v=1.3">

    <script src="{{url('ajax/jquery.min.js')}}"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        const images = ["{{url('homecss/img/cross.png')}}", "{{url('homecss/img/circle.png')}}", "{{url('homecss/img/triangle.png')}}", "{{url('homecss/img/square.png')}}"]
    </script>
</head>

<body id="body" class="{{session('body_css')}}">
    <div class="image4k"></div>
    <div id="container"></div>

    <!-- Toast Flash Messages Render -->
    <div id="laravel-flash-messages" data-success="{{ session('success') }}" data-error="{{ session('error') }}"
        data-warning="{{ session('warning') }}" data-info="{{ session('info') }}" style="display:none;">
    </div>

    @include('home.shared.loading')

    <div class="app" id="App">
        <!-- Shared Header -->
        @include('home.shared.header')

        <!-- Page Content -->
        @yield('content')

        <!-- Shared Statics (Counters & GIF) -->
        @include('home.shared.statics')

        <!-- Shared Footer -->
        @include('home.shared.footer')
        
        <!-- Shared Settings Modal -->
        @include('home.shared.settings')

        <!-- WhatsApp Link (Preserved) -->
        @if(isset($home_id->phone))
        <div class="WahtsApp">
            <a href="https://api.whatsapp.com/send?phone={{$home_id->phone }}"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
        @endif
    </div>

    <!-- Shared JS Assets (Standardized) -->
    <script src="{{ asset('js/Main/shared/loading.js') }}"></script>
    <script src="{{ asset('js/Main/shared/theme.js') }}"></script>
    <script src="{{ asset('js/Main/shared/toast.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="{{ asset('js/Main/shared/statics.js') }}"></script>
    <script src="{{ asset('js/Main/shared/settings.js') }}"></script>

    <script type="text/javascript">
        $('#mySelect').change(function () {

            const selectElement = document.getElementById('mySelect');

            // احصل على النص المختار
            const selectedValue = selectElement.value;
            const selectedles = selectElement.options[selectElement.selectedIndex].text;

            // قم بتحديث نص <p>
            const selectle = document.getElementById('selectle');
            selectle.value = `${selectedValue}`;  // تحديث قيمة الـ input

            // const paragraph = document.getElementById('myParagraph');
            // paragraph.textContent = `${selectedles}`;  // تحديث نص الفقرة

            $value = $(this).val();
            $.ajax({
                type: 'GET',
                url: '{{URL::to('ajaw')}}',
                data: { 'search': $value },
                success: function (data) {
                    $('#div_id_ajaw').html(data);
                }
            });
        })
    </script>
    <script src="{{ asset('js/Main/home/interactions.js') }}"></script>
    <script type="text/javascript">
        $('#mynewSelect').change(function () {
            const selectnewElement = document.getElementById('mynewSelect');

            // احصل على النص المختار
            const selectednewValue = selectnewElement.value;


            const paragraph = document.getElementById('myParagraph');
            paragraph.textContent = `${selectednewValue}`;  // تحديث نص الفقرة

        })
    </script>
    <script>
        $(document).ready(function () {
            // Bind the submit event to the login form
            $('#loginForm').on('submit', function (e) {
                e.preventDefault();

                // Clear previous popup message
                $('#popup').hide();
                $('#popupMessage').text('');

                // Get form data
                var email = $('#email').val();
                var pass = $('#pass').val();

                // Get CSRF token from the page
                var csrfToken = $('meta[name="csrf-token"]').attr('content');

                // Send AJAX request to login
                $.ajax({
                    url: '{{ route("logingo_user") }}', // Make sure the route is correct
                    method: 'POST',
                    data: {
                        _token: csrfToken,  // Pass the CSRF token
                        email: email,
                        pass: pass,
                    },
                    success: function (response) {
                        if (response.success) {
                            // If login is successful, redirect to home or another page
                            window.location.href = '/'; // Adjust this URL to where you want to redirect
                        } else {
                            // If login fails, show the error message in the popup
                            $('#popupMessage').text(response.message);
                            $('#popup').show();
                        }
                    },
                    error: function (xhr, status, error) {
                        // Handle error if AJAX request fails
                        $('#popupMessage').text('An error occurred. Please try again.');
                        $('#popup').show();
                    }
                });
            });

            $('#out').on('click', function (e) {
                e.preventDefault();

                // Clear previous popup message
                $('#popup').hide();
            })

        });
    </script>


    <script type="text/javascript">
        $.ajaxSetup({ headers: { 'csrftoken': '{{ csrf_token() }}' } });
    </script>
    <script src="{{url('homecss/js/jquery-3.5.1.min.js')}}"></script>
    <script src="{{url('homecss/js/owl.carousel.min.js')}}"></script>
    <script src="{{url('homecss/js/all.min.js')}}"></script>
    <script src="{{url('homecss/js/bootstrap.bundle.min.js')}}"></script>

    <script src="{{url('homecss/js/counter.js')}}"></script>


    <script src="{{url('homecss/js/form_1.js')}}"></script>
    <script src="{{url('homecss/js/main.js')}}"></script>


    <script src="{{url('homecss/js/wow.min.js')}}"></script>
    <script>
        new WOW().init();
    </script>



</body>

</html>