<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class ReportController extends Controller
{
    public function __invoke()
    {
        return view('reports.index', [
            'borrowed' => Loan::with(['student', 'book'])->borrowed()->orderBy('due_date')->get(),
            'overdue' => Loan::with(['student', 'book'])->overdue()->orderBy('due_date')->get(),
        ]);
    }
}
