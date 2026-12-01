@extends('layouts.app')

@section('title', __('الكتب والبحث'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('الكتب والبحث') }}</h3>
    <a href="{{ route('books.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> {{ __('إضافة كتاب') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ابحث بعنوان الكتاب أو المؤلف أو التصنيف') }}">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> {{ __('بحث') }}</button></div>
    @if (request('q'))
        <div class="col-auto"><a href="{{ route('books.index') }}" class="btn btn-link">{{ __('مسح') }}</a></div>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>{{ __('العنوان') }}</th><th>{{ __('المؤلف') }}</th><th>{{ __('التصنيف') }}</th><th>{{ __('الحالة') }}</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->category }}</td>
                        <td>
                            @if ($book->isAvailable())
                                <span class="badge bg-success">{{ __('متاح (:qty)', ['qty' => $book->quantity]) }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('غير متاح') }}</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-secondary">{{ __('تعديل') }}</a>
                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="d-inline"
                                  onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الكتاب؟') }}')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('حذف') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('لا توجد كتب مطابقة.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $books->links() }}</div>
@endsection
