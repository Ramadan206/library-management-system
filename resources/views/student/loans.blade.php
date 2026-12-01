@extends('layouts.app')

@section('title', __('student.loan_history'))

@section('content')
<h3 class="mb-3">{{ __('student.loan_history') }}</h3>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('الكتاب') }}</th><th>{{ __('تاريخ الاستعارة') }}</th>
                    <th>{{ __('الإرجاع المتوقع') }}</th><th>{{ __('الإرجاع الفعلي') }}</th><th>{{ __('الحالة') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->borrow_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->due_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->return_date ? $loan->return_date->format('Y-m-d') : '-' }}</td>
                        <td>
                            @if ($loan->status === 'Returned')
                                <span class="badge bg-success">{{ __('تم الإرجاع') }}</span>
                                @if ($loan->late_days > 0)
                                    <span class="badge bg-secondary">{{ __('تأخر :days يوم', ['days' => $loan->late_days]) }}</span>
                                @endif
                            @elseif ($loan->late_days > 0)
                                <span class="badge bg-danger">{{ __('متأخر :days يوم', ['days' => $loan->late_days]) }}</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ __('مستعار') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('لا توجد عمليات.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $loans->links() }}</div>
@endsection
