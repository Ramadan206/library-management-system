<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [2024001, 'أحمد محمود', 'ahmed@example.com', '01000000001'],
            [2024002, 'سارة علي', 'sara@example.com', '01000000002'],
            [2024003, 'محمد حسن', 'mohamed@example.com', '01000000003'],
            [2024004, 'منى إبراهيم', 'mona@example.com', '01000000004'],
            [2024005, 'خالد يوسف', 'khaled@example.com', '01000000005'],
        ];
        foreach ($students as [$id, $name, $email, $phone]) {
            Student::updateOrCreate(['student_id' => $id], compact('name', 'email', 'phone'));
        }

        // Accounts: librarian = admin@library.test / password ; demo student = ahmed@example.com / password
        User::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'admin@library.test'],
                ['name' => 'أمين المكتبة', 'password' => Hash::make('password'), 'role' => 'admin']
            );
            User::updateOrCreate(
                ['email' => 'ahmed@example.com'],
                ['name' => 'أحمد محمود', 'password' => Hash::make('password'), 'role' => 'student', 'student_id' => 2024001]
            );
        });

        $books = [
            ['Clean Code', 'Robert C. Martin', 'Programming', 3],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 'Algorithms', 2],
            ['Database System Concepts', 'Abraham Silberschatz', 'Databases', 2],
            ['Systems Analysis and Design', 'Kenneth E. Kendall', 'Systems Analysis', 4],
            ['Laravel: Up & Running', 'Matt Stauffer', 'Web Development', 2],
            ['Eloquent JavaScript', 'Marijn Haverbeke', 'Web Development', 3],
            ['Design Patterns', 'Erich Gamma', 'Programming', 1],
            ['Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Web Development', 3],
        ];
        foreach ($books as [$title, $author, $category, $quantity]) {
            Book::updateOrCreate(['title' => $title], compact('author', 'category', 'quantity'));
        }

        // Sample loans (only on a fresh database): active, overdue, returned
        if (Loan::count() === 0) {
            $b = fn (string $title) => Book::where('title', $title)->first();

            $active = $b('Clean Code');
            Loan::create([
                'student_id' => 2024001, 'book_id' => $active->book_id,
                'borrow_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(11)->toDateString(),
                'status' => Loan::BORROWED,
            ]);
            $active->decrement('quantity');

            $late = $b('Design Patterns');
            Loan::create([
                'student_id' => 2024002, 'book_id' => $late->book_id,
                'borrow_date' => now()->subDays(20)->toDateString(),
                'due_date' => now()->subDays(6)->toDateString(),
                'status' => Loan::BORROWED,
            ]);
            $late->decrement('quantity');

            $done = $b('Eloquent JavaScript');
            Loan::create([
                'student_id' => 2024003, 'book_id' => $done->book_id,
                'borrow_date' => now()->subDays(10)->toDateString(),
                'due_date' => now()->addDays(4)->toDateString(),
                'return_date' => now()->subDays(5)->toDateString(),
                'status' => Loan::RETURNED,
            ]);
        }
    }
}
