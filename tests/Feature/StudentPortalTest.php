<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentPortalTest extends TestCase
{
    use RefreshDatabase;

    private function makeStudent(int $id = 2001, string $email = 'sara@example.com'): Student
    {
        return Student::create(['student_id' => $id, 'name' => 'Sara', 'email' => $email, 'phone' => '010']);
    }

    private function studentUser(Student $student): User
    {
        $user = new User();
        $user->forceFill([
            'name' => $student->name,
            'email' => 'user' . $student->student_id . '@example.com',
            'password' => bcrypt('secret123'),
            'role' => 'student',
            'student_id' => $student->student_id,
        ])->save();

        return $user;
    }

    public function test_student_can_register_with_matching_id_and_email(): void
    {
        $this->makeStudent();

        $this->post(route('register.store'), [
            'student_id' => 2001,
            'email' => 'sara@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('student.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'sara@example.com',
            'role' => 'student',
            'student_id' => 2001,
        ]);
    }

    public function test_registration_is_rejected_when_email_does_not_match(): void
    {
        $this->makeStudent();

        $this->post(route('register.store'), [
            'student_id' => 2001,
            'email' => 'someone.else@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('student_id');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_student_is_redirected_away_from_admin_pages(): void
    {
        $user = $this->studentUser($this->makeStudent());

        $this->actingAs($user)->get(route('students.index'))
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_admin_is_redirected_away_from_student_portal(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('student.dashboard'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_student_can_open_own_dashboard(): void
    {
        $user = $this->studentUser($this->makeStudent());

        $this->actingAs($user)->get(route('student.dashboard'))->assertOk();
    }

    public function test_student_cannot_request_an_unavailable_book(): void
    {
        $user = $this->studentUser($this->makeStudent());
        $book = Book::create(['title' => 'Rare Book', 'quantity' => 0]);

        $this->actingAs($user)
            ->post(route('student.requests.store'), ['book_id' => $book->book_id])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('book_requests', 0);
    }

    public function test_request_then_approve_creates_the_loan(): void
    {
        $student = $this->makeStudent();
        $user = $this->studentUser($student);
        $book = Book::create(['title' => 'Clean Code', 'quantity' => 2]);

        $this->actingAs($user)
            ->post(route('student.requests.store'), ['book_id' => $book->book_id])
            ->assertSessionHas('success');

        $bookRequest = BookRequest::firstOrFail();
        $this->assertSame('Pending', $bookRequest->status);

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.requests.approve', $bookRequest))
            ->assertRedirect();

        $this->assertSame('Approved', $bookRequest->fresh()->status);
        $this->assertDatabaseHas('loans', [
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
            'status' => 'Borrowed',
        ]);
        $this->assertSame(1, $book->fresh()->quantity);
    }

    public function test_rejecting_a_request_keeps_the_stock(): void
    {
        $student = $this->makeStudent();
        $book = Book::create(['title' => 'Clean Code', 'quantity' => 2]);
        $bookRequest = BookRequest::create([
            'student_id' => $student->student_id,
            'book_id' => $book->book_id,
        ]);

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.requests.reject', $bookRequest), ['note' => 'Reserved for a class'])
            ->assertRedirect();

        $this->assertSame('Rejected', $bookRequest->fresh()->status);
        $this->assertSame(2, $book->fresh()->quantity);
        $this->assertDatabaseCount('loans', 0);
    }
}
