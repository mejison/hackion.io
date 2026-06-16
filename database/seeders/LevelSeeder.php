<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['Básico', 'Intermedio', 'Avanzado'];

        foreach ($names as $name) {
            Level::create([
                'name' => $name,
            ]);
        }
    }
}
