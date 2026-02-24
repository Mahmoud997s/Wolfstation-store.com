<footer class="footer animated fadeIn">
    <div class="container">
        <div class="row g-4 justify-content-between align-items-start">
            <!-- Column 1: Brand & Description (Right in RTL) -->
            <div class="col-lg-4 col-md-6 col-12 footer_box brand-section">
                <!-- توسيط اللوجو مع النص (Vertical Stack) -->
                <div class="d-flex justify-content-center mb-2 footer-logo-wrapper">
                    <a href="{{ url('/') }}" class="d-flex flex-column align-items-center text-decoration-none" style="gap: 5px;">
                        <!-- [تعليق عربي] إضافة التحميل الكسول لصور الفوتر (Safe Optimization) -->
                        <img class="footer-logo img-fluid" src="{{ url('homecss/img/logo.png') }}" alt="Wolf Station Logo" loading="lazy" decoding="async">
                        <img class="footer-brand-img img-fluid" src="{{ url('homecss/img/sdf.png') }}" alt="Wolf Station" loading="lazy" decoding="async">
                    </a>
                </div>
                <p class="footer-desc mb-2 text-center">{{ __('main.company_description') }}</p>

                <!-- Payment Methods -->
                <!-- [تعليق عربي] إخفاء هذه النسخة من الديسكتوب (للموبايل فقط) للحفاظ على التصميم القديم -->
                <div class="payment-wrapper mt-1 d-lg-none">
                    <ul class="payment list-unstyled d-flex flex-wrap gap-1 m-0 p-0 justify-content-center">
                        <!-- [تعليق عربي] إضافة التحميل الكسول لوسائل الدفع (Safe Optimization) -->
                        <li><img src="{{ url('homecss/img/payment_1.webp') }}" alt="Visa" class="payment-icon" loading="lazy" decoding="async"></li>
                        <li><img src="{{ url('homecss/img/payment_2.webp') }}" alt="PayPal" class="payment-icon" loading="lazy" decoding="async"></li>
                        <li><img src="{{ url('homecss/img/payment_3.webp') }}" alt="Bank" class="payment-icon" loading="lazy" decoding="async"></li>
                        <li><img src="{{ url('homecss/img/payment_4.webp') }}" alt="Apple Pay" class="payment-icon" loading="lazy" decoding="async"></li>
                        <li><img src="{{ url('homecss/img/payment_5.webp') }}" alt="MasterCard" class="payment-icon" loading="lazy" decoding="async"></li>
                        <li><img src="{{ url('homecss/img/payment_6.webp') }}" alt="Mada" class="payment-icon" loading="lazy" decoding="async"></li>
                    </ul>
                </div>
            </div>

            <!-- Column 2: Important Links (Center in RTL) -->
            <div class="col-lg-3 col-md-6 col-12 footer_box">
                <h3 class="footer-title mb-4">{{ __('main.important_links') }}</h3>
                <ul class="footer-links list-unstyled">
                    <li class="mb-2"><a href="{{ route('index') }}">{{ __('main.home') }}</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}">{{ __('main.about_us') }}</a></li>
                    <li class="mb-2"><a href="{{ route('Bloghome') }}">{{ __('main.blog') }}</a></li>
                    <li class="mb-2"><a href="{{ route('return') }}">{{ __('main.return_policy') }}</a></li>
                    <li class="mb-2"><a href="{{ route('sharekat') }}">{{ __('main.partners') }}</a></li>
                    <li class="mb-2"><a href="{{ route('contact_us') }}">{{ __('main.contact_us') }}</a></li>
                </ul>
            </div>

            <!-- Column 3: Contact & Social (Left in RTL) -->
            <div class="col-lg-4 col-md-12 col-12 footer_box contact-section">
                <h3 class="footer-title mb-4">{{ __('main.contact_us') }}</h3>
                @foreach (($homes ?? []) as $home)
                    <ul class="contact-details list-unstyled mb-4">
                        <li class="mb-3">
                            <i class="fa-solid fa-phone-volume icon-gold"></i>
                            <a href="tel:{{ $home->phone }}">{{ $home->phone }}</a>
                        </li>
                        <li class="mb-3">
                            <i class="fa-solid fa-envelope-open-text icon-gold"></i>
                            <span>{{ $home->email }}</span>
                        </li>
                        <li class="mb-3 align-items-start">
                            <i class="fa-solid fa-map-location-dot icon-gold"></i>
                            <span>{{ $home->adress }}</span>
                        </li>
                    </ul>

                    {{-- جلب بيانات السوشيال ميديا للغة الإنجليزية (id=2) لتوحيد الروابط --}}
                    @php
                        $home_en = \App\Models\Home::where('language_id', 2)->first();
                    @endphp
                    <!-- [تعليق عربي] إخفاء هذه النسخة من الديسكتوب (للموبايل فقط) للحفاظ على التصميم القديم -->
                    <div class="social-links-wrapper d-flex flex-wrap gap-2 mt-3 d-lg-none">
                        @if($home_en && $home_en->linkedin) <a class="sochial-icon-btn" href="{{ $home_en->linkedin }}"><i class="fa-brands fa-linkedin-in"></i></a> @endif
                        @if($home_en && $home_en->instagram) <a class="sochial-icon-btn" href="{{ $home_en->instagram }}"><i class="fa-brands fa-instagram"></i></a> @endif
                        @if($home_en && $home_en->facebook) <a class="sochial-icon-btn" href="{{ $home_en->facebook }}"><i class="fa-brands fa-facebook-f"></i></a> @endif
                        @if($home_en && $home_en->pinterest) <a class="sochial-icon-btn" href="{{ $home_en->pinterest }}"><i class="fa-brands fa-pinterest"></i></a> @endif
                        @if($home_en && $home_en->youtube) <a class="sochial-icon-btn" href="{{ $home_en->youtube }}"><i class="fa-brands fa-youtube"></i></a> @endif
                        <a class="sochial-icon-btn" href="https://api.whatsapp.com/send?phone={{ $home_id->phone }}"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- [تعليق عربي] بداية المنطقة السفلية المخصصة للديسكتوب فقط (Center-Bottom Area) -->
        <div class="row d-none d-lg-flex flex-column align-items-center mt-5 mb-2">
            <!-- Social Icons (Desktop) -->
            <div class="social-links-wrapper-desktop d-flex flex-wrap gap-3 mb-4 justify-content-center">
                @if($home_en && $home_en->linkedin) <a class="sochial-icon-btn" href="{{ $home_en->linkedin }}"><i class="fa-brands fa-linkedin-in"></i></a> @endif
                @if($home_en && $home_en->instagram) <a class="sochial-icon-btn" href="{{ $home_en->instagram }}"><i class="fa-brands fa-instagram"></i></a> @endif
                @if($home_en && $home_en->facebook) <a class="sochial-icon-btn" href="{{ $home_en->facebook }}"><i class="fa-brands fa-facebook-f"></i></a> @endif
                @if($home_en && $home_en->pinterest) <a class="sochial-icon-btn" href="{{ $home_en->pinterest }}"><i class="fa-brands fa-pinterest"></i></a> @endif
                @if($home_en && $home_en->youtube) <a class="sochial-icon-btn" href="{{ $home_en->youtube }}"><i class="fa-brands fa-youtube"></i></a> @endif
                <a class="sochial-icon-btn" href="https://api.whatsapp.com/send?phone={{ $home_id->phone ?? '' }}"><i class="fa-brands fa-whatsapp"></i></a>
            </div>

            <!-- Payment Icons (Desktop) -->
            <div class="payment-wrapper-desktop">
                <ul class="payment list-unstyled d-flex flex-wrap gap-2 m-0 p-0 justify-content-center">
                    <!-- [تعليق عربي] إضافة التحميل الكسول لوسائل الدفع (Safe Optimization) -->
                    <li><img src="{{ url('homecss/img/payment_1.webp') }}" alt="Visa" class="payment-icon" loading="lazy" decoding="async"></li>
                    <li><img src="{{ url('homecss/img/payment_2.webp') }}" alt="PayPal" class="payment-icon" loading="lazy" decoding="async"></li>
                    <li><img src="{{ url('homecss/img/payment_3.webp') }}" alt="Bank" class="payment-icon" loading="lazy" decoding="async"></li>
                    <li><img src="{{ url('homecss/img/payment_4.webp') }}" alt="Apple Pay" class="payment-icon" loading="lazy" decoding="async"></li>
                    <li><img src="{{ url('homecss/img/payment_5.webp') }}" alt="MasterCard" class="payment-icon" loading="lazy" decoding="async"></li>
                    <li><img src="{{ url('homecss/img/payment_6.webp') }}" alt="Mada" class="payment-icon" loading="lazy" decoding="async"></li>
                </ul>
            </div>
        </div>
        <!-- [تعليق عربي] نهاية المنطقة السفلية المتمركزة للديسكتوب -->

        <!-- Copyright Section -->
        <div class="footer-bottom mt-4 pt-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-end mb-3 mb-md-0">
                    <p class="copyright-text mb-0">© {{ __('main.rights_reserved') }} <span class="gold-text">Wolfs Station</span></p>
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <div class="footer-legal-links">
                        <span class="text-white-50" style="font-size: 12px; letter-spacing: 1px;">PREMIUM QUALITY & SERVICE</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
<div class="WahtsApp">
    <a href="https://api.whatsapp.com/send?phone={{ $home_id->phone }}">
        <i class="fa-brands fa-whatsapp"></i>
    </a>
</div>