@extends('layouts.app')

@section('title', __('الاستعارة والإرجاع'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('الاستعارة والإرجاع') }}</h3>
    <a href="{{ route('loans.create') }}" class="btn btn-primary"><i class="bi bi-box-arrow-right"></i> {{ __('استعارة كتاب') }}</a>
</div>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link {{ !$status ? 'active' : '' }}" href="{{ route('loans.index') }}">{{ __('الكل') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'borrowed' ? 'active' : '' }}" href="{{ route('loans.index', ['status' => 'borrowed']) }}">{{ __('مستعارة') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'overdue' ? 'active' : '' }}" href="{{ route('loans.index', ['status' => 'overdue']) }}">{{ __('متأخرة') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'returned' ? 'active' : '' }}" href="{{ route('loans.index', ['status' => 'returned']) }}">{{ __('تم إرجاعها') }}</a></li>
</ul>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>{{ __('الطالب') }}</th><th>{{ __('الكتاب') }}</th><th>{{ __('تاريخ الاستعارة') }}</th>
                    <th>{{ __('الإرجاع المتوقع') }}</th><th>{{ __('الإرجاع الفعلي') }}</th><th>{{ __('الحالة') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->loan_id }}</td>
                        <td>{{ $loan->student->name }}</td>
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
                        <td class="text-end">
                            @if ($loan->status === 'Borrowed')
                                <form method="POST" action="{{ route('loans.return', $loan) }}" class="d-inline"
                                      onsubmit="return confirm('{{ __('تأكيد إرجاع الكتاب؟') }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success" type="submit">{{ __('إرجاع') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">{{ __('لا توجد عمليات.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $loans->links() }}</div>
@endsection
