<!DOCTYPE html>
<html lang="en" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرئيسيه</title>
    <link rel="icon" href="{{ url('homecss/img/logo.png') }}" sizes="32x32">
    <link rel="stylesheet" href="{{ url('homecss/css/styles.css') }}">
    <link rel="stylesheet" href="{{ url('homecss/css/main.css') }}">
    <script src="{{ url('homecss/js/jquery-3.5.1.min.js') }}"></script>
    <script>
        const images = ["{{ url('homecss/img/cross.png') }}", "{{ url('homecss/img/circle.png') }}",
            "{{ url('homecss/img/triangle.png') }}", "{{ url('homecss/img/square.png') }}"
        ]
    </script>
    <style>

    </style>
</head>

<body id="body" class="{{ session('body_css') }}">
    <div class="image4k"></div>
    <div id=""></div>
    <div class="app" id="App">
        <!-- navbar -->
        <div class="navbar">
            <div class="menu">
                <img src="{{ session('moon_icon') }}" class="moon_icon" id="moon_icon">
                <div class="form-check form-switch form-switch_dark ">
                    <input class="form-check-input" type="checkbox" {{ session('btmode') }} onchange="chengemode()">
                </div>
                <script>
                    function chengemode() {
                        let bodycss = document.getElementById("body");
                        let darkIcon = document.querySelector("#moon_icon");
                        let themeBtnIcon = document.querySelector("#themeToggleIcon"); // New navbar icon

                        $.ajax({
                            type: 'get',
                            url: '{{ URL::to('mode') }}',
                            success: function (data) {
                                if (document.body.classList.contains("dark_mode")) {
                                    bodycss.classList.remove("dark_mode");
                                    bodycss.classList.add("root");
                                    if (darkIcon) darkIcon.src = "{{ url('homecss/img/sun.png') }}";
                                    // Update FontAwesome Icon
                                    if (themeBtnIcon) {
                                        themeBtnIcon.classList.remove('fa-sun');
                                        themeBtnIcon.classList.add('fa-moon');
                                    }

                                } else {
                                    bodycss.classList.remove("root");
                                    bodycss.classList.add("dark_mode");
                                    if (darkIcon) {
                                        darkIcon.src = "{{ url('homecss/img/moon.png') }}";
                                        darkIcon.classList.add("sun_icon");
                                    }
                                    // Update FontAwesome Icon
                                    if (themeBtnIcon) {
                                        themeBtnIcon.classList.remove('fa-moon');
                                        themeBtnIcon.classList.add('fa-sun');
                                    }
                                }

                            }
                        });
                    }
                </script>



                <div class="search_icon" onclick="fucas()">
                    <button class="" data-bs-target="#exampleModalToggle_search" data-bs-toggle="modal">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>

            </div>
            <div class="nav-header">
                <div class="nav-logo">
                    <a class="logo" href="{{ url('/') }}"><img src="{{ url('imgs/homes', $home_id->img) }}" alt=""></a>
                </div>
            </div>
            <div class="last">

                <div onclick="open_lang() " class="lang_curanc">
                    <h4> اللغه : {{ session('language_name') }} </h4>
                    <h4> العمله : {{ session('currencie_name') }} </h4>
                </div>
                <div class="user">
                    @if (session('user_login') == 1)
                        <a href="{{ route('profile', $user_id) }}"><i class="fa-regular fa-user"></i></a>
                    @else
                        <a href="{{ route('users.create') }}"><i class="fa-regular fa-user"></i></a>
                    @endif
                </div>
                <div class="cart">
                    {{-- إصلاح: استبدال view_cart بـ cart_user --}}
                    <a href="{{ route('cart.index') }}"><i class="fa-solid shopping-cart fa-bag-shopping"></i></a>
                    @if (session('user_login') == 1)
                        <span id="cartnum">
                            {{-- @if (session('countcart') >= 1) --}}
                            {{ $carts->count() }}
                            {{-- @endif --}}
                        </span>
                    @endif

                </div>

                <div class="cart">
                    {{-- إصلاح: استبدال view_fav بـ fav_user --}}
                    <a href="{{ route('fav_user') }}"><i class="fa-regular fa-heart"></i></a>
                    @if (session('user_login') == 1)
                        <span id="favnum">
                            {{-- @if (session('countfav') >= 1) --}}
                            {{-- {{ $favs->count() }} --}}
                            {{-- @endif --}}
                        </span>
                    @endif
                </div>



            </div>


            <div class="open_pro_sid" id="open_sidebar_prfile">
                <i class="fa-solid fa-bars"></i>
            </div>

        </div>
        <div class=" sidebar_prfile" id="sidebar_prfile">
            <div class="user">
                @php
                    // [تعليق عربي] توحيد المتغيرات: $user للكائن و $userId للرقم لتجنب خطأ "property on int"
                    $user = is_object($user_id) ? $user_id : \App\Models\User::find($user_id);
                    $userId = is_object($user_id) ? $user_id->user_id : $user_id;
                @endphp

                @if (session('user_login') == 1)
                    <h6> <a href="{{ route('profile', $userId) }}" style="color:white">{{ $user?->name }}</a>
                    </h6>
                    @foreach ($plans as $plan)
                        @if ($user?->plan_id)
                            @if ($user->plan_id == $plan->plan_id)
                                <h6>{{ $plan->title }}</h6>
                            @endif
                        @endif
                    @endforeach
                @else
                    <h6> <a href="{{ route('users.create') }}" style="color:white">تسجيل الدخول</a> </h6>
                @endif
            </div>


            <ul>
                <li> <a href="{{ route('orderuser') }}"> الطلبات </a> <i class="fa-solid fa-truck"></i> </li>
                {{-- [تعليق عربي] تم استبدال cart_user بـ cart.index لأن الأول غير موجود --}}
                <li> <a href="{{ route('cart.index') }}"> العربه </a> <i class="fa-solid fa-cart-shopping"></i> </li>
                <li> <a href="{{ route('fav_user') }}"> المفضله </a> <i class="fa-regular fa-heart"></i> </li>
                @if (session('user_login') == 1)
                    <li> <a href="{{ route('editmyuser', $user_id) }}"> تعديل الحساب </a> <i class="fa-solid fa-gear"></i>
                    </li>
                @endif
                <li><a href="{{ route('user.logout_custom') }}"> تسجيل خروج </a> <i class="fa-solid fa-right-to-bracket"></i>
                </li>
            </ul>






        </div>




        <script>
            // profile sidebar
            const open_sidebar_prfile = document.querySelector('#open_sidebar_prfile');
            const exet_sidebar_prfile = document.querySelector('.exet_sidebar_prfile');
            const sidebar_prfile = document.querySelector('#sidebar_prfile');

            open_sidebar_prfile.addEventListener('click', function () {
                sidebar_prfile.classList.toggle("sopen_sidebar_prfileo")
            });
        </script>


        <!-- scroll up -->
        <span class="scroll_up"><i class="fa-solid fa-arrow-up"></i></span>



        <div class="WahtsApp">
            <a
                href="https://api.whatsapp.com/send?phone=+201002704948&text=%D9%85%D9%85%D9%83%D9%86_%D8%A7%D8%B3%D8%AA%D9%81%D8%B3%D8%A7%D8%B1"><i
                    class="fa-brands fa-whatsapp"></i></a>
        </div>

        @yield('content')


        <div class="lang" id="lang">

            <div onclick="close_lang()" class="close"></div>
            <form action="{{ route('change_setting_home') }}" method="GET">
                @method('GET')
                @csrf
                <h3> العمله </h3>
                <div class="form-floating">
                    <select class="form-select" name="currency">
                        @foreach ($all_currencys as $all_currency)
                            <?php    $selected = ''; ?>
                            @if ($all_currency->currencie_id == session('currencie_id'))
                                <?php        $selected = 'selected'; ?>
                            @endif
                            <option {{ $selected }} value="{{ $all_currency->currencie_id }}">
                                {{ $all_currency->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <h3> اللغه </h3>
                <div class="form-floating">
                    <select class="form-select" name="language">
                        @foreach ($all_langauges as $all_langauge)
                            <?php    $selectedz = ''; ?>
                            @if ($all_langauge->language_id == session('language_id'))
                                <?php        $selectedz = 'selected'; ?>
                            @endif
                            <option {{ $selectedz }} value="{{ $all_langauge->language_id }}">
                                {{ $all_langauge->name }}
                            </option>
                        @endforeach
                    </select>
                </div>



                <button class="add-to-cart"> تثبيت </button>
            </form>
        </div>

    </div>
    <script src="{{ url('homecss/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ url('homecss/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('homecss/js/all.min.js') }}"></script>
    <script src="{{ url('homecss/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ url('homecss/js/counter.js') }}"></script>

    <script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.11.2/jquery-ui.min.js'></script>

    <script src="{{ url('homecss/js/form_1.js') }}"></script>
    <script src="{{ url('homecss/js/main.js') }}"></script>


    <script src="{{ url('homecss/js/wow.min.js') }}"></script>
    <script>
        new WOW().init();
    </script>

    <script src="{{ url('homecss/js/main.js') }}"></script>

</body>

</html>