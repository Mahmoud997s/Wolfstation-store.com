@php
    // Ensure variables exist on all pages without modifying controllers
    $header_languages = $all_langauges ?? \App\Models\Language::where('is_active', 1)->get();
    $header_currencies = $all_currencys ?? \App\Models\Currency::where('is_active', 1)->get();
    $current_lang_id = session('language_id');
    $current_currency_id = session('currencie_id');
@endphp


<style>
    /* [تعليق عربي] تحديد اتجاه فتح القوائم المنسدلة */
    .dd-open-left {
        inset-inline-end: 0;
        inset-inline-start: auto;
        /* safeguard */
        left: auto !important;
        right: 0 !important;
    }

    /* [تعليق عربي] أيقونات شمال اللوجو: الدروبداون يفتح ناحية اليمين (للداخل) */
    .dd-open-right {
        inset-inline-start: 0;
        inset-inline-end: auto;
        /* safeguard */
        right: auto !important;
        left: 0 !important;
    }

    /* [New] Gold Navbar Style & Lightning Animation */
    .cart-badge, .fav-badge {
        background-color: #b38728 !important;
        color: #000 !important;
    }

    /* [تعديل] تأثير Zoom-in الناعم للوجو الخارجي عند فتح القائمة الدائرية */
    .logo-zoomed {
        transform: scale(1.15) !important;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
    }
    
    .nav-logo-hang {
        transition: transform 0.3s ease;
    }

</style>

