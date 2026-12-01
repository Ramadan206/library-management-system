<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Loan;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentPortalController extends Controller
{
    private function student(): Student
    {
        return Student::findOrFail(auth()->user()->student_id);
    }

    public function dashboard()
    {
        $student = $this->student();
        $current = $student->loans()->with('book')->borrowed()->orderBy('due_date')->get();

        return view('student.dashboard', [
            'student' => $student,
            'current' => $current,
            'borrowedCount' => $current->count(),
            'overdueCount' => $current->filter(fn ($loan) => $loan->late_days > 0)->count(),
            'returnedCount' => $student->loans()->where('status', Loan::RETURNED)->count(),
            'pendingCount' => BookRequest::where('student_id', $student->student_id)->pending()->count(),
        ]);
    }

    public function books(Request $request)
    {
        $student = $this->student();

        $books = Book::search($request->query('q'))
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('student.books', [
            'books' => $books,
            'borrowedIds' => $student->loans()->borrowed()->pluck('book_id')->all(),
            'pendingIds' => BookRequest::where('student_id', $student->student_id)->pending()->pluck('book_id')->all(),
        ]);
    }

    public function loans()
    {
        $loans = $this->student()->loans()->with('book')->orderByDesc('loan_id')->paginate(10);

        return view('student.loans', compact('loans'));
    }

    public function requests()
    {
        $requests = BookRequest::with('book')
            ->where('student_id', $this->student()->student_id)
            ->orderByDesc('request_id')
            ->paginate(10);

        return view('student.requests', compact('requests'));
    }

    public function storeRequest(Request $request)
    {
        $data = $request->validate(['book_id' => ['required', 'exists:books,book_id']]);
        $student = $this->student();
        $book = Book::findOrFail($data['book_id']);

        if ($book->quantity < 1) {
            return back()->with('error', __('الكتاب غير متاح حالياً.'));
        }

        if ($student->loans()->borrowed()->where('book_id', $book->book_id)->exists()) {
            return back()->with('error', __('student.already_borrowing'));
        }

        $pending = BookRequest::where('student_id', $student->student_id)->pending();

        if ((clone $pending)->where('book_id', $book->book_id)->exists()) {
            return back()->with('error', __('student.already_requested'));
        }

        if ((clone $pending)->count() >= BookRequest::MAX_PENDING) {
            return back()->with('error', __('student.too_many', ['max' => BookRequest::MAX_PENDING]));
        }

        BookRequest::create([
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
            'status' => BookRequest::PENDING,
        ]);

        return back()->with('success', __('student.request_sent'));
    }

    public function cancelRequest(BookRequest $bookRequest)
    {
        abort_unless($bookRequest->student_id === $this->student()->student_id, 404);

        if ($bookRequest->status !== BookRequest::PENDING) {
            return back()->with('error', __('student.already_processed'));
        }

        $bookRequest->update(['status' => BookRequest::CANCELLED, 'processed_at' => now()]);

        return back()->with('success', __('student.request_cancelled'));
    }

    public function editPassword()
    {
        return view('student.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => __('student.wrong_password')]);
        }

        $user->forceFill(['password' => Hash::make($data['password'])])->save();

        return back()->with('success', __('student.password_changed'));
    }
}
