@extends('layouts.home')

@section('styles')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.1);
        --gold-glow: rgba(212, 175, 55, 0.3);
    }

    .contact-hero {
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
        position: relative;
    }

    .contact-glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 40px;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        position: relative;
        z-index: 2;
    }

    .contact-header-section {
        text-align: center;
        margin-bottom: 40px;
    }

    .contact-brand-logo {
        width: 120px;
        margin-bottom: 20px;
        filter: drop-shadow(0 0 10px var(--gold-glow));
    }

    .contact-header-section h1 {
        color: #d4af37;
        font-weight: 800;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .form-floating > .form-control-glass {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        color: #fff;
        border-radius: 12px;
        padding: 15px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-control-glass:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: #d4af37;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.15);
        color: #fff;
    }

    .btn-pro-gold {
        background: linear-gradient(135deg, #d4af37 0%, #f1c40f 100%);
        color: #000;
        border: none;
        border-radius: 12px;
        padding: 16px;
        font-weight: 700;
        font-size: 18px;
        width: 100%;
        margin-top: 20px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-pro-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        background: linear-gradient(135deg, #f1c40f 0%, #d4af37 100%);
    }

    .contact-footer-info {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px dashed var(--glass-border);
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .info-card {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 20px 10px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none !important;
    }

    .info-card:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: #d4af37;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(212, 175, 55, 0.1);
    }

    .info-card i {
        background: linear-gradient(135deg, #d4af37 0%, #f1c40f 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-size: 24px;
        margin-bottom: 12px;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
    }

    .info-card p {
        font-size: 13px;
        color: #e0e0e0;
        margin: 0;
        text-align: center;
        font-weight: 500;
        word-break: break-all;
    }

    .info-card span {
        font-size: 11px;
        color: #777;
        margin-top: 5px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    @media (max-width: 576px) {
        .contact-footer-info {
            grid-template-columns: 1fr;
            gap: 15px;
        }
    }
</style>
@endsection

@section('content')
<div class="contact-hero">
    <div class="contact-glass-card">
        <div class="contact-header-section">
            <img src="{{ asset('homecss/img/logo.png') }}" onerror="this.src='/img/logo.png'" class="contact-brand-logo" alt="Wolf Station Logo">
            <h1>{{ __('contact.page_title') }}</h1>
        </div>

        <form action="{{ route('massage.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="text" name="name" class="form-control form-control-glass" placeholder="{{ __('contact.contact_form.name_placeholder') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <input type="number" name="phone" class="form-control form-control-glass" placeholder="{{ __('contact.contact_form.phone_placeholder') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="email" name="email" class="form-control form-control-glass" placeholder="{{ __('contact.contact_form.email_placeholder') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <textarea name="massage" class="form-control form-control-glass" rows="4" placeholder="{{ __('contact.contact_form.message_placeholder') }}" required></textarea>
            </div>

            <button type="submit" class="btn btn-pro-gold">{{ __('contact.contact_form.submit_button') }}</button>
        </form>

        @foreach ($homes as $home)
        <div class="contact-footer-info">
            <div class="info-card">
                <i class="fa-solid fa-map-location-dot"></i>
                <p>{{ $home->adress }}</p>
                <span>{{ __('العنوان') }}</span>
            </div>
            <a href="tel:{{ $home->phone }}" class="info-card">
                <i class="fa-solid fa-headset"></i>
                <p>{{ $home->phone }}</p>
                <span>{{ __('اتصل بنا') }}</span>
            </a>
            <div class="info-card">
                <i class="fa-solid fa-envelope-open-text"></i>
                <p>{{ $home->email }}</p>
                <span>{{ __('البريد الإلكتروني') }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div id="popup">
    <button class="btn btn-dark" id="out"
        style="color:white!important;  background-color: rgb(245, 107, 107);border:none">
        <i class="fa-solid fa-x"></i>
    </button>
    <span id="popupMessage"></span>
</div>
@endsection
