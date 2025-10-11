<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserDetail;

class UserDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if record already exists
        if (!UserDetail::where('user_id', 2)->exists()) {
            UserDetail::create([
                'user_id' => 2,
                'phone' => '0300-1234567',
                'address' => 'House #123, Saddar',
                'city' => 'Hyderabad',
                'country' => 'Pakistan',
                'dob' => '1995-05-15',
            ]);

            $this->command->info('✅ User details for Admin added successfully.');
        } else {
            $this->command->warn('⚠️ User details for Admin already exist.');
        }
    }
}
