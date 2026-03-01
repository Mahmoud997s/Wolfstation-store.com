<nav class="navbar navbar-expand-xl sticky-top admin-top-navbar" dir="rtl">
    <div class="container-fluid px-3 px-lg-4 position-relative d-flex justify-content-center align-items-center" style="min-height: 60px;">
        
        <!-- Mobile Toggle (Left side in RTL) -->
        <button class="navbar-toggler border-0 text-gold position-absolute" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin" aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation" style="right: 15px; top: 15px;">
            <i class="fa-solid fa-bars"></i>
        </button>

        <!-- Navbar Links (Centered) -->
        <div class="collapse navbar-collapse justify-content-center w-100" id="navbarNavAdmin">
            <ul class="navbar-nav mb-0 gap-4 align-items-center text-center justify-content-center flex-wrap w-100">
                <li class="nav-item">
                    <a class="nav-link text-white-50 hover-gold fw-bold {{ request()->routeIs('admin.dashboard.index') && !request()->routeIs('admin.cats.*') ? 'text-gold' : '' }}" href="{{ route('admin.dashboard.index') }}">الرئيسية</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white-50 hover-gold fw-bold {{ request()->routeIs('admin.cats.*', 'admin.babs.*', 'admin.posts.*', 'admin.prices.*', 'admin.collections.*') ? 'text-gold' : '' }}" href="#" data-bs-toggle="dropdown">الكتالوج</a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-light mt-2 shadow-lg text-end text-center">
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.cats.*') ? 'active-gold' : '' }}" href="{{ route('admin.cats.index') }}"><i class="fa-solid fa-th-large ms-2 text-gold"></i>الأقسام</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.babs.*') ? 'active-gold' : '' }}" href="{{ route('admin.babs.index') }}"><i class="fa-solid fa-folder-tree ms-2 text-gold"></i>الأقسام الفرعية</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.posts.*') ? 'active-gold' : '' }}" href="{{ route('admin.posts.index') }}"><i class="fa-solid fa-box-open ms-2 text-gold"></i>المنتجات</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.prices.*') ? 'active-gold' : '' }}" href="{{ route('admin.prices.index') }}"><i class="fa-solid fa-tags ms-2 text-gold"></i>الأسعار</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.collections.*') ? 'active-gold' : '' }}" href="{{ route('admin.collections.index') }}"><i class="fa-solid fa-layer-group ms-2 text-gold"></i>المجموعات</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white-50 hover-gold fw-bold {{ request()->routeIs('orders.*', 'coupons.*') ? 'text-gold' : '' }}" href="#" data-bs-toggle="dropdown">المبيعات</a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-light mt-2 shadow-lg text-end text-center">
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('orders.*') ? 'active-gold' : '' }}" href="{{ route('orders.index') }}"><i class="fa-solid fa-clipboard-list ms-2 text-gold"></i>الطلبات</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('coupons.*') ? 'active-gold' : '' }}" href="{{ route('coupons.index') }}"><i class="fa-solid fa-ticket ms-2 text-gold"></i>قسائم الشراء</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white-50 hover-gold fw-bold {{ request()->routeIs('admin.bannars.*', 'blogseos.*', 'plans.*') ? 'text-gold' : '' }}" href="#" data-bs-toggle="dropdown">المحتوى</a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-light mt-2 shadow-lg text-end text-center">
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.bannars.*') ? 'active-gold' : '' }}" href="{{ route('admin.bannars.index') }}"><i class="fa-solid fa-image ms-2 text-gold"></i>البانرات</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('blogseos.*') ? 'active-gold' : '' }}" href="{{ route('blogseos.index') }}"><i class="fa-solid fa-newspaper ms-2 text-gold"></i>المقالات والـ SEO</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('plans.*') ? 'active-gold' : '' }}" href="{{ route('plans.index') }}"><i class="fa-solid fa-truck-fast ms-2 text-gold"></i>خطط الشحن</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white-50 hover-gold fw-bold {{ request()->routeIs('users.*', 'coments.*', 'promotions.*') ? 'text-gold' : '' }}" href="#" data-bs-toggle="dropdown">العملاء</a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-light mt-2 shadow-lg text-end text-center">
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('users.*') ? 'active-gold' : '' }}" href="{{ route('users.index') }}"><i class="fa-solid fa-user-group ms-2 text-gold"></i>العملاء</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('coments.*') ? 'active-gold' : '' }}" href="{{ route('coments.index') }}"><i class="fa-solid fa-comments ms-2 text-gold"></i>آراء العملاء</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('promotions.*') ? 'active-gold' : '' }}" href="{{ route('promotions.index') }}"><i class="fa-solid fa-arrow-up-from-bracket ms-2 text-gold"></i>طلبات الترقية</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white-50 hover-gold fw-bold {{ request()->routeIs('admin.currencys.*', 'admin.languages.*', 'massage.*') ? 'text-gold' : '' }}" href="#" data-bs-toggle="dropdown">الإعدادات</a>
                    <ul class="dropdown-menu dropdown-menu-dark border-gold-light mt-2 shadow-lg text-end text-center">
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.currencys.*') ? 'active-gold' : '' }}" href="{{ route('admin.currencys.index') }}"><i class="fa-solid fa-coins ms-2 text-gold"></i>أسعار العملات</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('admin.languages.*') ? 'active-gold' : '' }}" href="{{ route('admin.languages.index') }}"><i class="fa-solid fa-globe ms-2 text-gold"></i>اللغات</a></li>
                        <li><a class="dropdown-item py-2 {{ request()->routeIs('massage.*') ? 'active-gold' : '' }}" href="{{ route('massage.index') }}"><i class="fa-solid fa-envelope ms-2 text-gold"></i>الرسائل</a></li>
                        <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard.index') }}"><i class="fa-solid fa-cogs ms-2 text-gold"></i>إعدادات عامة</a></li>
                    </ul>
                </li>
            </ul>
        </div>

        <!-- Center Half-Floating Logo Dropdown (Premium UX: Animations + Blur) -->
        <div class="dropdown position-absolute start-50 translate-middle-x nav-logo-hang" style="top: -35px; z-index: 1060;">
            <a class="logo-fire dropdown-toggle hide-arrow text-decoration-none" href="#" id="adminUserDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 10px; transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); background: transparent !important; border: none !important; box-shadow: none !important;">
                <img src="{{ asset('homecss/img/logo.png') }}" onerror="this.onerror=null;this.src='{{ asset('imgs/homes/wolf_logo.png') }}';" alt="Site Logo" class="nav-logo-img">
            </a>
            
            <ul class="dropdown-menu dropdown-menu-dark shadow-lg border-gold-light text-end logo-premium-menu" aria-labelledby="adminUserDropdown" style="min-width: 250px; background-color: #0d0d0d; border-radius: 15px; border: 1px solid rgba(170, 131, 24, 0.4) !important; overflow: hidden; right: auto !important; left: 50% !important; transform: translateX(-50%) translateY(-10px); opacity: 0; pointer-events: none; display: block; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-top: 30px !important;">
                <li class="px-4 py-3 text-center border-bottom border-light border-opacity-10 mb-2 bg-black bg-opacity-50">
                    <span class="d-block fw-bold mb-1" style="font-size: 1rem; color: #ffffff !important; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">{{ session('admin_name') }}</span>
                    <span class="badge rounded-pill pb-1 px-3 d-inline-block" style="font-size: 0.75rem; background-color: #d4af37 !important; color: #000000 !important; font-weight: 800; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">المدير العام</span>
                </li>
                <li><a class="dropdown-item py-2 px-4 d-flex align-items-center text-white" style="font-size: 0.95rem; gap: 15px; background: transparent;" href="{{ route('index') }}" target="_blank"><i class="fa-solid fa-store text-gold fw-bold" style="width: 18px; text-align: center;"></i> <span>زيارة المتجر</span></a></li>
                <li><a class="dropdown-item py-2 px-4 d-flex align-items-center text-white" style="font-size: 0.95rem; gap: 15px; background: transparent;" href="{{ route('coments.index') }}"><i class="fa-solid fa-bell text-gold fw-bold" style="width: 18px; text-align: center;"></i> <span>آراء العملاء</span></a></li>
                <li><a class="dropdown-item py-2 px-4 d-flex align-items-center text-white" style="font-size: 0.95rem; gap: 15px; background: transparent;" href="{{ route('chats.index') }}"><i class="fa-regular fa-envelope text-gold fw-bold" style="width: 18px; text-align: center;"></i> <span>الرسائل</span> <span class="badge bg-gold text-dark rounded-pill ms-auto" id="countmsg_dropdown"></span></a></li>
                <li><a class="dropdown-item py-2 px-4 d-flex align-items-center text-white" style="font-size: 0.95rem; gap: 15px; background: transparent;" href="{{ route('editmyadmin') }}"><i class="fas fa-edit text-gold fw-bold" style="width: 18px; text-align: center;"></i> <span>تعديل الحساب</span></a></li>
                <li><hr class="dropdown-divider border-light border-opacity-10 my-1"></li>
                <li><a class="dropdown-item py-2 px-4 d-flex align-items-center text-white" style="font-size: 0.95rem; gap: 15px; background: transparent;" href="{{ route('admin.logout') }}"><i class="fas fa-sign-out-alt text-gold fw-bold" style="width: 18px; text-align: center;"></i> <span>تسجيل خروج</span></a></li>
            </ul>
        </div>
        
        <!-- Premium Blur Overlay -->
        <div class="nav-logo-overlay"></div>
    </div>
