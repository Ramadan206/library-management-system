@extends('layouts.app')

@section('title', __('student.browse'))

@section('content')
<h3 class="mb-3">{{ __('student.browse') }}</h3>

<form method="GET" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
               placeholder="{{ __('ابحث بعنوان الكتاب أو المؤلف أو التصنيف') }}">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> {{ __('بحث') }}</button></div>
    @if (request('q'))
        <div class="col-auto"><a href="{{ route('student.books') }}" class="btn btn-link">{{ __('مسح') }}</a></div>
    @endif
</form>

<div class="row g-3">
    @forelse ($books as $book)
        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary flex-shrink-0"><i class="bi bi-book"></i></div>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">{{ $book->title }}</h6>
                        <div class="text-muted small">{{ $book->author }}</div>
                        @if ($book->category)
                            <span class="badge bg-secondary-subtle text-secondary-emphasis mt-1">{{ $book->category }}</span>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 gap-2">
                    @if ($book->isAvailable())
                        <span class="badge bg-success">{{ __('متاح (:qty)', ['qty' => $book->quantity]) }}</span>
                    @else
                        <span class="badge bg-danger">{{ __('غير متاح') }}</span>
                    @endif

                    @if (in_array($book->book_id, $borrowedIds))
                        <span class="badge bg-info-subtle text-info-emphasis">{{ __('student.you_have_it') }}</span>
                    @elseif (in_array($book->book_id, $pendingIds))
                        <span class="badge bg-warning-subtle text-warning-emphasis">{{ __('student.pending') }}</span>
                    @elseif ($book->isAvailable())
                        <form method="POST" action="{{ route('student.requests.store') }}" class="mb-0">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->book_id }}">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-bookmark-plus"></i> {{ __('student.request_book') }}</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card p-4 text-center text-muted">{{ __('student.no_books') }}</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $books->links() }}</div>
@endsection
