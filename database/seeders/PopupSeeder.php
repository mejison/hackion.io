<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Popup;

class PopupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'name' => 'topbar_alert_enable',
                'value' => true
            ],
            [
                'name' => 'topbar_alert_description',
                'value' => 'Why use the Academy Website?'
            ],
        ];

        collect($settings)->each(function ($setting) {
            Popup::create($setting);
        });
    }
}