</nav>

<style>
/* 
============================================
Admin Top Navbar Styles
============================================
*/

.admin-top-navbar {
    background: #0b0b0b !important;
    background: linear-gradient(180deg, #0b0b0b 0%, #151515 100%) !important;
    border-bottom: 1px solid rgba(212, 175, 55, 0.45) !important;
    border-radius: 0 !important;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.6) !important;
    z-index: 1040;
    margin-bottom: 25px !important;
    width: 100% !important;
    left: 0 !important;
    right: 0 !important;
    transition: all 0.3s ease;
    overflow: visible !important; /* Restore floating logo */
    padding-top: 25px !important;   /* Space for floating logo - reduced for better fit */
}

/* Adjust container to not restrict width of navbar background */
.admin-top-navbar .container-fluid {
    width: 100% !important;
    max-width: 100% !important;
}

.admin-top-navbar .container-fluid {
    overflow: visible !important; /* Allow logo to hang */
}

.admin-top-navbar .nav-link {
    color: #e0e0e0 !important;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.admin-top-navbar .nav-link.hover-gold:hover, 
.admin-top-navbar .nav-link.text-gold, 
.admin-top-navbar .dropdown-item.active-gold {
    color: var(--salla-gold, #aa8318) !important;
}

.admin-top-navbar .nav-link:hover {
    color: #d4af37 !important;
    transform: scale(1.05); /* Zoom In */
    text-shadow: 0 0 8px rgba(212, 175, 55, 0.4); /* Subtle Glow */
}

.admin-top-navbar .dropdown-item {
    transition: all 0.2s ease;
    color: #fff;
    background: transparent;
}

.admin-top-navbar .dropdown-item:hover {
    background-color: rgba(170, 131, 24, 0.1);
    color: var(--salla-gold, #aa8318);
    transform: translateX(4px); /* Hover effect matching public */
}

/* Hide default Bootstrap arrow for icon buttons */
.hide-arrow::after {
    display: none !important;
}

/* 
============================================
Logo Fire/Glow Animation (Matching Public)
============================================
*/

.nav-logo-hang {
    position: absolute;
    height: 60px; /* ثابت ارتفاع الكونتينر */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: visible;
    z-index: 1060;
}

.logo-fire {
    position: relative;
    display: inline-block;
    isolation: isolate;
    overflow: visible !important;
    z-index: 2;
    cursor: pointer;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

/* طبقة وهج/حرارة خلف اللوجو */
.logo-fire::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 55%;
    width: 160%;
    height: 170%;
    transform: translate(-50%, -50%);
    pointer-events: none;
    z-index: -1;
    background:
        radial-gradient(closest-side at 50% 78%, rgba(255, 200, 80, 0.55), transparent 70%),
        radial-gradient(closest-side at 35% 85%, rgba(255, 120, 0, 0.45), transparent 72%),
        radial-gradient(closest-side at 65% 85%, rgba(255, 50, 0, 0.35), transparent 75%);
    filter: blur(14px);
    mix-blend-mode: screen;
    opacity: 0.95;
    animation: fireGlow 1.8s infinite ease-in-out;
}

/* طبقة لهب متحركة (لسانات نار) */
.logo-fire::after {
    content: "";
    position: absolute;
    left: 50%;
    top: 25%;
    width: 140%;
    height: 150%;
    transform: translate(-50%, -10%);
    pointer-events: none;
    z-index: -1;
    background:
        radial-gradient(closest-side at 50% 100%, rgba(255, 210, 90, 0.55), transparent 65%),
        radial-gradient(closest-side at 40% 100%, rgba(255, 120, 0, 0.55), transparent 70%),
        radial-gradient(closest-side at 60% 100%, rgba(255, 40, 0, 0.35), transparent 72%);
    filter: blur(9px);
    mix-blend-mode: screen;
    opacity: 0.92;
    clip-path: polygon(
        50% 0%, 62% 12%, 70% 26%, 66% 40%, 78% 55%, 60% 68%, 68% 86%, 
        50% 100%, 32% 86%, 40% 68%, 22% 55%, 34% 40%, 30% 26%, 38% 12%
    );
    animation: fireRise 1.1s infinite ease-in-out;
}

.logo-fire .nav-logo-img {
    height: auto;
    max-height: 110px !important;
    width: auto;
    object-fit: contain;
    position: relative;
    z-index: 2;
    animation: logoFlicker 1.35s infinite ease-in-out;
    filter: drop-shadow(0 0 6px rgba(212, 175, 55, 0.45)) drop-shadow(0 0 16px rgba(255, 140, 0, 0.25));
    transition: transform 0.3s ease;
}

.logo-fire:hover .nav-logo-img {
    transform: scale(1.05);
}

@keyframes fireGlow {
    0%   { transform: translate(-50%, -50%) scale(1);    opacity: 0.85; filter: blur(14px); }
    50%  { transform: translate(-50%, -52%) scale(1.06); opacity: 1;    filter: blur(16px); }
    100% { transform: translate(-50%, -50%) scale(1);    opacity: 0.88; filter: blur(14px); }
}

@keyframes fireRise {
    0%   { transform: translate(-50%, -10%) scale(1);    opacity: 0.75; }
    50%  { transform: translate(-50%, -18%) scale(1.08); opacity: 0.92; }
    100% { transform: translate(-50%, -10%) scale(1);    opacity: 0.78; }
}

@keyframes logoFlicker {
    0%   { filter: drop-shadow(0 0 6px rgba(212,175,55,.45)) drop-shadow(0 0 16px rgba(255,140,0,.25)); }
    40%  { filter: drop-shadow(0 0 8px rgba(212,175,55,.55)) drop-shadow(0 0 20px rgba(255,140,0,.35)); }
    70%  { filter: drop-shadow(0 0 5px rgba(212,175,55,.40)) drop-shadow(0 0 14px rgba(255,140,0,.22)); }
    100% { filter: drop-shadow(0 0 6px rgba(212,175,55,.45)) drop-shadow(0 0 16px rgba(255,140,0,.25)); }
}

/* 
============================================
Premium Dropdown UX Animations
============================================
*/

.logo-premium-menu.show {
    transform: translateX(-50%) translateY(0) !important;
    opacity: 1 !important;
    pointer-events: auto !important;
}

.nav-logo-hang.is-open .logo-fire {
    transform: scale(1.12);
}

.nav-logo-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    transition: all 0.4s ease;
}

.nav-logo-overlay.visible {
    opacity: 1;
    visibility: visible;
}

@media (min-width: 1200px) {
    .navbar-expand-xl .navbar-nav .nav-link {
        padding-right: 1.5rem;
        padding-left: 1.5rem;
        margin-bottom: 0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdownToggle = document.getElementById('adminUserDropdown');
    const overlay = document.querySelector('.nav-logo-overlay');
    const container = document.querySelector('.nav-logo-hang');
    
    if (dropdownToggle && overlay && container) {
        dropdownToggle.addEventListener('show.bs.dropdown', function () {
            overlay.classList.add('visible');
            container.classList.add('is-open');
        });
        
        dropdownToggle.addEventListener('hide.bs.dropdown', function () {
            overlay.classList.remove('visible');
            container.classList.remove('is-open');
        });
        
        // Safety: close if clicking overlay directly
        overlay.addEventListener('click', function() {
            bootstrap.Dropdown.getOrCreateInstance(dropdownToggle).hide();
        });
    }
});
</script>
