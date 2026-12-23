<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryProductAlignmentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ensure all products are synced with their primary category in the pivot table
        $allProducts = Product::all();
        foreach ($allProducts as $product) {
            DB::table('category_product')->updateOrInsert(
                [
                    'product_id' => $product->id,
                    'category_id' => $product->category_id,
                ],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Map of new catalogue subcategory slug => array of product SKUs
        $alignmentMap = [
            // Electrical > Switches
            'cat-switches' => [
                'P-A011', 'P-A021', 'P-A012', 'P-A022', // Spirit Piano Switches (Green/Grey, 1-way/2-way)
                'HAY-1G1W', 'HAY-1G2W', 'HAY-2G1W', 'HAY-2G2W', 'HAY-3G1W', 'HAY-4G1W', 'HAY-20DP', // Harmony Gang Switches
            ],

            // Electrical > Sockets
            'cat-sockets' => [
                'P-A031', 'P-A032', // Spirit Piano 2-pin sockets
                'HAY-3P13', 'HAY-2P10', 'HAY-5P13', 'HAY-8P13', 'HAY-3RP16', // Harmony Switched Sockets
                'HAY-TV', 'HAY-TEL&INT', // Telecom & TV outlets
                'CS-AM51', 'CS-AM81', 'CS-AP51', 'CS-AP81', // Metal & Plastic Combination Sockets
            ],

            // Electrical > Plugs
            'cat-plugs' => [
                'PL-A021', 'PL-A022', // 2-Pin Round Plugs
                'PL-A011', 'PL-A012', // 13A 3-Pin Plugs
            ],

            // Electrical > Power Strips & Extension Boards
            'cat-power-strips' => [
                'EX-A4P1-3P-3M', 'EX-A5P1-3P-3M', 'EX-A4P1-3P-5M', 'EX-A5P1-3P-5M',
                'EX-A4P1-2P-3M', 'EX-A5P1-2P-3M', 'EX-A4P1-2P-5M', 'EX-A5P1-2P-5M',
            ],
            'cat-extension-boards' => [
                'EX-A4P1-3P-3M', 'EX-A5P1-3P-3M', 'EX-A4P1-3P-5M', 'EX-A5P1-3P-5M',
                'EX-A4P1-2P-3M', 'EX-A5P1-2P-3M', 'EX-A4P1-2P-5M', 'EX-A5P1-2P-5M',
            ],

            // Electrical > Holders (Round Batten, Big & Square, Pendant, Ceiling Roses)
            'cat-holders' => [
                'RH-A0E1', 'RH-A0B1', 'RH-A0B2', 'RH-ABE1', 'RH-ABE1-G', 'RH-B0B2',
                'BH-A0B1', 'BH-A0B2', 'BH-A0E1', 'BH-ABE1', 'BH-ABE2',
                'SH-B0B1', 'SH-B0E1', 'SH-BBE1', 'SH-BBE2', 'SH-A0B1', 'SH-A0E1', 'SH-ABE1',
                'PH-B0B2', 'PH-A0B1', 'PH-C0B1', 'PH-C0E1', 'PH-CBE1',
                'CR-A011', 'CR-A012', 'CR-B011', 'CR-B012', 'CR-C011', 'CR-C012',
            ],

            // Electrical > Regulators
            'cat-regulators' => [
                'P-A071', 'P-A072', // Spirit Piano Fan Regulators
                'HAY-FR150', // Harmony Fan Regulator
            ],

            // Electrical > Door Bells
            'cat-door-bells' => [
                'P-A061', 'P-A062', // Spirit Piano Bell Push
                'HAY-BP', // Harmony Bell Push
            ],

            // Protection > Fuse
            'cat-fuse' => [
                'P-A041', 'P-A042', // Spirit Piano Fuse (Green & Grey)
            ],

            // Lighting > LED Bulbs
            'cat-led-bulbs' => [
                'TRD-NB5W-B', 'TRD-NB5W-E', 'TRD-NB12W-B', 'TRD-NB12W-E',
                'TRD-NB15W-B', 'TRD-NB15W-E', 'TRD-NB20W-B', 'TRD-NB20W-E',
            ],

            // Lighting > Emergency Lights
            'cat-emergency-lights' => [
                'HDS-EMB12W-B', 'HDS-EMB12W-E', // Emergency LED Bulb 12W
            ],
        ];

        foreach ($alignmentMap as $catSlug => $skus) {
            $category = Category::where('slug', $catSlug)->first();
            if (!$category) {
                continue;
            }

            $products = Product::whereIn('sku', $skus)->get();
            foreach ($products as $product) {
                DB::table('category_product')->updateOrInsert(
                    [
                        'product_id' => $product->id,
                        'category_id' => $category->id,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
