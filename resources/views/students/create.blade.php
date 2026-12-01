@extends('layouts.app')

@section('title', __('تسجيل طالب'))

@section('content')
<h3 class="mb-3">{{ __('تسجيل طالب جديد') }}</h3>
<div class="card p-4" style="max-width: 560px">
    <form method="POST" action="{{ route('students.store') }}">
        @csrf
        @include('students._form')
        <button class="btn btn-primary" type="submit">{{ __('حفظ') }}</button>
        <a href="{{ route('students.index') }}" class="btn btn-link">{{ __('رجوع') }}</a>
    </form>
</div>
@endsection
