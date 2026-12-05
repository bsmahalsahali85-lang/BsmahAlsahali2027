<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Library Admin',
            'email' => 'admin@library.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@library.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $catalog = [
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'isbn' => '9780132350884', 'published_year' => 2008, 'copies_available' => 3, 'description' => 'A handbook of agile software craftsmanship.'],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'isbn' => '9780135957059', 'published_year' => 2019, 'copies_available' => 2, 'description' => 'Your journey to mastery.'],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'isbn' => '9780201633610', 'published_year' => 1994, 'copies_available' => 2, 'description' => 'Elements of reusable object-oriented software.'],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'isbn' => '9780134757599', 'published_year' => 2018, 'copies_available' => 2, 'description' => 'Improving the design of existing code.'],
            ['title' => 'Domain-Driven Design', 'author' => 'Eric Evans', 'isbn' => '9780321125217', 'published_year' => 2003, 'copies_available' => 1, 'description' => 'Tackling complexity in the heart of software.'],
            ['title' => 'Introduction to Algorithms', 'author' => 'Thomas H. Cormen', 'isbn' => '9780262046305', 'published_year' => 2022, 'copies_available' => 4, 'description' => 'Comprehensive algorithms textbook.'],
            ['title' => 'Database System Concepts', 'author' => 'Abraham Silberschatz', 'isbn' => '9780078022159', 'published_year' => 2019, 'copies_available' => 3, 'description' => 'Foundations of database systems.'],
            ['title' => 'Computer Networks', 'author' => 'Andrew S. Tanenbaum', 'isbn' => '9780133594140', 'published_year' => 2011, 'copies_available' => 2, 'description' => 'A systems approach to networking.'],
            ['title' => 'Operating System Concepts', 'author' => 'Abraham Silberschatz', 'isbn' => '9781119320913', 'published_year' => 2018, 'copies_available' => 2, 'description' => 'The dinosaur book of OS principles.'],
            ['title' => 'Eloquent JavaScript', 'author' => 'Marijn Haverbeke', 'isbn' => '9781593279509', 'published_year' => 2018, 'copies_available' => 3, 'description' => 'A modern introduction to programming.'],
            ['title' => 'You Don\'t Know JS Yet', 'author' => 'Kyle Simpson', 'isbn' => '9781098124038', 'published_year' => 2020, 'copies_available' => 2, 'description' => 'Deep dive into JavaScript.'],
            ['title' => 'Laravel: Up & Running', 'author' => 'Matt Stauffer', 'isbn' => '9781492041207', 'published_year' => 2019, 'copies_available' => 3, 'description' => 'A framework for building modern PHP apps.'],
        ];

        $books = collect($catalog)->map(fn (array $attrs) => Book::create($attrs));

        Borrowing::create([
            'book_id' => $books[0]->id,
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'borrowed_at' => now()->subDays(5),
            'due_date' => now()->addDays(9)->toDateString(),
            'status' => 'borrowed',
        ]);
        $books[0]->decrement('copies_available');

        Borrowing::create([
            'book_id' => $books[1]->id,
            'user_id' => $user->id,
            'borrower_name' => $user->name,
            'borrowed_at' => now()->subDays(20),
            'due_date' => now()->subDays(6)->toDateString(),
            'returned_at' => now()->subDays(4),
            'status' => 'returned',
        ]);

        Borrowing::create([
            'book_id' => $books[5]->id,
            'user_id' => $admin->id,
            'borrower_name' => $admin->name,
            'borrowed_at' => now()->subDays(2),
            'due_date' => now()->addDays(12)->toDateString(),
            'status' => 'borrowed',
        ]);
        $books[5]->decrement('copies_available');
    }
}
