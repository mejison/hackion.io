<?php

namespace Database\Factories;

use App\Models\Laboratory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LaboratoryReview>
 */
class LaboratoryReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::query()->inRandomOrder()->first()->id,
            'laboratory_id' => Laboratory::query()->inRandomOrder()->first(),
            'rating' => fake()->numberBetween(1, 5),
            'body' => fake()->realText,
        ];
    }
}
