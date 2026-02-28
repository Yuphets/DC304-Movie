<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
{
    $title = fake()->sentence(3);
    return [
        'title' => $title,
        'poster' => 'https://picsum.photos/300/450?random=' . fake()->unique()->numberBetween(1, 1000),
        'year' => fake()->numberBetween(1980, 2024),
        'rating' => fake()->randomFloat(1, 1, 10),
        'description' => fake()->paragraphs(3, true),
        'is_favorite' => fake()->boolean(20), // 20% chance to be favourite
    ];
}
}
