<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('links a book to its author and a loan to its member and book', function () {
    $author = Author::factory()->create();
    $member = User::factory()->create();
    $book = Book::factory()->for($author)->create();
    $loan = Loan::factory()->for($member)->for($book)->create();

    expect($author->books()->sole()->is($book))->toBeTrue()
        ->and($book->fresh()->author->is($author))->toBeTrue()
        ->and($loan->fresh()->user->is($member))->toBeTrue()
        ->and($loan->fresh()->book->is($book))->toBeTrue();
});

it('renders every library resource list and create page for administrators', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true]));
    $member = User::factory()->create(['name' => 'Library Member']);
    $author = Author::factory()->create();
    $book = Book::factory()->for($author)->create(['title' => 'Relational Test Book']);
    Loan::factory()
        ->for($member)
        ->for($book)
        ->create(['due_at' => today()->addDay()]);

    foreach (['authors', 'books', 'loans', 'users'] as $resource) {
        $this->get("/admin/{$resource}")->assertOk();
        $this->get("/admin/{$resource}/create")->assertOk();
    }

    $this->get('/admin/loans')
        ->assertOk()
        ->assertSee($member->name)
        ->assertSee($book->title)
        ->assertSee('Borrowed');
});

it('denies admin panel access to regular members', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/admin/authors')->assertForbidden();
});
