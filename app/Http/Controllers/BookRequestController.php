<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Librarian side: review the students' booking requests. */
class BookRequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $query = BookRequest::with(['student', 'book'])->orderByDesc('request_id');

        $map = [
            'pending' => BookRequest::PENDING,
            'approved' => BookRequest::APPROVED,
            'rejected' => BookRequest::REJECTED,
        ];

        if (isset($map[$status])) {
            $query->where('status', $map[$status]);
        }

        $requests = $query->paginate(10)->withQueryString();

        return view('requests.index', compact('requests', 'status'));
    }

    /** Approve = create the loan (same rules as a normal borrow) and mark the request approved. */
    public function approve(BookRequest $bookRequest)
    {
        if ($bookRequest->status !== BookRequest::PENDING) {
            return back()->with('error', __('student.already_processed'));
        }

        try {
            DB::transaction(function () use ($bookRequest) {
                $book = Book::lockForUpdate()->findOrFail($bookRequest->book_id);

                if ($book->quantity < 1) {
                    throw new \RuntimeException(__('الكتاب غير متاح حالياً.'));
                }

                $already = Loan::borrowed()
                    ->where('student_id', $bookRequest->student_id)
                    ->where('book_id', $bookRequest->book_id)
                    ->exists();

                if ($already) {
                    throw new \RuntimeException(__('هذا الطالب مستعير هذا الكتاب بالفعل ولم يرجعه.'));
                }

                $book->decrement('quantity');

                $loan = Loan::create([
                    'student_id' => $bookRequest->student_id,
                    'book_id' => $bookRequest->book_id,
                    'borrow_date' => today(),
                    'due_date' => today()->addDays(Loan::LOAN_DAYS),
                    'status' => Loan::BORROWED,
                ]);

                $bookRequest->update([
                    'status' => BookRequest::APPROVED,
                    'loan_id' => $loan->loan_id,
                    'processed_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', __('student.approved_ok'));
    }

    public function reject(Request $request, BookRequest $bookRequest)
    {
        $data = $request->validate(['note' => ['nullable', 'string', 'max:255']]);

        if ($bookRequest->status !== BookRequest::PENDING) {
            return back()->with('error', __('student.already_processed'));
        }

        $bookRequest->update([
            'status' => BookRequest::REJECTED,
            'note' => $data['note'] ?? null,
            'processed_at' => now(),
        ]);

        return back()->with('success', __('student.rejected_ok'));
    }
}
