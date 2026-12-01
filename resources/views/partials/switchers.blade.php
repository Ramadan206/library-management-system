<div class="d-flex align-items-center gap-2">
    <button type="button" class="btn {{ $btn }} btn-sm theme-toggle" title="{{ __('الوضع الليلي') }}"
            aria-label="{{ __('الوضع الليلي') }}"><i class="bi bi-moon-stars-fill"></i></button>
    <a href="{{ route('lang.switch', app()->getLocale() === 'ar' ? 'en' : 'ar') }}"
       class="btn {{ $btn }} btn-sm" title="{{ __('اللغة') }}">
        {{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}
    </a>
</div>
