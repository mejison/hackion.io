<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Sistemas operativos', 'Hacking y pentesting',
            'Bash, scripting y powershell', 'Redes y Wifi', 'Certificaciones'
        ];
        foreach ($names as $name) {
            Category::create([
                'name' => $name,
                'active' => true,
                'type' => Category::TYPE_CONTENT,
            ]);
        }

        $names = ['Pentesting', 'Certificaciones', 'Maquinas'];
        foreach ($names as $name) {
            Category::create([
                'name' => $name,
                'active' => true,
                'type' => Category::TYPE_LABS,
            ]);
        }

        $names = ['Noticias', 'Write-ups', 'Artículos'];
        foreach ($names as $name) {
            Category::create([
                'name' => $name,
                'active' => true,
                'type' => Category::TYPE_BLOG,
            ]);
        }

        $names = ['General', 'Plataform', 'Facturación'];
        foreach ($names as $name) {
            Category::create([
                'name' => $name,
                'active' => true,
                'type' => Category::TYPE_FAQ,
            ]);
        }
    }
}
