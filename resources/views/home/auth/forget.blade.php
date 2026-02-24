@extends('layouts.home_auth')
@section('title', __('auth.forgot_password'))
@section('content')
    <div class="container-fluid">
        <div class="row min-vh-100">
            <div class="col-lg-6 d-none d-lg-block p-0">
                <div class="auth-side-image"
                    style="
                                --bg-image-url: url('{{ url('homecss/img/wolf.gif') }}');
                                background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                                            url('{{ url('homecss/img/wolf.gif') }}');
                                background-size: cover;
                                background-position: center;
                                height: 100%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                padding: 2rem;
                            ">
                    <div class="dark-mode-toggle-container">
                        <button id="darkModeToggle" class="btn btn-outline-light dark-mode-toggle">
                            <i class="fas fa-moon"></i>
                        </button>
                    </div>

                    <div class="text-center">
                        <h2 class="mb-4">{{ config('app.name', 'Wolfs Station') }}</h2>
                        <p class="lead">{{ __('main.company_description') }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 400px;">
                    <div class="text-center mb-4">
                        <img src="{{ url('homecss/img/logo.png') }}" alt="Logo" style="height: 80px; width: 80px;"
                            class="mb-3">
                        <h3 class="text-dark">{{ __('auth.forgot_password') }}</h3>
                        <p class="text-muted">{{ __('auth.forgot_password_description') }}</p>
                    </div>

                    <div id="alertMessage" class="alert alert-danger d-none mb-3"></div>
                    <div id="successMessage" class="alert alert-success d-none mb-3"></div>
                    {{-- {{ route('user.forget_password.post') }} --}}
                    <form id="forgetPasswordForm" action="" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('auth.email') }}</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                name="email" value="{{ old('email') }}" required autofocus
                                placeholder="{{ __('auth.email_placeholder') }}">
                            <div class="invalid-feedback" id="email_error">
                                @error('email')
                                    {{ $message }}
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                {{ __('auth.forgot_password_hint') }}
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-3" id="forgetBtn">
                            <span id="forgetText">{{ __('auth.send_reset_link') }}</span>
                            <span id="forgetSpinner" class="spinner-border spinner-border-sm d-none ms-2"></span>
                        </button>

                        <div class="text-center">
                            <p class="text-muted mb-0">
                                {{ __('auth.remember_password') }}
                                <a href="{{ route('user.login') }}" class="text-decoration-none">
                                    {{ __('main.login') }}
                                </a>
                            </p>
                            <a href="{{ url('/') }}" class="text-decoration-none small text-muted">
                                <i class="fas fa-arrow-left me-1"></i>
                                {{ __('main.back_to_home') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/Main/auth/forget_password.js') }}"></script>
@endsection
