<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author_id' => Author::factory(),
            'title' => fake()->sentence(3),
            'category' => fake()->randomElement(['Fiction', 'Science Fiction', 'History', 'Literary Fiction']),
            'isbn' => fake()->unique()->numerify('978##########'),
            'published_year' => fake()->numberBetween(1900, (int) now()->format('Y')),
            'available_copies' => fake()->numberBetween(0, 8),
            'description' => fake()->paragraph(),
        ];
    }
}
