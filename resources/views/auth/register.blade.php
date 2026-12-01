@extends('layouts.app')

@section('title', __('student.create_account'))
@section('fullpage', '1')

@section('content')
<div class="login-wrap">
    @include('auth._hero')

    <div class="login-panel">
        <div class="login-top">
            @include('partials.switchers', ['btn' => 'btn-outline-secondary'])
        </div>

        <div class="login-card">
            <div class="text-center d-lg-none mb-3"><i class="bi bi-person-plus fs-1 text-primary"></i></div>
            <h2 class="fw-bold mb-1">{{ __('student.create_account') }}</h2>
            <p class="text-muted mb-4">{{ __('student.register_sub') }}</p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">{{ __('student.student_code') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="number" name="student_id" min="1" value="{{ old('student_id') }}"
                               class="form-control @error('student_id') is-invalid @enderror" required autofocus>
                    </div>
                    @error('student_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('البريد الإلكتروني') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                    </div>
                    <div class="form-text">{{ __('student.email_hint') }}</div>
                    @error('email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">{{ __('كلمة المرور') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" minlength="8"
                               class="form-control @error('password') is-invalid @enderror" required>
                    </div>
                    @error('password')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">{{ __('student.confirm_password') }}</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation" minlength="8" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg w-100" type="submit">{{ __('student.create_btn') }}</button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none">{{ __('student.have_account') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