<!-- [تعديل] شريط علوي رفيع لنقل اللغة والعملة خارج دوائر الأيقونات لتطابق الريفرنس -->
<div class="topbar d-none d-lg-flex">
    <div class="container-fluid px-3 px-lg-5 d-flex align-items-center">
        <!-- Topbar Right: Currency & Language -->
        <div class="topbar-right d-flex align-items-center gap-3">
            {{-- Currency Dropdown --}}
            <div class="dropdown">
                <button class="topbar-dd-btn dropdown-toggle nav-dd-toggle hide-arrow" type="button" id="topbarCurrDD"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="topbar-dd-text">{{ session('currencie_name') ?? 'EGP' }}</span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                </button>
                {{-- [تعليق عربي] إضافة dropdown-menu-dark لتصحيح الخلفية البيضاء --}}
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark topbar-dd-menu nav-dd-menu dd-open-left" aria-labelledby="topbarCurrDD">
                    @foreach($header_currencies as $curr)
                        <li>
                            <form action="{{ route('change.currency') }}" method="POST" class="d-block">
                                @csrf
                                <input type="hidden" name="currency_id" value="{{ $curr->currencie_id }}">
                                <button type="submit"
                                    class="dropdown-item {{ $current_currency_id == $curr->currencie_id ? 'active' : '' }}">
                                    {{ $curr->name }}
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Language Dropdown --}}
            <div class="dropdown">
                <button class="topbar-dd-btn dropdown-toggle nav-dd-toggle hide-arrow" type="button" id="topbarLangDD"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="topbar-dd-text">{{ app()->getLocale() == 'ar' ? 'عربية' : 'English' }}</span>
                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                </button>
                {{-- [تعليق عربي] إضافة dropdown-menu-dark لتصحيح الخلفية البيضاء --}}
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark topbar-dd-menu nav-dd-menu dd-open-left" aria-labelledby="topbarLangDD">
                    @foreach($header_languages as $lang)
                        <li>
                            <form action="{{ route('change.language') }}" method="POST" class="d-block">
                                @csrf
                                <input type="hidden" name="language_id" value="{{ $lang->id }}">
                                <button type="submit"
                                    class="dropdown-item {{ $current_lang_id == $lang->id ? 'active' : '' }}">
                                    {{ $lang->name }}
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg sticky-top custom-navbar wolf-navbar">
    <div class="container-fluid px-3 px-lg-5 justify-content-between position-relative">

        <!-- ZONE 1: START (Main Links - Moved from Center) -->
        <div class="nav-zone nav-zone-start d-flex align-items-center">
             <!-- Hamburger Menu (Universal) -->
             <button class="nav-icon-btn border-0 bg-transparent" type="button" data-bs-toggle="offcanvas" data-bs-target="#wolfSidebar" aria-controls="wolfSidebar">
                <i class="fa-solid fa-bars" style="font-size: 20px;"></i>
            </button>
        </div>

        <!-- ZONE 2: CENTER (Logo - Hanging Effect) -->
        <div class="nav-zone nav-zone-center d-flex align-items-center justify-content-center">
            {{-- تعليق عربي: إعادة اللوجو للمنتصف مع تأثير التدلي دون المساس بشريط اللغة/العملة العلوي --}}
            <!-- Hanging Logo -->
             <a id="navLogoTrigger" class="nav-logo-link logo-fire nav-logo-hang" href="{{ url('/') }}">
                <img src="{{ asset('homecss/img/logo.png') }}"
                    onerror="this.onerror=null;this.src='{{ asset('imgs/homes/wolf_logo.png') }}';"
                    alt="Wolf Store Logo" class="nav-logo-img">
            </a>
        </div>

        <!-- ZONE 3: END (Text Dropdowns + Icons) -->
        <div class="nav-zone nav-zone-end d-flex align-items-center justify-content-end">
            
            {{-- تعليق عربي: تحويل اللغة/العملة لستايل نصّي مثل الريفرنس ووضعهم قبل أيقونات الهيدر --}}
            <!-- Desktop Text Dropdowns REMOVED (Moved to Topbar) -->

            <div class="navbar-icons-right d-flex align-items-center gap-2">
                {{-- Consolidated Icons: Search, Wishlist, Cart, Profile --}}
                
                {{-- Mobile-only Switchers (restored for mobile access) --}}
                <div class="d-flex d-lg-none align-items-center gap-2 mobile-hide-icon">
                    {{-- Language --}}
                    <div class="dropdown position-relative">
                        <button class="nav-icon-btn btn-sm dropdown-toggle hide-arrow" type="button" id="langDropdownMobile"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe"></i>
                        </button>
                        {{-- [تعليق عربي] إضافة dropdown-menu-dark لتصحيح الخلفية البيضاء --}}
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark dd-open-right" aria-labelledby="langDropdownMobile">
                            @foreach($header_languages as $lang)
                                <li>
                                    <form action="{{ route('change.language') }}" method="POST" class="d-block">
                                        @csrf
                                        <input type="hidden" name="language_id" value="{{ $lang->id }}">
                                        <button type="submit"
                                            class="dropdown-item {{ $current_lang_id == $lang->id ? 'active' : '' }}">
                                            {{ $lang->name }}
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Currency --}}
                    <div class="dropdown position-relative">
                        <button class="nav-icon-btn btn-sm dropdown-toggle hide-arrow" type="button" id="currDropdownMobile"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </button>
                        {{-- [تعليق عربي] إضافة dropdown-menu-dark لتصحيح الخلفية البيضاء --}}
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark dd-open-right" aria-labelledby="currDropdownMobile">
                            @foreach($header_currencies as $curr)
                                <li>
                                    <form action="{{ route('change.currency') }}" method="POST" class="d-block">
                                        @csrf
                                        <input type="hidden" name="currency_id" value="{{ $curr->currencie_id }}">
                                        <button type="submit"
                                            class="dropdown-item {{ $current_currency_id == $curr->currencie_id ? 'active' : '' }}">
                                            {{ $curr->name }}
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Search --}}
                <div class="search-container">
                    <button class="nav-icon-btn" id="searchToggleBtn" type="button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>

                @auth
                    {{-- Wishlist --}}
                    <a href="{{ route('fav.index') }}" class="nav-icon-btn position-relative text-decoration-none mobile-hide-icon">
                        <i class="fa-solid fa-heart"></i>
                        {{-- [تعليق عربي] إضافة (?? 0) لمنع خطأ undefined variable عند استدعاء الهيدر في صفحات لا تمرر هذه المتغيرات --}}
                        @if(($fav_count ?? 0) > 0)
                            <span class="fav-badge">{{ $fav_count ?? 0 }}</span>
                        @endif
                    </a>

                    {{-- Cart --}}
                    <a href="{{ route('cart.index') }}" class="nav-icon-btn position-relative text-decoration-none">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if(($cart_count ?? 0) > 0)
                            <span class="cart-badge">{{ $cart_count ?? 0 }}</span>
                        @endif
                    </a>

                    {{-- Profile Dropdown --}}
                    <div class="dropdown position-relative mobile-hide-icon">
                        <button class="nav-icon-btn hide-arrow nav-dd-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false" data-bs-display="static">
                            <i class="fa-solid fa-circle-user"></i>
                        </button>
                        {{-- [تعليق عربي] تصحيح التموضع: استخدام start بدلاً من end لأن البوتستراب LTR ويسبب إزاحة القائمة خارج الشاشة في الوضع العربي --}}
                        <ul class="dropdown-menu dropdown-menu-start nav-dd-menu dd-open-right" aria-labelledby="profileDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile', Auth::id()) }}">
                                    <i class="fa-solid fa-user me-2"></i> {{ __('main.profile') ?? 'حسابي' }}
                                </a>
                            </li>
                            <li>
                                {{-- [تعديل] طلباتي لازم تودّي لنفس صفحة الطلبات --}}
                                <a class="dropdown-item" href="{{ route('orderuser') }}">
                                    <i class="fa-solid fa-clipboard-list me-2"></i> {{ __('main.my_orders') ?? 'طلباتي' }}
                                </a>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center justify-content-between"
                                    id="darkModeToggle" type="button">
                                    <span class="theme-label"><i class="fa-solid fa-moon me-2"></i>
                                        {{ __('main.dark_mode') ?? 'Dark Mode' }}</span>
                                    <span class="theme-icon"></span>
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('user.logout') }}"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> {{ __('main.logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth

                @guest
                   {{-- Guest Layout: Cart + Login Interface --}}
                   <a href="{{ route('cart.index') }}" class="nav-icon-btn position-relative text-decoration-none">
                        <i class="fa-solid fa-cart-shopping"></i>
                        @if($cart_count > 0)
                            <span class="cart-badge">{{ $cart_count }}</span>
                        @endif
                    </a>
                    
                    {{-- Login --}}
                    <a href="{{ route('user.login') }}" class="nav-icon-btn text-decoration-none mobile-hide-icon"
                        title="{{ __('main.login') }}">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </a>
                @endguest

                {{-- Home Icon --}}
                <a href="{{ route('index') }}" class="nav-icon-btn position-relative text-decoration-none mobile-hide-icon" title="{{ __('main.home') ?? 'الرئيسية' }}">
                    <i class="fa-solid fa-house"></i>
                </a>

                {{-- Mobile Menu Toggle REMOVED (Replaced by Universal Hamburger in Zone 1) --}}
            </div>
        </div>
    </div>
