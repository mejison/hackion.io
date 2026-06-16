<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseFeature;
use Illuminate\Database\Seeder;

class CourseFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::query()->each(fn(Course $course) => CourseFeature::factory(6)->create([
            'course_id' => $course->id,
        ])
        );
    }
}
