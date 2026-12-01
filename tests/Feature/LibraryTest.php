<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LibraryTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(): Student
    {
        return Student::create(['student_id' => 1001, 'name' => 'Test Student']);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_borrowing_creates_loan_and_decreases_quantity(): void
    {
        $this->actingAs(User::factory()->create());
        $student = $this->makeStudent();
        $book = Book::create(['title' => 'Clean Code', 'quantity' => 2]);

        $this->post(route('loans.store'), [
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
        ])->assertRedirect(route('loans.index'));

        $this->assertDatabaseHas('loans', [
            'student_id' => 1001,
            'book_id' => $book->book_id,
            'status' => 'Borrowed',
        ]);
        $this->assertSame(1, $book->fresh()->quantity);
    }

    public function test_unavailable_book_cannot_be_borrowed(): void
    {
        $this->actingAs(User::factory()->create());
        $student = $this->makeStudent();
        $book = Book::create(['title' => 'Rare Book', 'quantity' => 0]);

        $this->post(route('loans.store'), [
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
        ])->assertSessionHasErrors('book_id');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_returning_a_book_marks_it_returned_and_increases_quantity(): void
    {
        $this->actingAs(User::factory()->create());
        $student = $this->makeStudent();
        $book = Book::create(['title' => 'Clean Code', 'quantity' => 0]);
        $loan = Loan::create([
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
            'borrow_date' => today()->subDays(5),
            'due_date' => today()->addDays(9),
            'status' => Loan::BORROWED,
        ]);

        $this->patch(route('loans.return', $loan))->assertRedirect();

        $this->assertSame('Returned', $loan->fresh()->status);
        $this->assertSame(1, $book->fresh()->quantity);
    }

    public function test_overdue_loan_reports_late_days(): void
    {
        $student = $this->makeStudent();
        $book = Book::create(['title' => 'Late Book', 'quantity' => 0]);
        $loan = Loan::create([
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
            'borrow_date' => today()->subDays(20),
            'due_date' => today()->subDays(6),
            'status' => Loan::BORROWED,
        ]);

        $this->assertSame(6, $loan->late_days);
        $this->assertSame(1, Loan::overdue()->count());
    }

    public function test_pages_render_in_english_with_ltr_direction(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Log in');
    }

    public function test_unknown_language_is_rejected(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }
}
