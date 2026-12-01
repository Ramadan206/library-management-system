<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Loan::with(['student', 'book'])->orderByDesc('loan_id');

        if ($status === 'borrowed') {
            $query->borrowed();
        } elseif ($status === 'overdue') {
            $query->overdue();
        } elseif ($status === 'returned') {
            $query->where('status', Loan::RETURNED);
        }

        $loans = $query->paginate(10)->withQueryString();

        return view('loans.index', compact('loans', 'status'));
    }

    public function create()
    {
        return view('loans.create', [
            'students' => Student::orderBy('name')->get(),
            'books' => Book::where('quantity', '>', 0)->orderBy('title')->get(),
        ]);
    }

    /** Borrow a book: check availability, create the loan, decrease the quantity. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,student_id'],
            'book_id' => ['required', 'exists:books,book_id'],
        ]);

        try {
            $loan = DB::transaction(function () use ($data) {
                $book = Book::lockForUpdate()->findOrFail($data['book_id']);

                if ($book->quantity < 1) {
                    throw new \RuntimeException(__('الكتاب غير متاح حالياً.'));
                }

                $alreadyBorrowed = Loan::borrowed()
                    ->where('student_id', $data['student_id'])
                    ->where('book_id', $data['book_id'])
                    ->exists();

                if ($alreadyBorrowed) {
                    throw new \RuntimeException(__('هذا الطالب مستعير هذا الكتاب بالفعل ولم يرجعه.'));
                }

                $book->decrement('quantity');

                return Loan::create([
                    'student_id' => $data['student_id'],
                    'book_id' => $data['book_id'],
                    'borrow_date' => today(),
                    'due_date' => today()->addDays(Loan::LOAN_DAYS),
                    'status' => Loan::BORROWED,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        return redirect()->route('loans.index')
            ->with('success', __('تمت الاستعارة بنجاح. تاريخ الإرجاع: :date', ['date' => $loan->due_date->format('Y-m-d')]));
    }

    /** Return a book: set return date + status, increase the quantity, report late days. */
    public function giveBack(Loan $loan)
    {
        if ($loan->status === Loan::RETURNED) {
            return back()->with('error', __('تم إرجاع هذا الكتاب مسبقاً.'));
        }

        DB::transaction(function () use ($loan) {
            $loan->update([
                'return_date' => today(),
                'status' => Loan::RETURNED,
            ]);

            Book::whereKey($loan->book_id)->increment('quantity');
        });

        $late = $loan->fresh()->late_days;

        return back()->with(
            'success',
            $late > 0 ? __('تم الإرجاع بتأخير :days يوم.', ['days' => $late]) : __('تم إرجاع الكتاب بنجاح.')
        );
    }
}
