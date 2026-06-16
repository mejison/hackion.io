<?php

namespace Database\Seeders;

use App\Models\Laboratory;
use Illuminate\Database\Seeder;

class LaboratorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Laboratory::factory(3)->create([
            'challenge_id' => 'ami-020c58d66a0a0675f',
            'full_description' => $this->getDescription(),
        ]);

        Laboratory::each(function (Laboratory $laboratory) {
            for ($i = 0; $i < rand(4, 7); $i++) {
                $laboratory->questions()->create([
                    'question' => fake()->sentence,
                    'answers' => [fake()->word],
                ]);
            }
        });
    }

    private function getDescription()
    {
        return <<<'HTML'
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse lacus risus, vehicula ac dapibus at, vehicula vitae nulla. Sed a metus cursus, euismod libero et, fringilla nisl. Vestibulum ullamcorper cursus tristique. Aenean pulvinar rhoncus massa, a fringilla enim euismod quis. Cras a odio eget mi egestas volutpat.</p>
                            <ul class="mb-0">
                                <li><span class="text-white">Morbi consequat eros et nibh malesuada tempus</span>: Donec dignissim varius eros, vitae porttitor dui volutpat eget. Donec ac lacus enim</li>
                                <li><span class="text-white">Proin mollis nisi quis enim pretium dignissim</span>: Donec dignissim varius eros, vitae porttitor dui volutpat eget. Donec ac lacus enim</li>
                                <li><span class="text-white">Ut sed neque ut quam iaculis hendrerit in eget augue</span>: Donec dignissim varius eros, vitae porttitor dui volutpat eget. Donec ac lacus enim</li>
                                <li><span class="text-white">Quisque in tortor vitae ipsum accumsan aliquam</span>: Donec dignissim varius eros, vitae porttitor dui volutpat eget. Donec ac lacus enim</li>
                                <li><span class="text-white">Integer ut justo at quam consequat malesuada vitae at arcu</span>: Donec dignissim varius eros, vitae porttitor dui volutpat eget. Donec ac lacus enim</li>
                            </ul>
HTML;
    }
}