</nav>

{{-- تعليق عربي: القائمة الدائرية المعدلة (4 عناصر تحت اللوجو) --}}
<div id="logoRadialBackdrop" class="logo-radial-backdrop" style="display:none;"></div>

<div id="logoRadialMenu" class="logo-radial-menu" style="display:none;" aria-hidden="true">

    <div class="logo-radial-items" aria-label="Quick Actions">
        {{-- الترتيب المطلوب: الرئيسية - السلة - تتبع الطلب - البروفايل --}}
        
        @auth
            {{-- 1. Home --}}
            <a href="{{ route('index') }}" class="nav-icon-btn radial-item" aria-label="Home">
                <i class="fa-solid fa-house"></i>
            </a>

            {{-- 2. Cart --}}
            <a href="{{ route('cart.index') }}" class="nav-icon-btn radial-item" aria-label="Cart">
                <i class="fa-solid fa-cart-shopping"></i>
            </a>

            {{-- 3. Order Tracking --}}
            <a href="{{ route('orderuser') }}" class="nav-icon-btn radial-item" aria-label="Order Tracking">
                <i class="fa-solid fa-truck-fast"></i>
            </a>

            {{-- 4. Profile --}}
            <button type="button" class="nav-icon-btn radial-item" data-action="profile" aria-label="Profile">
                <i class="fa-solid fa-circle-user"></i>
            </button>
        @endauth

        @guest
            {{-- Guest View --}}
            
            {{-- 1. Home --}}
            <a href="{{ route('index') }}" class="nav-icon-btn radial-item" aria-label="Home">
                <i class="fa-solid fa-house"></i>
            </a>

            {{-- 2. Cart --}}
            <a href="{{ route('cart.index') }}" class="nav-icon-btn radial-item" aria-label="Cart">
                <i class="fa-solid fa-cart-shopping"></i>
            </a>

            {{-- 3. Order Tracking (Redirects to Login if protected) --}}
            <a href="{{ route('orderuser') }}" class="nav-icon-btn radial-item" aria-label="Order Tracking">
                <i class="fa-solid fa-truck-fast"></i>
            </a>

            {{-- 4. Login (Profile Icon) --}}
            <a href="{{ route('user.login') }}" class="nav-icon-btn radial-item" aria-label="Login">
                <i class="fa-solid fa-circle-user"></i>
            </a>
        @endguest
    </div>
