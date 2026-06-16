<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Module::query()->each(function (Module $module) {
            for ($i = 1; $i < 2; $i++) {
                Section::factory()->create([
                    'module_id' => $module->id,
                    'pos' => $i,
                ]);
            }
        });
    }
}
