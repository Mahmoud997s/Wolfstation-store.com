@extends('home.Ar.app')

@section('title', 'اختيار طريقة الشراء - Wolf Station')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card bg-dark text-white border-warning shadow-lg"
                    style="border: 2px solid #d4af37; border-radius: 15px;">
                    <div class="card-header text-center border-warning"
                        style="background-color: #1a1a1a; border-bottom: 1px solid #d4af37;">
                        <img src="{{ asset('wolfstation_logo_resized.png') }}" class="img-fluid mb-3"
                            style="max-height: 80px;" alt="Wolf Station">
                        <h3 class="mb-0" style="color: #d4af37; font-family: 'Cairo', sans-serif;">مرحباً بك في Wolf Station
                        </h3>
                    </div>
                    <div class="card-body p-5 text-center">
                        <h5 class="card-title mb-4" style="color: #fff;">كيف تود إتمام عملية الشراء؟</h5>
                        <p class="card-text text-muted mb-5">يمكنك تسجيل الدخول لحفظ طلبك ومتابعته لاحقاً، أو الإكمال كضيف
                            بسرعة.</p>

                        <div class="d-grid gap-3">
                            <a href="{{ route('user.login') }}" class="btn btn-outline-warning btn-lg py-3"
                                style="border: 2px solid #d4af37; color: #d4af37; font-weight: bold; transition: all 0.3s;">
                                <i class="fas fa-sign-in-alt me-2"></i> تسجيل الدخول / إنشاء حساب
                            </a>

                            <div class="position-relative my-2">
                                <hr class="bg-secondary">
                                <span
                                    class="position-absolute top-50 start-50 translate-middle px-3 bg-dark text-muted">أو</span>
                            </div>

                            <a href="{{ route('guest_continue') }}" class="btn btn-warning btn-lg py-3"
                                style="background: linear-gradient(45deg, #d4af37, #b8860b); border: none; font-weight: bold; color: #000;">
                                <i class="fas fa-user-secret me-2"></i> إكمال كزائر (Guest)
                            </a>
                        </div>
                    </div>
                    <div class="card-footer text-muted text-center py-3"
                        style="background-color: #1a1a1a; border-top: 1px solid #d4af37;">
                        <small>جميع الحقوق محفوظة © {{ date('Y') }} Wolf Station</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom hover effects */
        .btn-outline-warning:hover {
            background-color: #d4af37;
            color: #000 !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
        }

        .btn-warning:hover {
            background: linear-gradient(45deg, #ffd700, #d4af37);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.5);
        }
    </style>
@endsection