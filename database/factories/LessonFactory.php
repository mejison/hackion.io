<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->streetName,
            'pos' => fake()->numberBetween(1, 20),
            'type' => fake()->randomElement(['video', 'text', 'quiz']),
            'duration_minutes' => fake()->numberBetween(10, 90),
            'active' => 1,
        ];
    }
}
