@extends('layouts.home')
@section('styles')
<style>
    .contact-page-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at center, #1a1a1a 0%, #000 100%);
        padding: 50px 15px;
        position: relative;
        overflow: hidden;
    }

    /* Abstract background elements for extra elegance */
    .contact-page-wrapper::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(212, 175, 55, 0.1);
        filter: blur(100px);
        top: -100px;
        left: -100px;
        border-radius: 50%;
    }

    .contact-page-wrapper::after {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        background: rgba(212, 175, 55, 0.05);
        filter: blur(120px);
        bottom: -150px;
        right: -100px;
        border-radius: 50%;
    }

    .glass-contact-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 25px;
        padding: 40px;
        width: 100%;
        max-width: 550px;
        z-index: 10;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
    }

    .contact-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .contact-logo {
        max-width: 100px;
        margin-bottom: 15px;
        filter: drop-shadow(0 0 15px rgba(212, 175, 55, 0.3));
    }

    .contact-header h1 {
        color: #d4af37;
        font-size: 28px;
        font-weight: 800;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .glass-input-group {
        margin-bottom: 20px;
    }

    .glass-input-group label {
        display: block;
        color: #d4af37;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 14px;
        padding-right: 5px;
    }

    .form-control-glass {
        background: rgba(255, 255, 255, 0.07) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #fff !important;
        border-radius: 12px !important;
        padding: 12px 18px !important;
        transition: all 0.3s ease !important;
    }

    .form-control-glass:focus {
        border-color: #d4af37 !important;
        background: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.2) !important;
        outline: none;
    }

    .form-control-glass::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .btn-send-gold {
        background: linear-gradient(45deg, #d4af37, #f2d06b);
        color: #000 !important;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 800;
        width: 100%;
        font-size: 16px;
        margin-top: 10px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-send-gold:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.5);
        color: #000 !important;
    }

    .quick-contact-info {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 30px;
    }

    .info-box {
        text-align: center;
        flex: 1;
        min-width: 120px;
    }

    .info-box i {
        color: #d4af37;
        font-size: 22px;
        margin-bottom: 10px;
        display: block;
    }

    .info-box span, .info-box a {
        color: #ccc;
        font-size: 12px;
        text-decoration: none;
        display: block;
    }

    .social-links {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-top: 25px;
        padding: 0;
        list-style: none;
    }

    .social-links a {
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-links a:hover {
        background: #d4af37;
        color: #000;
        transform: scale(1.1);
        border-color: #d4af37;
    }

    #popup {
        z-index: 9999;
    }

    @media (max-width: 576px) {
        .glass-contact-card {
            padding: 25px 20px;
        }
        .contact-header h1 {
            font-size: 22px;
        }
    }
</style>
@endsection

@section('content')

<div class="contact-page-wrapper" dir="rtl">
    <div class="glass-contact-card">
        <div class="contact-header">
            <img src="{{ asset('homecss/img/logo.png') }}" onerror="this.src='/img/logo.png'" alt="Logo" class="contact-logo">
            <h1>تواصل معنا</h1>
        </div>

        <form action="{{route('massage.store')}}" method="post">
            @csrf
            <div class="glass-input-group">
                <input type="text" name="name" class="form-control form-control-glass" placeholder="الاسـم الكامل" required>
            </div>

            <div class="row">
                <div class="col-md-6 glass-input-group">
                    <input type="number" name="phone" class="form-control form-control-glass" placeholder="رقم الهاتف" required>
                </div>
                <div class="col-md-6 glass-input-group">
                    <input type="email" name="email" class="form-control form-control-glass" placeholder="البريد الإلكتروني" required>
                </div>
            </div>

            <div class="glass-input-group">
                <textarea name="massage" class="form-control form-control-glass" rows="4" placeholder="اكتب رسالتك هنا..." required></textarea>
            </div>

            <button type="submit" class="btn btn-send-gold">أرسل الآن</button>
        </form>

        @foreach($homes as $home)
        <div class="quick-contact-info">
            <div class="info-box">
                <i class="fa-solid fa-location-dot"></i>
                <span>{{ $home->adress }}</span>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-phone-volume"></i>
                <a href="tel:{{ $home->phone }}">{{ $home->phone }}</a>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-envelope-open-text"></i>
                <span>{{ $home->email }}</span>
            </div>
        </div>

        <ul class="social-links">
            @if($home->facebook) <li> <a href="{{ $home->facebook }}"><i class="fa-brands fa-facebook-f"></i></a> </li> @endif
            @if($home->twitter) <li> <a href="{{ $home->twitter }}"><i class="fa-brands fa-twitter"></i></a> </li> @endif
            @if($home->instagram) <li> <a href="{{ $home->instagram }}"><i class="fa-brands fa-instagram"></i></a> </li> @endif
            @if($home->linkedin) <li> <a href="{{ $home->linkedin }}"><i class="fa-brands fa-linkedin"></i></a> </li> @endif
            @if($home->youtube) <li> <a href="{{ $home->youtube }}"><i class="fa-brands fa-youtube"></i></a> </li> @endif
        </ul>
        @endforeach
    </div>
</div>

<div id="popup">
    <button class="btn btn-dark" id="out" style="color:white!important;  background-color: rgb(245, 107, 107);border:none">
        <i class="fa-solid fa-x"></i>
    </button>
    <span id="popupMessage"></span>
</div>
@endsection
