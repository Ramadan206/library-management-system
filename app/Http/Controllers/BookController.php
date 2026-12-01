<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /** Book list + search by title / author / category. */
    public function index(Request $request)
    {
        $books = Book::search($request->query('q'))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        Book::create($this->validated($request));

        return redirect()->route('books.index')->with('success', __('تمت إضافة الكتاب بنجاح.'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->validated($request));

        return redirect()->route('books.index')->with('success', __('تم تعديل بيانات الكتاب.'));
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return back()->with('error', __('لا يمكن حذف كتاب له عمليات استعارة مسجلة.'));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', __('تم حذف الكتاب.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'author' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);
    }
}
