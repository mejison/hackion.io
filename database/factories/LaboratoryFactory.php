<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Laboratory>
 */
class LaboratoryFactory extends Factory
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
            'category_id' => Category::query()->forLabs()->inRandomOrder()->first()->id,
            'difficulty' => rand(1, 4),
            'os' => 'Linux',
            'rating' => rand(1, 5),
            'resolutions' => rand(10, 400),
        ];
    }

    private function imagePath(): string
    {
        $imageName = 'post-'.rand(1, 6).'.jpg';
        $image = public_path('images/samples/'.$imageName);

        $finalPath = '/storage/app/public/laboratories/';
        File::ensureDirectoryExists(base_path($finalPath));

        $imagePath = $finalPath.uniqid().'.jpg';
        copy($image, base_path($imagePath));

        return $imagePath;
    }
}
