@extends('layouts.app')

@section('title', __('student.change_password'))

@section('content')
<h3 class="mb-3">{{ __('student.change_password') }}</h3>
<div class="card p-4" style="max-width: 520px">
    <form method="POST" action="{{ route('student.password.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">{{ __('student.current_password') }}</label>
            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('student.new_password') }}</label>
            <input type="password" name="password" minlength="8" class="form-control @error('password') is-invalid @enderror" required>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-4">
            <label class="form-label">{{ __('student.confirm_password') }}</label>
            <input type="password" name="password_confirmation" minlength="8" class="form-control" required>
        </div>

        <button class="btn btn-primary" type="submit">{{ __('حفظ') }}</button>
    </form>
</div>
@endsection
