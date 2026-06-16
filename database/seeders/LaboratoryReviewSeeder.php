<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use App\Models\LaboratoryReview;
use Illuminate\Database\Seeder;

class LaboratoryReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Laboratory::query()->each(fn(Laboratory $module) => LaboratoryReview::factory(rand(3, 12))->create([]));
    }
}
