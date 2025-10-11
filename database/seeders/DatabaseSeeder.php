<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Add all your seeders here (in correct order)
        $this->call([
            // UserSeeder::class,         // Uncomment if you have this seeder
            // ProductSeeder::class,      // Uncomment if you have this seeder
            OrderSeeder::class,
            UserDetailSeeder::class,     // ✅ Add this line here
        ]);
    }
}
