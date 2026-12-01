<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'booksCount' => Book::count(),
            'studentsCount' => Student::count(),
            'activeLoans' => Loan::borrowed()->count(),
            'overdueLoans' => Loan::overdue()->count(),
            'latestLoans' => Loan::with(['student', 'book'])->orderByDesc('loan_id')->take(5)->get(),
        ]);
    }
}
