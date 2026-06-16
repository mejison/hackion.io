<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\File;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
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
            'minutes_to_read' => fake()->numberBetween(1, 10),
            'active' => fake()->boolean(90),
            'featured' => fake()->boolean(20),
            'category_id' => Category::query()->forBlog()->inRandomOrder()->first()->id,
        ];
    }

    private function imagePath(): string
    {
        $imageName = 'post-'.rand(1, 5).'.jpg';
        $image = public_path('images/samples/'.$imageName);

        $finalPath = '/storage/app/public/blog-posts/';
        File::ensureDirectoryExists(base_path($finalPath));

        $courseImagePath = $finalPath.uniqid().'.jpg';
        copy($image, base_path($courseImagePath));

        return $courseImagePath;
    }
}
