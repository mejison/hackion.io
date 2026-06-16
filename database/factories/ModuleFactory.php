<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Level;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Module>
 */
class ModuleFactory extends Factory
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
            'active' => fake()->boolean(90),
            'category_id' => Category::query()->forContent()->inRandomOrder()->first()->id,
            'level_id' => Level::query()->inRandomOrder()->first()->id,
            'author_id' => User::query()->inRandomOrder()->first()->id,
            'duration_minutes' => fake()->numberBetween(60, 3600),
        ];
    }

    private function imagePath(): string
    {
        $imageName = 'module-'.rand(1, 8).'.jpg';
        $image = public_path('images/samples/'.$imageName);

        $finalPath = '/storage/app/public/modules/';
        File::ensureDirectoryExists(base_path($finalPath));

        $imagePath = $finalPath.uniqid().'.jpg';
        copy($image, base_path($imagePath));

        return $imagePath;
    }
}