</div>

{{-- Floating Search Overlay (Centered under Logo) --}}
<div id="navSearchOverlay" class="nav-search-overlay" style="display: none;">
    <div class="nav-search-panel">
        <form action="{{ route('search') }}" method="GET" class="d-flex align-items-center w-100">
            {{-- تعليق عربي: استخدام مفتاح الترجمة الدقيق --}}
            <input type="search" name="search" class="nav-search-input"
                placeholder="{{ __('main.search_placeholder') }}" required value="{{ request('search') }}">
            <button type="submit" class="nav-search-submit border-0">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchBtn = document.getElementById('searchToggleBtn');
        const overlay = document.getElementById('navSearchOverlay');
        const panel = overlay.querySelector('.nav-search-panel');
        const input = overlay.querySelector('input');
        const logo = document.querySelector('.main-logo') || document.querySelector('.nav-logo-img');

        // [تعديل] دالة التمركز الدقيق مع Clamp
        function positionPanel() {
            if (!logo || !panel) return;
            const logoRect = logo.getBoundingClientRect();
            // Use 92% width max, clamped to 520px
            const panelWidth = Math.min(520, window.innerWidth * 0.92);

            // Calculate center: Logo Center - Half Panel Width
            let left = logoRect.left + (logoRect.width / 2) - (panelWidth / 2);

            // Clamp to screen edges (12px padding)
            if (left < 12) left = 12;
            if (left + panelWidth > window.innerWidth - 12) left = window.innerWidth - panelWidth - 12;

            panel.style.width = panelWidth + 'px';
            panel.style.left = left + 'px';
            // Position exactly below logo with small gap
            panel.style.top = (logoRect.bottom + 12) + 'px';
            panel.style.position = 'fixed'; 
        }

        if (searchBtn && overlay) {
            searchBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const isHidden = overlay.style.display === 'none';
                if (isHidden) {
                    overlay.style.display = 'block';
                    requestAnimationFrame(() => {
                         positionPanel();
                         if (input) input.focus();
                    });
                } else {
                    overlay.style.display = 'none';
                }
            });

            // Re-position on resize/scroll (using RAF for performance if needed, but simple call is fine here)
            window.addEventListener('resize', () => { if (overlay.style.display !== 'none') positionPanel(); });
            window.addEventListener('scroll', () => { if (overlay.style.display !== 'none') positionPanel(); });

            // Close on click outside
            document.addEventListener('click', function (e) {
                if (overlay.style.display !== 'none' && !panel.contains(e.target) && !searchBtn.contains(e.target)) {
                    overlay.style.display = 'none';
                }
            });

            // Close on ESC
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') overlay.style.display = 'none';
            });
        }
    });
</script>

