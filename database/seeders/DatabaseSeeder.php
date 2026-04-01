<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create a default test user 
        User::factory()->create([
            'name' => 'Pro_patrick',
            'email' => 'patrickyalo2001@gmail.com',
        ]);

        // 2. Call TaskSeeder to load the MySQL data
        $this->call([
            TaskSeeder::class,
        ]);
    }
}
