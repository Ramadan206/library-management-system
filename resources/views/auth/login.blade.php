@extends('layouts.app')

@section('title', __('تسجيل الدخول'))
@section('fullpage', '1')

@section('content')
<div class="login-wrap">
    @include('auth._hero')

    <div class="login-panel">
        <div class="login-top">
            @include('partials.switchers', ['btn' => 'btn-outline-secondary'])
        </div>

        <div class="login-card">
            <div class="text-center d-lg-none mb-3"><i class="bi bi-book-half fs-1 text-primary"></i></div>
            <h2 class="fw-bold mb-1">{{ __('ui.welcome') }}</h2>
            <p class="text-muted mb-4">{{ __('ui.signin_sub') }}</p>

            <form method="POST" action="{{ route('login.attempt') }}" id="loginForm">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('البريد الإلكتروني') }}</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                    </div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('كلمة المرور') }}</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePass"
                                aria-label="{{ __('ui.show_password') }}" title="{{ __('ui.show_password') }}">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">{{ __('تذكرني') }}</label>
                </div>

                <button class="btn btn-primary btn-lg w-100" type="submit" id="loginBtn">
                    <span class="spinner-border spinner-border-sm d-none" id="loginSpinner"></span>
                    <span>{{ __('دخول') }}</span>
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('register') }}" class="text-decoration-none">{{ __('student.no_account') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var pass = document.getElementById('password');
        var toggle = document.getElementById('togglePass');
        toggle.addEventListener('click', function () {
            var show = pass.type === 'password';
            pass.type = show ? 'text' : 'password';
            toggle.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });

        document.getElementById('loginForm').addEventListener('submit', function () {
            document.getElementById('loginBtn').classList.add('disabled');
            document.getElementById('loginSpinner').classList.remove('d-none');
        });
    })();
</script>
@endpush