{{-- تعليق عربي: كود الجافاسكربت الخاص بالقائمة الدائرية --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trigger = document.getElementById('navLogoTrigger');
        const menu = document.getElementById('logoRadialMenu');
        const backdrop = document.getElementById('logoRadialBackdrop');
        
        if (!trigger || !menu || !backdrop) return;

        const items = Array.from(menu.querySelectorAll('.radial-item'));

        function openMenu() {
            // [تعليق عربي] التأكد من صحة الحسابات قبل الإظهار
            if (!positionMenu()) return;
            layoutItems();
            backdrop.style.display = 'block';
            menu.style.display = 'block';
            // Force reflow
            menu.offsetHeight;
            requestAnimationFrame(() => {
                menu.classList.add('is-open');
                if(trigger) trigger.classList.add('logo-zoomed'); // Logo zoom effect
            });
        }

        function closeMenu() {
            menu.classList.remove('is-open');
            if(trigger) trigger.classList.remove('logo-zoomed');
            setTimeout(() => {
                if (!menu.classList.contains('is-open')) {
                    backdrop.style.display = 'none';
                    menu.style.display = 'none';
                }
            }, 300); // Wait for transition
        }

        function positionMenu() {
            if (!trigger || !menu) return false;
            
            // [تعليق عربي] على صفحات standalone لو اللوجو/الـ anchor غير موجود أو أبعاده صفر، نخرج قبل إظهار الـ radial menu لمنع ظهوره عند (0,0)
            const logoAnchor = document.querySelector('.navbar .logo, .navbar-brand, #logo, #navLogoTrigger'); 
            if (!logoAnchor) return false;

            const r = logoAnchor.getBoundingClientRect();
            if (!r || r.width === 0 || r.height === 0 || (r.top === 0 && r.left === 0)) return false;

            const cx = r.left + r.width / 2;
            const cy = r.top + r.height / 2 + 18; // push slightly down so arc fits under navbar
            menu.style.left = cx + 'px';
            menu.style.top = cy + 'px';

            /* تعليق عربي: السماح بعرض الدواير فقط بعد التأكد إن حساب المكان نجح */
            menu.classList.add('radial-positioned');
            return true;
        }

        // تهيئة أولية
        positionMenu();

        function layoutItems() {
            const count = items.length;
            const radius = 120;
            // [تعديل] جعل القوس نصف دائري متجه للأسفل لـ 4 أيقونات فقط
            const start = 180;
            const end = 0; 

            
            // Avoid division by zero if only 1 item
            const step = (count > 1) ? (end - start) / (count - 1) : 0;
            
            items.forEach((el, idx) => {
                // بنحول لـ Radian
                const deg = (start + step * idx) * Math.PI / 180;
                const x = Math.cos(deg) * radius;
                const y = Math.sin(deg) * radius;
                el.style.setProperty('--x', x.toFixed(1) + 'px');
                el.style.setProperty('--y', y.toFixed(1) + 'px');
            });
        }

        trigger.addEventListener('click', (e) => {
            if (!menu.classList.contains('is-open')) {
                e.preventDefault(); // first click opens menu
                openMenu();
            }
            // else allow normal navigation on second click (default behavior)
        });

        backdrop.addEventListener('click', closeMenu);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });
        window.addEventListener('resize', () => {
            if (menu.classList.contains('is-open')) {
                positionMenu();
                layoutItems();
            }
        });

        menu.addEventListener('click', (e) => {
            const btn = e.target.closest('.radial-item');
            if (!btn) return;
            const action = btn.getAttribute('data-action');

            // تعليق عربي: ربط عناصر القائمة بنقرات الأزرار الحالية بدون تغيير Backend
            if (action === 'search') {
                const b = document.getElementById('searchToggleBtn');
                if (b) b.click();
                closeMenu();
            }
            if (action === 'profile') {
                const b = document.getElementById('profileDropdown');
                if (b) {
                    // If bootstrap dropdown, we might need to click it or show it
                    // Simple click usually toggles it
                    b.click();
                } else {
                    // If not found (maybe mobile or guest), redirect
                     window.location.href = "{{ route('user.login') }}";
                }
            }
            // Lang and Currency removed
        });
    });
</script>

