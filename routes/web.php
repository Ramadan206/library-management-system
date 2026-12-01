<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::middleware(SetLocale::class)->group(function () {

    // Home: send each role to its own dashboard
    Route::get('/', function () {
        if (auth()->check() && (auth()->user()->role ?? 'admin') === 'student') {
            return redirect()->route('student.dashboard');
        }

        return redirect()->route('dashboard');
    });

    // Language switch (Arabic / English)
    Route::get('/lang/{locale}', function (string $locale) {
        abort_unless(in_array($locale, SetLocale::LOCALES, true), 404);
        session(['locale' => $locale]);

        return back();
    })->name('lang.switch');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

        Route::get('/register', [RegisterController::class, 'show'])->name('register');
        Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:10,1')->name('register.store');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

    // ---------------- Librarian (admin) ----------------
    Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('students', StudentController::class)->except('show');
        Route::resource('books', BookController::class)->except('show');

        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'giveBack'])->name('loans.return');

        Route::get('/requests', [BookRequestController::class, 'index'])->name('admin.requests.index');
        Route::patch('/requests/{bookRequest}/approve', [BookRequestController::class, 'approve'])->name('admin.requests.approve');
        Route::patch('/requests/{bookRequest}/reject', [BookRequestController::class, 'reject'])->name('admin.requests.reject');

        Route::get('/reports', ReportController::class)->name('reports.index');
    });

    // ---------------- Student portal ----------------
    Route::middleware(['auth', EnsureRole::class . ':student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/', [StudentPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/books', [StudentPortalController::class, 'books'])->name('books');
        Route::get('/loans', [StudentPortalController::class, 'loans'])->name('loans');
        Route::get('/requests', [StudentPortalController::class, 'requests'])->name('requests');
        Route::post('/requests', [StudentPortalController::class, 'storeRequest'])->name('requests.store');
        Route::patch('/requests/{bookRequest}/cancel', [StudentPortalController::class, 'cancelRequest'])->name('requests.cancel');
        Route::get('/password', [StudentPortalController::class, 'editPassword'])->name('password');
        Route::put('/password', [StudentPortalController::class, 'updatePassword'])->name('password.update');
    });
});
