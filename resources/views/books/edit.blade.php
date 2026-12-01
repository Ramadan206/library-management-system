@extends('layouts.app')

@section('title', __('تعديل كتاب'))

@section('content')
<h3 class="mb-3">{{ __('تعديل بيانات الكتاب') }}</h3>
<div class="card p-4" style="max-width: 560px">
    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books._form')
        <button class="btn btn-primary" type="submit">{{ __('حفظ التعديلات') }}</button>
        <a href="{{ route('books.index') }}" class="btn btn-link">{{ __('رجوع') }}</a>
    </form>
</div>
@endsection
