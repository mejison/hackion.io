<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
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
            'type' => fake()->randomElement(['fill_in', 'multiple_choice', 'code']),
            'question' => fake()->realText,
            'answer' => fake()->realText,
        ];
    }
}
