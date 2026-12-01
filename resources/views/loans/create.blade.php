@extends('layouts.app')

@section('title', __('استعارة كتاب'))

@section('content')
<h3 class="mb-3">{{ __('استعارة كتاب') }}</h3>
<div class="card p-4" style="max-width: 560px">
    <form method="POST" action="{{ route('loans.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">{{ __('الطالب') }}</label>
            <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                <option value="">{{ __('اختر الطالب...') }}</option>
                @foreach ($students as $student)
                    <option value="{{ $student->student_id }}" @selected(old('student_id') == $student->student_id)>
                        {{ $student->name }} ({{ $student->student_id }})
                    </option>
                @endforeach
            </select>
            @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">{{ __('الكتاب') }} ({{ __('المتاح فقط') }})</label>
            <select name="book_id" class="form-select @error('book_id') is-invalid @enderror" required>
                <option value="">{{ __('اختر الكتاب...') }}</option>
                @foreach ($books as $book)
                    <option value="{{ $book->book_id }}" @selected(old('book_id') == $book->book_id)>
                        {{ $book->title }} — {{ __('متاح:') }} {{ $book->quantity }}
                    </option>
                @endforeach
            </select>
            @error('book_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <p class="text-muted small">{{ __('مدة الاستعارة :days يوماً من تاريخ اليوم.', ['days' => \App\Models\Loan::LOAN_DAYS]) }}</p>

        <button class="btn btn-primary" type="submit">{{ __('تأكيد الاستعارة') }}</button>
        <a href="{{ route('loans.index') }}" class="btn btn-link">{{ __('رجوع') }}</a>
    </form>
</div>
@endsection
