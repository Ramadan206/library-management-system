@extends('layouts.app')

@section('title', __('إضافة كتاب'))

@section('content')
<h3 class="mb-3">{{ __('إضافة كتاب جديد') }}</h3>
<div class="card p-4" style="max-width: 560px">
    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        @include('books._form')
        <button class="btn btn-primary" type="submit">{{ __('حفظ') }}</button>
        <a href="{{ route('books.index') }}" class="btn btn-link">{{ __('رجوع') }}</a>
    </form>
</div>
@endsection
