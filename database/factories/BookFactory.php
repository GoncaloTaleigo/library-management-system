<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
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

        $total = fake()->numberBetween(1, 20);
        return [
            'image' => "default.jpg",
            'book_name' => fake()->sentence(),
            'author' => fake()->name(),
            'ISBN_number' => fake()->numberBetween(500, 1000),
            'quantity' => $total,
            'avaiable_quantity' => fake()->numberBetween(0, $total),

        ];
    }
}
