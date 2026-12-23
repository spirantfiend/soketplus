<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Customer User
        User::updateOrCreate(
            ['email' => 'customer@soketplus.com'],
            [
                'name' => 'Tanvir Ahmed',
                'password' => Hash::make('customer123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Core Seeders
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            GuideSeeder::class,
            CouponSeeder::class,
        ]);
    }
}
