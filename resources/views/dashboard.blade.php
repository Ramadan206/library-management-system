@extends('layouts.app')

@section('title', __('لوحة التحكم'))

@section('content')
@php
    $cards = [
        ['label' => 'عدد الكتب', 'value' => $booksCount, 'icon' => 'bi-journal-bookmark-fill', 'color' => 'primary', 'url' => route('books.index')],
        ['label' => 'عدد الطلاب', 'value' => $studentsCount, 'icon' => 'bi-people-fill', 'color' => 'success', 'url' => route('students.index')],
        ['label' => 'كتب مستعارة حالياً', 'value' => $activeLoans, 'icon' => 'bi-box-arrow-right', 'color' => 'warning', 'url' => route('loans.index', ['status' => 'borrowed'])],
        ['label' => 'كتب متأخرة', 'value' => $overdueLoans, 'icon' => 'bi-exclamation-triangle-fill', 'color' => 'danger', 'url' => route('loans.index', ['status' => 'overdue'])],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="mb-1">{{ __('لوحة التحكم') }}</h3>
        <div class="text-muted">{{ __('ui.greeting', ['name' => auth()->user()->name]) }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('loans.create') }}" class="btn btn-primary"><i class="bi bi-box-arrow-right"></i> {{ __('استعارة كتاب') }}</a>
        <a href="{{ route('books.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> {{ __('إضافة كتاب') }}</a>
        <a href="{{ route('students.create') }}" class="btn btn-outline-primary"><i class="bi bi-person-plus"></i> {{ __('تسجيل طالب') }}</a>
    </div>
</div>

<div class="row g-3 mb-4">
    @foreach ($cards as $c)
        <div class="col-6 col-lg-3">
            <a href="{{ $c['url'] }}" class="text-decoration-none">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small mb-1">{{ __($c['label']) }}</div>
                            <div class="stat-number text-{{ $c['color'] }} count-up" data-target="{{ $c['value'] }}">0</div>
                        </div>
                        <div class="stat-icon bg-{{ $c['color'] }}-subtle text-{{ $c['color'] }}">
                            <i class="bi {{ $c['icon'] }}"></i>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header bg-body-tertiary fw-bold">{{ __('آخر عمليات الاستعارة') }}</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('الطالب') }}</th><th>{{ __('الكتاب') }}</th><th>{{ __('تاريخ الاستعارة') }}</th>
                    <th>{{ __('تاريخ الإرجاع المتوقع') }}</th><th>{{ __('الحالة') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($latestLoans as $loan)
                    <tr>
                        <td><span class="avatar">{{ mb_substr($loan->student->name, 0, 1) }}</span>{{ $loan->student->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->borrow_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                        <td>
                            @if ($loan->status === 'Returned')
                                <span class="badge bg-success">{{ __('تم الإرجاع') }}</span>
                            @elseif ($loan->late_days > 0)
                                <span class="badge bg-danger">{{ __('متأخر :days يوم', ['days' => $loan->late_days]) }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ __('مستعار') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('لا توجد عمليات استعارة بعد.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
