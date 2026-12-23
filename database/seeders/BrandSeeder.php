<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            [
                'name' => 'Soket Plus',
                'slug' => 'soket-plus',
                'origin_country' => 'Bangladesh',
                'website' => 'https://soketplus.com',
                'description' => 'Premium manufacturer of high-end architectural switches, sockets, holders, emergency lighting, and electrical accessories in Bangladesh.',
                'logo' => '/images/logo.png',
                'is_featured' => true,
            ],
        ];

        foreach ($brands as $brandData) {
            Brand::updateOrCreate(['slug' => $brandData['slug']], $brandData);
        }
    }
}
