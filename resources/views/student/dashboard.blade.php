@extends('layouts.app')

@section('title', __('student.dashboard'))

@section('content')
@php
    $cards = [
        ['label' => __('student.borrowed_now'), 'value' => $borrowedCount, 'icon' => 'bi-journal-bookmark-fill', 'color' => 'primary', 'url' => route('student.loans')],
        ['label' => __('student.overdue'), 'value' => $overdueCount, 'icon' => 'bi-exclamation-triangle-fill', 'color' => 'danger', 'url' => route('student.loans')],
        ['label' => __('student.returned_total'), 'value' => $returnedCount, 'icon' => 'bi-check2-circle', 'color' => 'success', 'url' => route('student.loans')],
        ['label' => __('student.pending_requests'), 'value' => $pendingCount, 'icon' => 'bi-hourglass-split', 'color' => 'warning', 'url' => route('student.requests')],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="mb-1">{{ __('student.hello', ['name' => $student->name]) }}</h3>
        <div class="text-muted">{{ __('student.student_code') }}: {{ $student->student_id }}</div>
    </div>
    <a href="{{ route('student.books') }}" class="btn btn-primary"><i class="bi bi-search"></i> {{ __('student.browse') }}</a>
</div>

<div class="row g-3 mb-4">
    @foreach ($cards as $c)
        <div class="col-6 col-lg-3">
            <a href="{{ $c['url'] }}" class="text-decoration-none">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted small mb-1">{{ $c['label'] }}</div>
                            <div class="stat-number text-{{ $c['color'] }} count-up" data-target="{{ $c['value'] }}">0</div>
                        </div>
                        <div class="stat-icon bg-{{ $c['color'] }}-subtle text-{{ $c['color'] }}"><i class="bi {{ $c['icon'] }}"></i></div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<h5 class="fw-bold mb-3">{{ __('student.current_loans') }}</h5>
<div class="row g-3">
    @forelse ($current as $loan)
        @php
            $left = $loan->days_left;
            $total = \App\Models\Loan::LOAN_DAYS;
            $pct = max(0, min(100, round(($total - $left) / $total * 100)));
            $color = $left < 0 ? 'danger' : ($left <= 3 ? 'warning' : 'success');
            $label = $left < 0
                ? __('student.late_by', ['days' => abs($left)])
                : ($left === 0 ? __('student.due_today') : __('student.days_left', ['days' => $left]));
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <h6 class="fw-bold mb-1">{{ $loan->book->title }}</h6>
                        <div class="text-muted small">{{ $loan->book->author }}</div>
                    </div>
                    <span class="badge bg-{{ $color }} {{ $color === 'warning' ? 'text-dark' : '' }}">{{ $label }}</span>
                </div>
                <div class="progress mb-2" style="height: 8px">
                    <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                </div>
                <div class="text-muted small">{{ __('student.due_on', ['date' => $loan->due_date->format('Y-m-d')]) }}</div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-4 text-center text-muted">{{ __('student.no_current') }}</div>
        </div>
    @endforelse
</div>
@endsection
