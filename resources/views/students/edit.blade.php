@extends('layouts.app')

@section('title', __('تعديل طالب'))

@section('content')
<h3 class="mb-3">{{ __('تعديل بيانات الطالب') }}</h3>
<div class="card p-4" style="max-width: 560px">
    <form method="POST" action="{{ route('students.update', $student) }}">
        @csrf
        @method('PUT')
        @include('students._form')
        <button class="btn btn-primary" type="submit">{{ __('حفظ التعديلات') }}</button>
        <a href="{{ route('students.index') }}" class="btn btn-link">{{ __('رجوع') }}</a>
    </form>
</div>
@endsection
