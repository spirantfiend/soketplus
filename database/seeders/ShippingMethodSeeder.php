<?php

namespace Database\Seeders;

use App\Models\ShippingMethod;
use Illuminate\Database\Seeder;

class ShippingMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            [
                'name' => 'Inside Dhaka Standard Delivery',
                'code' => 'dhaka_standard',
                'cost' => 60.00,
                'estimated_delivery' => '24-48 Hours',
                'min_order_free' => 3000.00,
                'description' => 'Fast parcel delivery within Dhaka Metropolitan area via insured courier.',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'name' => 'Outside Dhaka District Delivery',
                'code' => 'outside_dhaka',
                'cost' => 120.00,
                'estimated_delivery' => '2-4 Business Days',
                'min_order_free' => 5000.00,
                'description' => 'Delivery across all 64 districts in Bangladesh via Steadfast, RedX or SA Paribahan.',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'name' => 'Express Same-Day Dispatch (Dhaka)',
                'code' => 'dhaka_express',
                'cost' => 150.00,
                'estimated_delivery' => 'Same-Day (Order before 1 PM)',
                'min_order_free' => null,
                'description' => 'Priority direct rider dispatch for urgent electrical contractor requirements.',
                'is_active' => true,
                'display_order' => 3,
            ],
            [
                'name' => 'Factory Warehouse Self-Pickup',
                'code' => 'factory_pickup',
                'cost' => 0.00,
                'estimated_delivery' => 'Ready in 2 Hours',
                'min_order_free' => null,
                'description' => 'Collect directly from Soket Plus Factory Store, Plot 42 Electric Ave, Dhaka.',
                'is_active' => true,
                'display_order' => 4,
            ],
        ];

        foreach ($methods as $method) {
            ShippingMethod::updateOrCreate(['code' => $method['code']], $method);
        }
    }
}