<style>
    /* ============================================
       Wolf Sidebar — RTL Correct, No row-reverse
       ============================================ */

    /* الحاوية: Glassmorphism */
    .wolf-sidebar {
        background: rgba(10, 10, 10, 0.97) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border-left: 1px solid rgba(212, 175, 55, 0.3) !important;
        box-shadow: -10px 0 40px rgba(0, 0, 0, 0.9) !important;
    }

    /* ── Header: X يسار + عنوان يمين ──
       dir="rtl" على الـ offcanvas يجعل flex-start = اليمين
       فـ X (btn-close) يأتي أخيراً في DOM → يظهر يساراً كـ flex-end */
    .wolf-sidebar .offcanvas-header {
        border-bottom: 1px solid rgba(212, 175, 55, 0.2) !important;
        padding: 1rem 1.25rem !important;
        display: flex !important;
        align-items: center !important;
    }

    .wolf-sidebar .offcanvas-title {
        color: #d4af37 !important;
        font-weight: 700 !important;
        letter-spacing: 1px;
        font-size: 1rem !important;
        flex: 1 !important;
    }

    /* ── عناصر القائمة الرئيسية ──
       dir="rtl" مورّث من الحاوية، flex-direction:row طبيعي
       HTML: <icon> <text>
       نتيجة بصرية (يمين→يسار): [icon] [text]  ✓ */
    .wolf-sidebar .list-group-item {
        background: transparent !important;
        border: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
        color: #e0e0e0 !important;
        padding: 0.9rem 1.25rem !important;
        display: flex !important;
        flex-direction: row !important;        /* طبيعي — RTL تديره dir="rtl" */
        align-items: center !important;
        gap: 12px !important;                  /* مسافة ثابتة icon↔text */
        text-decoration: none !important;
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease !important;
        border-right: 3px solid transparent !important;  /* placeholder لـ hover */
    }

    .wolf-sidebar .list-group-item:hover,
    .wolf-sidebar .list-group-item:focus {
        background: rgba(212, 175, 55, 0.08) !important;
        color: #d4af37 !important;
        border-right-color: #d4af37 !important;
        text-decoration: none !important;
    }

    /* أيقونات القائمة */
    .wolf-sidebar .list-group-item .nav-si-icon {
        color: #d4af37 !important;
        font-size: 1rem !important;
        width: 18px !important;
        text-align: center !important;
        flex-shrink: 0 !important;
        transition: transform 0.25s ease !important;
    }

    .wolf-sidebar .list-group-item:hover .nav-si-icon {
        transform: scale(1.15) !important;
    }

    .wolf-sidebar .list-group-item .nav-si-text {
        font-size: 0.95rem !important;
        font-weight: 500 !important;
    }

    /* ── Accordion الأقسام ──
       Bootstrap 5 RTL: مع dir="rtl" يحرّك ::after (السهم) لليسار تلقائياً
       نحن فقط نضبط اللون والخلفية */
    .wolf-sidebar .accordion-item {
        background: transparent !important;
        border: none !important;
    }

    .wolf-sidebar .accordion-button {
        background: transparent !important;
        color: #e0e0e0 !important;
        border: none !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06) !important;
        border-right: 3px solid transparent !important;
        padding: 0.9rem 1.25rem !important;
        box-shadow: none !important;
        transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease !important;
        /* لا row-reverse — Bootstrap RTL يضع السهم يساراً بـ margin-inline-start:auto */
    }

    .wolf-sidebar .accordion-button:not(.collapsed) {
        color: #d4af37 !important;
        background: rgba(212, 175, 55, 0.05) !important;
        border-right-color: #d4af37 !important;
    }

    /* اللون الأبيض للسهم، ذهبي عند الفتح */
    .wolf-sidebar .accordion-button::after {
        filter: invert(1) brightness(180%) !important;
    }

    .wolf-sidebar .accordion-button:not(.collapsed)::after {
        filter: invert(75%) sepia(70%) saturate(400%) hue-rotate(5deg) brightness(110%) !important;
    }

    /* محتوى الزر: icon + gap + text في صف RTL طبيعي */
    .wolf-sidebar .acc-btn-content {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        flex: 1 !important;
        /* لا justify-content محدد — يملأ الـ flex container طبيعياً في RTL */
    }

    /* ── عناصر الأقسام الفرعية ──
       مسافة بادئة من اليمين (RTL) */
    .wolf-sidebar .accordion-body {
        padding: 0 !important;
        background: rgba(0, 0, 0, 0.25) !important;
    }

    .wolf-sidebar .si-cat-link {
        display: flex !important;
        flex-direction: row !important;       /* طبيعي مع dir="rtl" */
        align-items: center !important;
        gap: 10px !important;
        padding: 0.7rem 2.25rem 0.7rem 1.25rem !important;  /* indent يمين أكثر */
        color: #999 !important;
        text-decoration: none !important;
        font-size: 0.9rem !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.04) !important;
        border-right: 3px solid transparent !important;
        transition: all 0.25s ease !important;
        background: transparent !important;
    }

    .wolf-sidebar .si-cat-link:hover {
        color: #d4af37 !important;
        background: rgba(212, 175, 55, 0.06) !important;
        border-right-color: rgba(212, 175, 55, 0.5) !important;
        padding-right: 2.5rem !important;
        text-decoration: none !important;
    }

    /* نقطة الـ sub-item */
    .wolf-sidebar .si-cat-dot {
        width: 5px !important;
        height: 5px !important;
        border-radius: 50% !important;
        background: rgba(212, 175, 55, 0.45) !important;
        flex-shrink: 0 !important;
        transition: background 0.25s ease !important;
    }

    .wolf-sidebar .si-cat-link:hover .si-cat-dot {
        background: #d4af37 !important;
    }
