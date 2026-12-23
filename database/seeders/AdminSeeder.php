<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            ['email' => 'admin@soketplus.com', 'name' => 'Soket Plus Super Administrator', 'role' => 'super_admin'],
            ['email' => 'subadmin@soketplus.com', 'name' => 'General Admin', 'role' => 'admin'],
            ['email' => 'products@soketplus.com', 'name' => 'Product Manager', 'role' => 'product_manager'],
            ['email' => 'orders@soketplus.com', 'name' => 'Order Manager', 'role' => 'order_manager'],
            ['email' => 'content@soketplus.com', 'name' => 'Content Manager', 'role' => 'content_manager'],
            ['email' => 'marketing@soketplus.com', 'name' => 'Marketing Manager', 'role' => 'marketing_manager'],
            ['email' => 'support@soketplus.com', 'name' => 'Support Agent', 'role' => 'support_agent'],
        ];

        foreach ($admins as $admin) {
            Admin::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => Hash::make('admin12345'),
                    'role' => $admin['role'],
                    'is_active' => true,
                ]
            );
        }
    }
}
