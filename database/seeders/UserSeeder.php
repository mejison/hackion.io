<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'student']);

        User::factory()->create([
            'username' => 'admin',
            'password' => bcrypt('secret'),
        ])->assignRole('admin');

        User::factory(10)
            ->create([
                'password' => Hash::make('secret'),
            ])->each(function ($user) {
                $user->assignRole('student');
            });
    }
}