</style>


<!-- Wolf Universal Sidebar (Desktop & Mobile) - RTL Fixed -->
<div class="offcanvas offcanvas-end text-bg-dark wolf-sidebar" tabindex="-1" id="wolfSidebar" aria-labelledby="wolfSidebarLabel" dir="rtl">
  <div class="offcanvas-header">
    {{-- dir="rtl": flex-start=يمين → العنوان (أول DOM) يمين، X (ثاني DOM) يتجه لليسار بشكل طبيعي --}}
    <h5 class="offcanvas-title" id="wolfSidebarLabel">{{ __('main.menu') ?? 'القائمة' }}</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <div class="offcanvas-body p-0">
    <div class="list-group list-group-flush rounded-0 bg-transparent">

      {{-- الرئيسية --}}
      <a href="{{ route('index') }}" class="list-group-item list-group-item-action">
        <i class="fa-solid fa-house nav-si-icon"></i>
        <span class="nav-si-text">{{ __('main.home') ?? 'الرئيسية' }}</span>
      </a>

      {{-- الأقسام - Accordion --}}
      <div class="accordion accordion-flush" id="sidebarCatsAcc">
        <div class="accordion-item">
          <h2 class="accordion-header" id="flush-headingCats">
            <button class="accordion-button collapsed shadow-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#flush-collapseCats"
                    aria-expanded="false"
                    aria-controls="flush-collapseCats">
              {{-- acc-btn-content wrapper: أيقونة + نص. Bootstrap RTL يضع السهم في الـ end (يسار) تلقائياً --}}
              <span class="acc-btn-content">
                <i class="fa-solid fa-layer-group nav-si-icon"></i>
                <span class="nav-si-text">{{ __('main.categories') ?? 'أقسامنا' }}</span>
              </span>
            </button>
          </h2>
          <div id="flush-collapseCats" class="accordion-collapse collapse" aria-labelledby="flush-headingCats">
            <div class="accordion-body">
              @php
                $navCats = $navCats ?? \App\Models\Cat::where('is_active', 1)->orderBy('name')->get();
              @endphp
              @forelse($navCats as $cat)
                <a href="{{ route('category', $cat->url) }}" class="si-cat-link">
                  <span class="si-cat-dot"></span>
                  <span>{{ $cat->name }}</span>
                </a>
              @empty
                <div class="si-cat-link" style="color:#666;cursor:default;">لا توجد أقسام</div>
              @endforelse
            </div>
          </div>
        </div>
      </div>

      {{-- عن المتجر --}}
      <a href="{{ route('about') }}" class="list-group-item list-group-item-action">
        <i class="fa-solid fa-circle-info nav-si-icon"></i>
        <span class="nav-si-text">{{ __('main.about_us') ?? 'عن المتجر' }}</span>
      </a>

      {{-- تواصل معنا --}}
      <a href="{{ route('contact_us') }}" class="list-group-item list-group-item-action">
        <i class="fa-solid fa-envelope nav-si-icon"></i>
        <span class="nav-si-text">{{ __('main.contact_us') ?? 'تواصل معنا' }}</span>
      </a>

      {{-- طلباتي --}}
      <a href="{{ route('orderuser') }}" class="list-group-item list-group-item-action">
        <i class="fa-solid fa-clipboard-list nav-si-icon"></i>
        <span class="nav-si-text">{{ __('main.my_orders') ?? 'طلباتي' }}</span>
      </a>

    </div>
  </div>
</div>
