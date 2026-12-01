@extends('layouts.app')

@section('title', __('التقارير'))

@section('content')
<h3 class="mb-4">{{ __('تقرير الكتب المستعارة والمتأخرة') }}</h3>

<div class="card mb-4">
    <div class="card-header bg-body-tertiary fw-bold">
        {{ __('الكتب المستعارة حالياً') }} <span class="badge bg-warning text-dark">{{ $borrowed->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>{{ __('الطالب') }}</th><th>{{ __('الكتاب') }}</th><th>{{ __('تاريخ الاستعارة') }}</th><th>{{ __('الإرجاع المتوقع') }}</th></tr>
            </thead>
            <tbody>
                @forelse ($borrowed as $loan)
                    <tr>
                        <td>{{ $loan->student->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->borrow_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">{{ __('لا توجد كتب مستعارة.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header bg-body-tertiary fw-bold">
        {{ __('الكتب المتأخرة') }} <span class="badge bg-danger">{{ $overdue->count() }}</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>{{ __('الطالب') }}</th><th>{{ __('الهاتف') }}</th><th>{{ __('الكتاب') }}</th><th>{{ __('الإرجاع المتوقع') }}</th><th>{{ __('أيام التأخير') }}</th></tr>
            </thead>
            <tbody>
                @forelse ($overdue as $loan)
                    <tr class="table-danger">
                        <td>{{ $loan->student->name }}</td>
                        <td>{{ $loan->student->phone }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                        <td><strong>{{ $loan->late_days }}</strong></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('لا توجد كتب متأخرة.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
