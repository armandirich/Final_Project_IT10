<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@library.test'],
            [
                'name' => 'Library Administrator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_admin' => true,
            ],
        );

        $member = User::firstOrCreate(
            ['email' => 'alex@example.com'],
            [
                'name' => 'Alex Morgan',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );
        $secondMember = User::firstOrCreate(
            ['email' => 'jamie@example.com'],
            [
                'name' => 'Jamie Rose',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $author = Author::firstOrCreate(
            ['name' => 'Ursula K. Le Guin'],
            [
                'nationality' => 'American',
                'birth_year' => 1929,
                'is_featured' => true,
                'biography' => 'American author known for imaginative fiction and essays.',
            ],
        );
        $secondAuthor = Author::firstOrCreate(
            ['name' => 'Octavia E. Butler'],
            [
                'nationality' => 'American',
                'birth_year' => 1947,
                'is_featured' => true,
            ],
        );
        $thirdAuthor = Author::firstOrCreate(
            ['name' => 'Italo Calvino'],
            [
                'nationality' => 'Italian',
                'birth_year' => 1923,
            ],
        );

        $book = Book::firstOrCreate(
            ['isbn' => '9780441478125'],
            [
                'author_id' => $author->id,
                'title' => 'The Left Hand of Darkness',
                'category' => 'Science Fiction',
                'published_year' => 1969,
                'available_copies' => 3,
                'description' => 'A classic science-fiction novel set on the planet Gethen.',
            ],
        );
        $secondBook = Book::firstOrCreate(
            ['isbn' => '9780807083697'],
            [
                'author_id' => $secondAuthor->id,
                'title' => 'Kindred',
                'category' => 'Historical Fiction',
                'published_year' => 1979,
                'available_copies' => 2,
            ],
        );
        Book::firstOrCreate(
            ['isbn' => '9780156453806'],
            [
                'author_id' => $thirdAuthor->id,
                'title' => 'Invisible Cities',
                'category' => 'Literary Fiction',
                'published_year' => 1972,
                'available_copies' => 2,
            ],
        );

        Loan::firstOrCreate(
            [
                'user_id' => $member->id,
                'book_id' => $book->id,
                'borrowed_at' => today()->subDays(5),
            ],
            [
                'due_at' => today()->addDays(9),
            ],
        );
        Loan::firstOrCreate(
            [
                'user_id' => $secondMember->id,
                'book_id' => $secondBook->id,
                'borrowed_at' => today()->subDays(20),
            ],
            [
                'due_at' => today()->subDays(6),
                'returned_at' => today()->subDays(1),
            ],
        );
    }
}
