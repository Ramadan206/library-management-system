@php $isEdit = isset($student); @endphp

<div class="mb-3">
    <label class="form-label">{{ __('رقم الطالب') }} ({{ __('الكود') }})</label>
    <input type="number" name="student_id" min="1"
           class="form-control @error('student_id') is-invalid @enderror"
           value="{{ old('student_id', $student->student_id ?? '') }}"
           {{ $isEdit ? 'readonly' : 'required' }}>
    @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('الاسم') }}</label>
    <input type="text" name="name" maxlength="100" required
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $student->name ?? '') }}">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('البريد الإلكتروني') }}</label>
    <input type="email" name="email" maxlength="100"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $student->email ?? '') }}">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('رقم الهاتف') }}</label>
    <input type="text" name="phone" maxlength="20"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
