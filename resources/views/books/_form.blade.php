<div class="mb-3">
    <label class="form-label">{{ __('عنوان الكتاب') }}</label>
    <input type="text" name="title" maxlength="150" required
           class="form-control @error('title') is-invalid @enderror"
           value="{{ old('title', $book->title ?? '') }}">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('المؤلف') }}</label>
    <input type="text" name="author" maxlength="100"
           class="form-control @error('author') is-invalid @enderror"
           value="{{ old('author', $book->author ?? '') }}">
    @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('التصنيف') }}</label>
    <input type="text" name="category" maxlength="50"
           class="form-control @error('category') is-invalid @enderror"
           value="{{ old('category', $book->category ?? '') }}">
    @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label">{{ __('عدد النسخ المتاحة') }}</label>
    <input type="number" name="quantity" min="0" max="1000" required
           class="form-control @error('quantity') is-invalid @enderror"
           value="{{ old('quantity', $book->quantity ?? 1) }}">
    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
