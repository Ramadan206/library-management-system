@php
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('نظام إدارة المكتبة'))</title>
    <script>
        // Apply the saved theme before the page paints (no white flash in dark mode)
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (!t) { t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
                document.documentElement.setAttribute('data-bs-theme', t);
            } catch (e) {}
        })();
    </script>
    @if ($dir === 'rtl')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet"
              onerror="this.onerror=null;this.href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.rtl.min.css'">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
              onerror="this.onerror=null;this.href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css'">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #1f3a5f; --brand-2: #2f6fb3; }
        body { font-family: 'Cairo', sans-serif; }
        [data-bs-theme="light"] body { background: #f4f6fa; }
        [data-bs-theme="dark"] body { background: #0f1722; }

        /* ---------- animations ---------- */
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        @keyframes floaty { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-22px); } }
        @keyframes gradientShift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        main.page { animation: fadeUp .45s ease; }

        /* ---------- navbar ---------- */
        .navbar { background: linear-gradient(135deg, var(--brand), var(--brand-2)); box-shadow: 0 2px 12px rgba(0, 0, 0, .18); }
        .navbar .nav-link { border-radius: 10px; padding: .45rem .85rem; transition: background .2s, color .2s; }
        .navbar .nav-link:hover { background: rgba(255, 255, 255, .12); }
        .navbar .nav-link.active { background: rgba(255, 255, 255, .22); color: #fff; font-weight: 600; }

        /* ---------- cards, tables, forms, buttons ---------- */
        .card { border: 0; border-radius: 16px; box-shadow: 0 2px 10px rgba(0, 0, 0, .07); }
        .card-header { border-top-left-radius: 16px !important; border-top-right-radius: 16px !important; }
        .stat-card { transition: transform .2s ease, box-shadow .2s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 24px rgba(0, 0, 0, .14); }
        .stat-number { font-size: 2.1rem; font-weight: 700; line-height: 1.1; }
        .stat-icon { width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--brand-2); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: .85rem; margin-inline-end: .5rem; }
        th { white-space: nowrap; }
        .table tbody tr { transition: background-color .15s ease; }
        .table-responsive { border-radius: 16px; }
        .btn { border-radius: 10px; transition: transform .15s ease, box-shadow .15s ease; }
        .btn:hover { transform: translateY(-1px); box-shadow: 0 4px 10px rgba(0, 0, 0, .12); }
        .btn:active { transform: translateY(0); }
        .form-control, .form-select { border-radius: 10px; }
        .form-control:focus, .form-select:focus { border-color: var(--brand-2); box-shadow: 0 0 0 .25rem rgba(47, 111, 179, .2); }
        .badge { border-radius: 20px; padding: .45em .8em; font-weight: 600; }
        h3 { font-weight: 700; }

        [data-bs-theme="dark"] .table-light {
            --bs-table-color: #dee2e6; --bs-table-bg: #1d2733; --bs-table-border-color: #2c3a4b;
            color: #dee2e6;
        }
        [data-bs-theme="dark"] .table-danger {
            --bs-table-color: #f5c6cb; --bs-table-bg: #3b1c22; --bs-table-border-color: #5a2a33;
            color: #f5c6cb;
        }


        /* ---------- login / register ---------- */
        .login-wrap { min-height: 100vh; display: flex; }
        .login-hero {
            flex: 1.1; position: relative; overflow: hidden; align-items: center; justify-content: center;
            padding: 3rem; color: #fff;
            background: linear-gradient(135deg, #1f3a5f 0%, #2f6fb3 55%, #4aa3df 100%);
            background-size: 200% 200%; animation: gradientShift 12s ease infinite;
        }
        .hero-content { position: relative; z-index: 2; max-width: 480px; animation: fadeUp .8s ease both; }
        .hero-logo {
            width: 84px; height: 84px; border-radius: 24px; background: rgba(255, 255, 255, .18);
            display: flex; align-items: center; justify-content: center; font-size: 2.6rem; margin-bottom: 1.5rem;
        }
        .hero-list li { margin-bottom: .7rem; font-size: 1.05rem; }
        .hero-list i { color: #8ff0b2; margin-inline-end: .5rem; }
        .orb { position: absolute; border-radius: 50%; background: rgba(255, 255, 255, .08); animation: floaty 9s ease-in-out infinite; }
        .orb-1 { width: 320px; height: 320px; top: -90px; inset-inline-start: -90px; }
        .orb-2 { width: 220px; height: 220px; bottom: -60px; inset-inline-end: 8%; animation-delay: 2s; }
        .orb-3 { width: 120px; height: 120px; top: 45%; inset-inline-start: 6%; animation-delay: 4s; }
        .float-icon { position: absolute; color: rgba(255, 255, 255, .18); animation: floaty 7s ease-in-out infinite; }
        .fi-1 { font-size: 5rem; top: 12%; inset-inline-end: 12%; }
        .fi-2 { font-size: 4rem; bottom: 14%; inset-inline-start: 10%; animation-delay: 1.5s; }
        .fi-3 { font-size: 3.2rem; top: 58%; inset-inline-end: 6%; animation-delay: 3s; }
        .login-panel { flex: 1; position: relative; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .login-top { position: absolute; top: 1rem; inset-inline-end: 1rem; }
        .login-card { width: 100%; max-width: 420px; animation: fadeUp .6s ease both; }
        .login-card .input-group-text { border-radius: 10px; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
@auth
    @php
        $isStudent = (auth()->user()->role ?? 'admin') === 'student';
        $pendingReq = $isStudent ? 0 : \App\Models\BookRequest::where('status', 'Pending')->count();
    @endphp
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route($isStudent ? 'student.dashboard' : 'dashboard') }}">
                <i class="bi bi-book-half"></i> {{ __('نظام إدارة المكتبة') }}
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto gap-lg-1">
                    @if ($isStudent)
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" href="{{ route('student.dashboard') }}"><i class="bi bi-speedometer2"></i> {{ __('student.dashboard') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('student.books') ? 'active' : '' }}" href="{{ route('student.books') }}"><i class="bi bi-journal-bookmark"></i> {{ __('student.browse') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('student.loans') ? 'active' : '' }}" href="{{ route('student.loans') }}"><i class="bi bi-clock-history"></i> {{ __('student.my_loans') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('student.requests') ? 'active' : '' }}" href="{{ route('student.requests') }}"><i class="bi bi-bookmark-plus"></i> {{ __('student.my_requests') }}</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> {{ __('لوحة التحكم') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" href="{{ route('books.index') }}"><i class="bi bi-journal-bookmark"></i> {{ __('الكتب والبحث') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}"><i class="bi bi-people"></i> {{ __('الطلاب') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}"><i class="bi bi-arrow-left-right"></i> {{ __('الاستعارة والإرجاع') }}</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}" href="{{ route('admin.requests.index') }}"><i class="bi bi-bookmark-check"></i> {{ __('student.requests') }}@if ($pendingReq > 0) <span class="badge bg-danger ms-1">{{ $pendingReq }}</span>@endif</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}"><i class="bi bi-bar-chart-line"></i> {{ __('التقارير') }}</a></li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @include('partials.switchers', ['btn' => 'btn-outline-light'])
                    @if ($isStudent)
                        <a href="{{ route('student.password') }}" class="btn btn-outline-light btn-sm" title="{{ __('student.change_password') }}"><i class="bi bi-key"></i></a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2 mb-0">
                        @csrf
                        <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                        <button class="btn btn-outline-light btn-sm" type="submit">{{ __('تسجيل الخروج') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endauth

@hasSection('fullpage')
    @yield('content')
@else
    <main class="container pb-5 page">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        // Dark / light toggle
        var buttons = document.querySelectorAll('.theme-toggle');
        function paint() {
            var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
            buttons.forEach(function (b) {
                b.innerHTML = dark ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
            });
        }
        buttons.forEach(function (b) {
            b.addEventListener('click', function () {
                var next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                try { localStorage.setItem('theme', next); } catch (e) {}
                paint();
            });
        });
        paint();

        // Animated number counters
        document.querySelectorAll('.count-up').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-target'), 10) || 0, start = null, dur = 900;
            function step(ts) {
                if (!start) { start = ts; }
                var p = Math.min((ts - start) / dur, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) { requestAnimationFrame(step); }
            }
            requestAnimationFrame(step);
        });

        // Auto-close success messages
        document.querySelectorAll('.alert-success').forEach(function (a) {
            setTimeout(function () {
                if (window.bootstrap) { bootstrap.Alert.getOrCreateInstance(a).close(); }
            }, 4500);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
