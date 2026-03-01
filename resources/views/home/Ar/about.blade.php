@extends('layouts.home')

@section('styles')
<style>
    .about-page-wrapper {
        min-height: 100vh;
        background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
        padding: 60px 15px;
        position: relative;
        overflow: hidden;
        color: #fff;
    }

    /* Abstract background abstract elements */
    .about-page-wrapper::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: rgba(212, 175, 55, 0.08); /* gold blur */
        filter: blur(120px);
        top: -100px;
        left: -100px;
        border-radius: 50%;
        z-index: 0;
    }

    .about-page-wrapper::after {
        content: '';
        position: absolute;
        width: 500px;
        height: 500px;
        background: rgba(212, 175, 55, 0.05); /* gold blur */
        filter: blur(150px);
        bottom: -150px;
        right: -100px;
        border-radius: 50%;
        z-index: 0;
    }

    .glass-container {
        position: relative;
        z-index: 10;
        max-width: 1200px;
        margin: 0 auto;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 40px;
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        border-color: rgba(212, 175, 55, 0.3);
    }

    .section-title {
        color: #d4af37;
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 15px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        text-align: center;
    }

    .section-subtitle {
        color: rgba(255, 255, 255, 0.6);
        text-align: center;
        margin-bottom: 40px;
        font-size: 16px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Video Section */
    .video-container {
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(212, 175, 55, 0.2);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        background: #000;
        height: 100%;
        display: flex;
        align-items: center;
    }

    .video-container video {
        width: 100%;
        display: block;
    }

    .about-text-content h3 {
        color: #fff;
        font-size: 26px;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .about-text-content p {
        line-height: 1.8;
        color: rgba(255, 255, 255, 0.8);
        font-size: 16px;
        margin-bottom: 15px;
    }

    .about-list {
        list-style: none;
        padding: 0;
        margin-top: 25px;
    }

    .about-list li {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
        font-size: 16px;
        color: #eee;
    }

    .about-list li i {
        color: #d4af37;
        margin-left: 15px;
        margin-top: 5px;
        font-size: 18px;
    }

    /* Team Section */
    .team-member {
        text-align: center;
        padding: 20px 10px;
    }

    .team-img-wrapper {
        width: 130px;
        height: 130px;
        margin: 0 auto 20px;
        border-radius: 50%;
        padding: 5px;
        border: 2px dashed rgba(212, 175, 55, 0.3);
        transition: all 0.4s ease;
    }

    .team-member:hover .team-img-wrapper {
        border-style: solid;
        border-color: #d4af37;
        transform: rotate(5deg) scale(1.05);
    }

    .team-img-wrapper img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .team-member h3 {
        color: #d4af37;
        font-size: 20px;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .team-member p {
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
        line-height: 1.6;
    }

    /* Vision Image */
    .vision-image {
        width: 100%;
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
    }

    /* Features Section */
    .features-row {
        margin-top: 50px;
    }

    .feature-box {
        text-align: center;
        padding: 30px 20px;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,0.05);
        height: 100%;
        transition: all 0.3s ease;
    }

    .feature-box:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: rgba(212, 175, 55, 0.2);
    }

    .feature-icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: rgba(212, 175, 55, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .feature-icon-wrapper img {
        width: 45px;
        height: 45px;
        object-fit: contain;
    }

    .feature-box h3 {
        color: #fff;
        font-size: 20px;
        margin-bottom: 0;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="about-page-wrapper" dir="rtl">
    <div class="glass-container">
        
        <!-- Section 1: About Us -->
        <div class="glass-card">
            <h2 class="section-title">من نحن</h2>
            <p class="section-subtitle">نسعى لأن نصبح الوجهة المفضلة للتسوق عبر الإنترنت لعملائنا، من خلال الابتكار والجودة.</p>
            
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="video-container">
                        <video controls src="{{ asset('video/VID-20240122-WA0001.mp4') }}"></video>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="about-text-content ps-lg-4">
                        <h3>مرحبًا بك في صفحة "حولنا" لـ Wolf Station!</h3>
                        <p>نحن Wolf Station، متجر إلكتروني يوفر لك تجربة تسوق استثنائية عبر الإنترنت. نحن نسعى جاهدين لتلبية احتياجاتك وتوفير منتجات عالية الجودة بأسعار تنافسية.</p>
                        <p>تتميز منصتنا بسهولة الاستخدام وتنوع المنتجات لضمان تجربة شرائية لا مثيل لها تلبي كافة متطلباتك اليومية.</p>
                        
                        <ul class="about-list">
                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                <span>توصيل سريع وموثوق به للطلبات إلى باب منزلك.</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                <span>خدمة عملاء مميزة متواجدة للرد على استفساراتكم.</span>
                            </li>
                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                <span>منتجات أصلية ومضمونة بأفضل جودة وسعر.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Team -->
        <div class="glass-card">
            <h2 class="section-title">فريقنا</h2>
            <p class="section-subtitle">تعرف على الفريق المتميز الذي يقف خلف نجاح Wolf Station ويشرف على تقديم أفضل الخدمات.</p>
            
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="team-img-wrapper">
                            <img src="{{ asset('img/user.webp') }}" onerror="this.src='{{ asset('homecss/img/logo.png') }}'" alt="Team Member">
                        </div>
                        <h3>أحمد محمد</h3>
                        <p>المؤسس والمدير التنفيذي لمتجر Wolf Station.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="team-img-wrapper">
                            <img src="{{ asset('img/user.webp') }}" onerror="this.src='{{ asset('homecss/img/logo.png') }}'" alt="Team Member">
                        </div>
                        <h3>محمود حسن</h3>
                        <p>مدير التسويق والعلاقات العامة.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="team-img-wrapper">
                            <img src="{{ asset('img/user.webp') }}" onerror="this.src='{{ asset('homecss/img/logo.png') }}'" alt="Team Member">
                        </div>
                        <h3>خالد عبد الله</h3>
                        <p>خبير تطوير الويب والتقنيات.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="team-member">
                        <div class="team-img-wrapper">
                            <img src="{{ asset('img/user.webp') }}" onerror="this.src='{{ asset('homecss/img/logo.png') }}'" alt="Team Member">
                        </div>
                        <h3>عمر مصطفى</h3>
                        <p>مدير خدمة العملاء والدعم الفني.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Vision -->
        <div class="glass-card">
            <h2 class="section-title">رؤيتنا</h2>
            <p class="section-subtitle">نطمح إلى بناء مجتمع تسوق رقمي يوفر السهولة والأمان والموثوقية.</p>

            <div class="row align-items-center flex-lg-row-reverse">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ asset('img/catt_1.webp') }}" onerror="this.src='{{ asset('homecss/img/s6.jpg') }}'" alt="Our Vision" class="vision-image">
                </div>
                <div class="col-lg-6">
                    <div class="about-text-content pe-lg-4">
                        <h3>نتطلع للمستقبل بخطى ثابتة!</h3>
                        <p>في Wolf Station، نرى المستقبل في التجارة الإلكترونية التي لا تقتصر فقط على بيع المنتجات بل تتجاوز ذلك إلى خلق تجربة مستخدم متكاملة وممتعة.</p>
                        <p>سنواصل إضافة المزيد من المزايا الحصرية والمنتجات النوعية لضمان بقائنا في الصدارة وتلبية تطلعاتكم دائماً.</p>
                        <p>شكراً لثقتكم المستمرة بنا، ونتمنى لكم تسوقاً ممتعاً في موقعنا.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4: Features -->
        <div class="row features-row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <img src="{{ asset('img/customer-experience.gif') }}" onerror="this.src='{{ asset('homecss/img/cross.png') }}'" alt="Experience">
                    </div>
                    <h3>خبرة تسوق ممتعة</h3>
                </div>
            </div>
    
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <img src="{{ asset('img/24-hours-support.gif') }}" onerror="this.src='{{ asset('homecss/img/circle.png') }}'" alt="Support">
                    </div>
                    <h3>خدمة عملاء 24 ساعة</h3>
                </div>
            </div>
    
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="feature-box">
                    <div class="feature-icon-wrapper">
                        <img src="{{ asset('img/dollar.gif') }}" onerror="this.src='{{ asset('homecss/img/square.png') }}'" alt="Prices">
                    </div>
                    <h3>أفضل الأسعار المميزة</h3>
                </div>
            </div>
        </div>

    </div>
</div>

<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important; background-color: rgb(245, 107, 107); border:none">
        <i class="fa-solid fa-x"></i>
    </button>
    <span id="popupMessage"></span>
</div>

@endsection