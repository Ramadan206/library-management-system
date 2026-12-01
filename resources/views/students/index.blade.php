@extends('layouts.app')

@section('title', __('الطلاب'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('الطلاب') }}</h3>
    <a href="{{ route('students.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> {{ __('تسجيل طالب') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ابحث بالاسم أو الكود أو البريد') }}">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary" type="submit">{{ __('بحث') }}</button></div>
    @if (request('q'))
        <div class="col-auto"><a href="{{ route('students.index') }}" class="btn btn-link">{{ __('مسح') }}</a></div>
    @endif
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr><th>{{ __('الكود') }}</th><th>{{ __('الاسم') }}</th><th>{{ __('البريد الإلكتروني') }}</th><th>{{ __('الهاتف') }}</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone }}</td>
                        <td class="text-end">
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-outline-secondary">{{ __('تعديل') }}</a>
                            <form method="POST" action="{{ route('students.destroy', $student) }}" class="d-inline"
                                  onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا الطالب؟') }}')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('حذف') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('لا يوجد طلاب.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $students->links() }}</div>
@endsection
