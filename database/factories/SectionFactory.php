<?php

namespace Database\Factories;

use App\Models\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Section>
 */
class SectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'module_id' => Module::query()->inRandomOrder()->first(),
            'title' => fake()->streetName,
            'pos' => fake()->numberBetween(1, 20),
            'short_description' => fake()->realText,
            'duration_minutes' => fake()->numberBetween(10, 100),
        ];
    }
}
