<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseReview;
use Illuminate\Database\Seeder;

class CourseReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::query()->each(fn(Course $course) => CourseReview::factory(rand(3, 12))->create([
            'course_id' => $course->id,
        ]));
    }
}
