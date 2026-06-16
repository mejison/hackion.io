<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Level;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => ucfirst(fake()->words(3, true)),
            'short_description' => fake()->realText,
            'full_description' => fake()->realText(1000, 4),
            'picture' => $this->imagePath(),
            'points' => fake()->numberBetween(100, 1000),
            'active' => fake()->boolean(90),
            'category_id' => Category::query()->forContent()->inRandomOrder()->first()->id,
            'level_id' => Level::query()->inRandomOrder()->first()->id,
            'author_id' => User::query()->inRandomOrder()->first()->id,
            'rating' => fake()->numberBetween(1, 5),
            'votes' => fake()->numberBetween(1, 1000),
        ];
    }

    private function imagePath(): string
    {
        $imageName = 'logo-'.rand(1, 5).'.png';
        $image = public_path('images/samples/'.$imageName);

        $finalPath = '/storage/app/public/courses/';
        File::ensureDirectoryExists(base_path($finalPath));

        $courseImagePath = $finalPath.uniqid().'.png';
        copy($image, base_path($courseImagePath));

        return $courseImagePath;
    }
}
