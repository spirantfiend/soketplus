<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'SOKETPLUS10',
                'type' => 'percentage',
                'value' => 10,
                'min_spend' => 1500,
                'max_discount' => 500,
                'usage_limit' => 500,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'ELECTRICIAN500',
                'type' => 'fixed',
                'value' => 500,
                'min_spend' => 5000,
                'max_discount' => 500,
                'usage_limit' => 200,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'WELCOME50',
                'type' => 'fixed',
                'value' => 100,
                'min_spend' => 1000,
                'max_discount' => 100,
                'usage_limit' => 1000,
                'starts_at' => now(),
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::updateOrCreate(['code' => $coupon['code']], $coupon);
        }
    }
}
