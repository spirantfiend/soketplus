<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductDataModelBackfillSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $p) {
            $updates = [
                'manufacturer' => 'Soket Plus',
                'country_of_origin' => 'Bangladesh',
                'product_type' => 'simple',
                'stock_status' => $p->stock_quantity > 0 ? 'in_stock' : 'out_of_stock',
                'tax_rate' => 0.00,
                'voltage' => '220V - 250V AC',
                'frequency' => '50/60 Hz',
                'warranty' => true,
                'warranty_period' => $p->warranty_period ?: '1 Year Official Replacement Warranty',
                'is_new_arrival' => true,
                'published_at' => $p->created_at ?: now(),
            ];

            // Material & Color heuristics
            if (str_contains($p->name, '(Green)')) {
                $updates['color'] = 'Green';
                $updates['material'] = 'Flame-Retardant Polycarbonate with Silver Alloy Contacts';
            } elseif (str_contains($p->name, '(Grey)') || str_contains($p->name, 'Grey')) {
                $updates['color'] = 'Grey';
                $updates['material'] = 'Flame-Retardant Polycarbonate with Silver Alloy Contacts';
            } elseif (str_contains($p->name, 'Metal')) {
                $updates['material'] = 'Pressed Steel Metal Enclosure & Polycarbonate';
            } elseif (str_contains($p->name, 'Plastic')) {
                $updates['material'] = 'High-Impact Fire-Resistant Polymer';
            } else {
                $updates['color'] = 'White / Standard';
                $updates['material'] = 'High-Grade Polycarbonate & Solid Brass Terminals';
            }

            // Dimensions & Weight heuristics
            if (str_contains($p->sku, 'P-A') || str_contains($p->sku, 'HAY-')) {
                $updates['length'] = 8.6;
                $updates['width'] = 8.6;
                $updates['height'] = 3.2;
                $updates['weight'] = 0.12; // 120g
                $updates['size'] = '86mm × 86mm Standard Plate';
            } elseif (str_contains($p->sku, 'EX-')) {
                $updates['length'] = 32.0;
                $updates['width'] = 7.5;
                $updates['height'] = 4.0;
                $updates['weight'] = 0.85; // 850g
                $updates['size'] = str_contains($p->name, '5m') ? '5 Metres Cable' : '3 Metres Cable';
            } elseif (str_contains($p->sku, 'TRD-') || str_contains($p->sku, 'HDS-')) {
                $updates['length'] = 6.0;
                $updates['width'] = 6.0;
                $updates['height'] = 11.5;
                $updates['weight'] = 0.09; // 90g
                $updates['size'] = str_contains($p->name, 'B22') ? 'B22 Pin Cap' : 'E27 Screw Cap';
            }

            // Power heuristics
            if (preg_match('/(\d+W)/', $p->name, $matches)) {
                $updates['power'] = $matches[1];
            }

            // Current heuristics
            if (preg_match('/(\d+A)/', $p->name, $matches)) {
                $updates['current'] = $matches[1];
            } elseif (str_contains($p->sku, 'P-A')) {
                $updates['current'] = '6A / 10A';
            }

            // Features and Applications
            if (str_contains($p->sku, 'EX-')) {
                $updates['features'] = [
                    'Heavy-gauge pure copper internal conductor strip',
                    'Built-in safety master switch with neon power indicator',
                    'Universal multi-bit sockets compatible with flat & round plugs',
                    'Fire-resistant high-impact engineering plastic housing'
                ];
                $updates['applications'] = ['Office Workstations', 'Home Theaters', 'IT & Computer Equipment'];
            } elseif (str_contains($p->sku, 'TRD-') || str_contains($p->sku, 'HDS-')) {
                $updates['features'] = [
                    'Over 85% energy savings compared to incandescent lamps',
                    'Integrated constant current driver with surge protection',
                    'High lumen output with zero flicker and true color rendering',
                    str_contains($p->sku, 'HDS-') ? 'Automatic 4-hour battery backup during power outages' : 'Long lifespan rated at 25,000 operational hours'
                ];
                $updates['applications'] = ['Residential Rooms', 'Commercial Shops', 'Corridors & Balconies'];
            } else {
                $updates['features'] = [
                    'Manufactured strictly compliant with BDS & IEC standards',
                    '100% solid brass terminal clamps for maximum conductivity',
                    'Flame-retardant grade polymer tested to 850°C glow wire test',
                    'Smooth tactile click feel with high-cycle mechanical durability'
                ];
                $updates['applications'] = ['Residential Apartments', 'Corporate Offices', 'Commercial Complexes'];
            }

            // Mark featured items as best sellers as well
            if ($p->is_featured) {
                $updates['is_best_seller'] = true;
            }

            $p->update($updates);
        }
    }
}
