<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create basic fuel station roles
        User::factory()->create([
            'name' => 'Day Shift Worker',
            'email' => 'day@station.com',
        ]);

        User::factory()->create([
            'name' => 'Night Shift Worker',
            'email' => 'night@station.com',
        ]);

        User::factory()->create([
            'name' => 'Station Owner',
            'email' => 'owner@station.com',
        ]);
    }
}
