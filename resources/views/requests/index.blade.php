@extends('layouts.app')

@section('title', __('student.requests'))

@section('content')
@php
    $map = [
        'Pending' => ['warning text-dark', 'st_pending'],
        'Approved' => ['success', 'st_approved'],
        'Rejected' => ['danger', 'st_rejected'],
        'Cancelled' => ['secondary', 'st_cancelled'],
    ];
@endphp

<h3 class="mb-3">{{ __('student.requests') }}</h3>

<ul class="nav nav-pills mb-3">
    <li class="nav-item"><a class="nav-link {{ $status === 'pending' ? 'active' : '' }}" href="{{ route('admin.requests.index', ['status' => 'pending']) }}">{{ __('student.st_pending') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'approved' ? 'active' : '' }}" href="{{ route('admin.requests.index', ['status' => 'approved']) }}">{{ __('student.st_approved') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'rejected' ? 'active' : '' }}" href="{{ route('admin.requests.index', ['status' => 'rejected']) }}">{{ __('student.st_rejected') }}</a></li>
    <li class="nav-item"><a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('admin.requests.index', ['status' => 'all']) }}">{{ __('الكل') }}</a></li>
</ul>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('الطالب') }}</th><th>{{ __('الكتاب') }}</th><th>{{ __('عدد النسخ المتاحة') }}</th>
                    <th>{{ __('student.requested_at') }}</th><th>{{ __('الحالة') }}</th><th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    @php [$cls, $key] = $map[$r->status] ?? ['secondary', 'st_cancelled']; @endphp
                    <tr>
                        <td><span class="avatar">{{ mb_substr($r->student->name, 0, 1) }}</span>{{ $r->student->name }} <span class="text-muted small">({{ $r->student->student_id }})</span></td>
                        <td>{{ $r->book->title }}</td>
                        <td>{{ $r->book->quantity }}</td>
                        <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <span class="badge bg-{{ $cls }}">{{ __('student.' . $key) }}</span>
                            @if ($r->note)<div class="text-muted small mt-1">{{ $r->note }}</div>@endif
                        </td>
                        <td class="text-end">
                            @if ($r->status === 'Pending')
                                <form method="POST" action="{{ route('admin.requests.approve', $r) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-check-lg"></i> {{ __('student.approve') }}</button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-danger reject-btn"
                                        data-action="{{ route('admin.requests.reject', $r) }}">
                                    <i class="bi bi-x-lg"></i> {{ __('student.reject') }}
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">{{ __('student.no_requests') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $requests->links() }}</div>

<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="rejectForm" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">{{ __('student.reject_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label class="form-label">{{ __('student.reject_note') }}</label>
                <input type="text" name="note" maxlength="255" class="form-control">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('student.close') }}</button>
                <button type="submit" class="btn btn-danger">{{ __('student.reject') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var form = document.getElementById('rejectForm');
        var modalEl = document.getElementById('rejectModal');
        document.body.appendChild(modalEl);
        document.querySelectorAll('.reject-btn').forEach(function (b) {
            b.addEventListener('click', function () {
                form.action = b.getAttribute('data-action');
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });
        });
    })();
</script>
@endpush
