<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        if (config('app.env') === 'production') {
            $this->runProductionSeeds();
        } else {
            $this->runDevelopmentSeeds();
        }
    }

    /**
     * Run the seeds for production environment.
     *
     * @return void
     */
    private function runProductionSeeds()
    {
        $this->call([
            StaticPageSeeder::class,
            //UserSeeder::class,
            LevelSeeder::class,
            CategorySeeder::class,
            //CourseSeeder::class,
            //CourseFeatureSeeder::class,
            //ModuleSeeder::class,
            //SectionSeeder::class,
            //LessonSeeder::class,
            LaboratorySeeder::class,
            FaqSeeder::class,
        ]);
    }

    /**
     * Run the seeds for development environment.
     *
     * @return void
     */
    private function runDevelopmentSeeds()
    {
        $this->call([
            StaticPageSeeder::class,
            UserSeeder::class,
            LevelSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class,
            CourseReviewSeeder::class,
            CourseFeatureSeeder::class,
            ModuleSeeder::class,
            SectionSeeder::class,
            LessonSeeder::class,
            LaboratorySeeder::class,
            LaboratoryReviewSeeder::class,
            FaqSeeder::class,
            BlogPostSeeder::class,
            PopupSeeder::class,
        ]);
    }
}
