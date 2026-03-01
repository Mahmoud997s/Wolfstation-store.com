<!DOCTYPE html>
<html lang="en" dir="rtl">
@if (session('login') != 1)
    <script>
        window.location.href = '/login';
    </script>
@endif

<head>
    <title>@yield('title')</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم</title>
    <link href="{{ url('admincss/css/dataTable.css') }}" rel="stylesheet" />
    <link href="{{ url('admincss/css/styles.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="{{ url('admincss/css/main.css') }}?v={{ time() }}">
    <!-- DEBUG_HEAD_BLADE_LOADED -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="{{ url('admincss/ajax/jquery.min.js') }}"></script>
    <style>
        /* DEBUG (INLINE - NO CACHE) */
        body { outline: 6px solid red !important; }

        .dropdown-toggle::after {
            display: none !important;
        }

        .dropdown-menu {
            border: 1px solid #dee2e6;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            border-radius: 0.375rem;
            text-align: right;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            transition: all 0.15s ease-in-out;
            text-align: right;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .dropdown-item:focus {
            background-color: #e9ecef;
        }

        .dropdown-item i {
            margin-left: 8px;
        }

        @media (max-width: 768px) {
            .nav-links .dropdown-menu {
                position: fixed !important;
                top: 60px !important;
                right: 10px !important;
                left: auto !important;
            }
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-left: 10px;
            object-fit: cover;
        }

        .user-name {
            color: #333;
            margin-right: 5px;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            padding: 0.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }
    </style>
    @yield('head')
</head>

<body>
    <!-- Navbar -->
    <div class="navbar allssssss" id="nasaaaaa">
        <input type="checkbox" id="nav-check">
        <div class="nav-header">
            <div class="nav-logo nav-logo-h1">
                <div onclick="" class="toglle_menu_large" id="toglle_menu_large">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
        <div class="nav-btn">
            <label for="nav-check">
                <span class="span_1"></span>
                <span class="span_2"></span>
                <span class="span_3"></span>
            </label>
        </div>

        <div class="nav-links">
            <div class="dropdown">
                <a href="{{ route('coments.index') }}" class="nav-link">
                    <i class="fa-solid fa-bell"></i>
                    آراء العملاء
                </a>
            </div>

            <div class="dropdown">
                <a href="{{ route('chats.index') }}"
                    style="position: relative; display: inline-flex; align-items: center;">
                    <i class="fa-regular fa-envelope"></i>
                    <span id="countmsg" style="
                            position: absolute;
                            top: -10px;
                            right: -10px;
                            background: #d4af37; /* Gold instead of Red */
                            color: black; /* Better contrast on gold */
                            border-radius: 50%;
                            min-width: 24px;
                            height: 24px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 12px;
                            font-weight: bold;
                            padding: 4px;
                            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
                            border: 2px solid #000; /* Black border for gold bubble */
                        "></span>
                </a>
            </div>

            <div class="dropdown">
                <button class="btn btn-link dropdown-toggle p-0 border-0" type="button" id="userDropdown"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if (session('img_admin') == null) { ?>
                    <img src="{{ url('imgs/admins/avatar1.png') }}" alt="صورة المستخدم" class="user-avatar">
                    <?php } else { ?>
                    <img src="{{ url('imgs/admins/' . session('img_admin')) }}" alt="صورة المستخدم" class="user-avatar">
                    <?php } ?>
                    <span class="user-name">{{ session('admin_name') }}</span>
                    <i class="fas fa-chevron-down ms-1" style="font-size: 12px;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                    <li>
                        <a class="dropdown-item" href="{{ route('editmyadmin') }}">
                            <i class="fas fa-edit"></i> تعديل الحساب
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('admin.logout') }}">
                            <i class="fas fa-sign-out-alt"></i> تسجيل خروج
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Sidebar menu -->
    <div class="toglle_menu" id="toglle_menu">
        <i class="fa-solid fa-bars"></i>
    </div>

    <section class="nav_sidebar" id="nav_sidebar">
        <ul class="nav_sidebar_links">
            <h2 class="d-inline"><a href="{{ route('admin.dashboard.index') }}"> لوحة التحكم</a></h2>
            <li> <a href="{{ route('admin.currencys.index') }}"> <i class="fa-solid fa-money-check-dollar"></i> اسعار
                    العملات</a> </li>
            <li> <a href="{{ route('admin.languages.index') }}"> <i class="fa-solid fa-gear"></i> اللغه </a> </li>
            <li> <a href="{{ route('homes.index') }}"> <i class="fa-solid fa-landmark-dome"></i> الصفحة الرئيسية</a>
            </li>
            <li> <a href="{{ route('admin.cats.index') }}"> <i class="fa-solid fa-table-cells"></i> الاقسام</a> </li>
            <li> <a href="{{ route('admin.babs.index') }}"> <i class="fa-solid fa-table-cells-large"></i> الاقسام
                    الفرعيه</a>
            </li>
            <li> <a href="{{ route('admin.bannars.index') }}"> <i class="fa-solid fa-table-cells-large"></i> Bannar </a>
            </li>
            <li> <a href="{{ route('admin.posts.index') }}"> <i class="fa-brands fa-product-hunt"></i> المنتجات</a>
            </li>
            <li> <a href="{{ route('admin.prices.index') }}"> <i class="fa-brands fa-product-hunt"></i> الاسعار</a>
            </li>
            <li> <a href="{{ route('admin.collections.index') }}"> <i class="fa-brands fa-product-hunt"></i>
                    collection</a>
            </li>
            <li> <a href="{{ route('blogseos.index') }}"> <i class="fa-regular fa-newspaper"></i> المقال</a> </li>
            <li> <a href="{{ route('plans.index') }}"> <i class="fa-solid fa-truck-fast"></i> الخطط</a> </li>
            <li> <a href="{{ route('coupons.index') }}"> <i class="fa-solid fa-money-check-dollar"></i>قسائم الشراء</a>
            </li>
            <li> <a href="{{ route('admins.index') }}"> <i class="fa-solid fa-user-tie"></i> المشرفين</a> </li>
            <li> <a href="{{ route('orders.index') }}"> <i class="fa-brands fa-first-order"></i> الطلبات</a> </li>
            <li> <a href="{{ route('users.index') }}"> <i class="fa-solid fa-users"></i>العملاء</a> </li>
            <li> <a href="{{ route('coments.index') }}"> <i class="fa-solid fa-users"></i>اراء العملاء</a> </li>
            <li> <a href="{{ route('promotions.index') }}"> <i class="fa-solid fa-users"></i>طلب الترقيه</a> </li>
            <li> <a href="{{ route('massage.index') }}"> <i class="fa-solid fa-users"></i> الرسائل</a> </li>
        </ul>
    </section>

    <div class="content dash-container" id="content">
        <h1 class="h3 mb-3 font-weight-normal">@yield('title')</h1>
        <hr style="background-color:#d4af37;padding:1px;margin:0;width:100%; opacity: 0.5;">
        @yield('app')
    </div>

    <script src="{{ url('admincss/js/2.JS') }}"></script>
    <script src="{{ url('admincss/vendor/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ url('admincss/assets/js/main.js') }}"></script>
    <script src="{{ url('admincss/js/all.min.js') }}"></script>
    <script src="{{ url('admincss/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('admincss/js/main.js') }}"></script>
    <script src="{{ url('admincss/js/datatables-simple-demo.js') }}"></script>
    {{--
    <script src="{{ asset('js/Admin/Main/messages_count.js') }}"></script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', func tion () {
            // User dropdown functionality
            const userDropdown = document.getElementById('userDropdown');
            if (userDropdown) {
                const dropdownMenu = userDropdown.nextElementSibling;

                userDropdown.addEventListener('click', fun ction (e) {
                    e.stopPropagation();
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !isExpanded);
                    dropdownMenu.classList.toggle('show');
                });

                document.addEventListener('click', fu nction (e) {
                    if (!userDropdown.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        userDropdown.setAttribute('aria-expanded', 'false');
                        dropdownMenu.classList.remove('show');
                    }
                });

                dropdownMenu.addEventListener('click', f unction (e) {
                    e.stopPropagation();
                });
            }

            // Toggle sidebar
            const toggleMenu = document.getElementById('toglle_menu');
            const toggleMenuLarge = document.getElementById('toglle_menu_large');
            const navSidebar = document.getElementById('nav_sidebar');

            function toggleSidebar() {
                navSidebar.classList.toggle('active');
                document.body.classList.toggle('sidebar-active');
            }

            if (toggleMenu) {
                toggleMenu.addEventListener('click', toggleSidebar);
            }

            if (toggleMenuLarge) {
                toggleMenuLarge.addEventListener('click', toggleSidebar);
            }
    });
    </script>

    @yield('scripts')
</body>

</html>