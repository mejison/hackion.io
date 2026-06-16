<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Course::query()->each(fn(Course $course) => Module::factory(rand(4, 10))->create([
            'course_id' => $course->id,
        ]));
    }
}
