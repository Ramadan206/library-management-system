@extends('layouts.app')

@section('title', __('student.my_requests'))

@section('content')
@php
    $map = [
        'Pending' => ['warning text-dark', 'st_pending'],
        'Approved' => ['success', 'st_approved'],
        'Rejected' => ['danger', 'st_rejected'],
        'Cancelled' => ['secondary', 'st_cancelled'],
    ];
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('student.my_requests') }}</h3>
    <a href="{{ route('student.books') }}" class="btn btn-primary"><i class="bi bi-bookmark-plus"></i> {{ __('student.browse') }}</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('الكتاب') }}</th><th>{{ __('student.requested_at') }}</th>
                    <th>{{ __('الحالة') }}</th><th>{{ __('student.note') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    @php [$cls, $key] = $map[$r->status] ?? ['secondary', 'st_cancelled']; @endphp
                    <tr>
                        <td>{{ $r->book->title }}</td>
                        <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
                        <td><span class="badge bg-{{ $cls }}">{{ __('student.' . $key) }}</span></td>
                        <td>{{ $r->note }}</td>
                        <td class="text-end">
                            @if ($r->status === 'Pending')
                                <form method="POST" action="{{ route('student.requests.cancel', $r) }}" class="d-inline"
                                      onsubmit="return confirm('{{ __('student.confirm_cancel') }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('student.cancel') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('student.no_requests') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $requests->links() }}</div>
@endsection
