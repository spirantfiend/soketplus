<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Spirit Piano Series',
                'slug' => 'spirit-piano-series',
                'description' => 'Classic piano switches, 2-way switches, 2-pin sockets, fuses, indicators, bell pushes, and fan regulators in signature Green & Grey finishes.',
                'icon' => 'toggle-right',
                'image' => '/images/products/spirit-piano-green.svg',
                'display_order' => 1,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Piano Switches & 2-Way', 'slug' => 'spirit-piano-switches', 'icon' => 'sliders-horizontal'],
                    ['name' => 'Piano Sockets & Fuses', 'slug' => 'spirit-piano-sockets-fuses', 'icon' => 'plug-2'],
                    ['name' => 'Piano Regulators & Accessories', 'slug' => 'spirit-piano-regulators', 'icon' => 'gauge'],
                ],
            ],
            [
                'name' => 'Harmony Modular Series',
                'slug' => 'harmony-modular-series',
                'description' => 'Architectural frameless modular switches (1 to 4 Gang), heavy 20A DP, multi-pin switched sockets, TV, and telecom outlets.',
                'icon' => 'layout-grid',
                'image' => '/images/products/harmony-switch.svg',
                'display_order' => 2,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Harmony Gang Switches', 'slug' => 'harmony-gang-switches', 'icon' => 'toggle-left'],
                    ['name' => 'Harmony Switched Sockets', 'slug' => 'harmony-switched-sockets', 'icon' => 'plug'],
                    ['name' => 'Harmony Telecom & TV Outlets', 'slug' => 'harmony-telecom-tv', 'icon' => 'tv'],
                ],
            ],
            [
                'name' => 'Holders & Ceiling Roses',
                'slug' => 'holders-ceiling-roses',
                'description' => 'Heavy-duty Round Batten Holders, Big Holders, Square Holders (with & without decorative rings), Pendant Holders, and Ceiling Roses in E27 & B22.',
                'icon' => 'sun',
                'image' => '/images/products/holder.svg',
                'display_order' => 3,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Round Batten Holders', 'slug' => 'round-batten-holders', 'icon' => 'disc'],
                    ['name' => 'Big & Square Holders', 'slug' => 'big-square-holders', 'icon' => 'square'],
                    ['name' => 'Pendant Holders', 'slug' => 'pendant-holders', 'icon' => 'arrow-down-circle'],
                    ['name' => 'Ceiling Roses', 'slug' => 'ceiling-roses', 'icon' => 'circle'],
                ],
            ],
            [
                'name' => 'Multi-Bit Extension Sockets',
                'slug' => 'extension-sockets',
                'description' => 'High-capacity 4-Bits and 5-Bits multi-outlet extension power strips with heavy 3-pin flat and 2-pin round cables (3m & 5m lengths).',
                'icon' => 'cpu',
                'image' => '/images/products/extension-socket.svg',
                'display_order' => 4,
                'is_featured' => true,
                'children' => [
                    ['name' => '3-Pin Flat Cable Extensions', 'slug' => '3pin-flat-extensions', 'icon' => 'cable'],
                    ['name' => '2-Pin Round Cable Extensions', 'slug' => '2pin-round-extensions', 'icon' => 'network'],
                ],
            ],
            [
                'name' => 'Combination Sockets',
                'slug' => 'combination-sockets',
                'description' => 'Heavy-duty 5-Pin and 8-Pin combination power outlets with integrated switch controls in robust Metal and fire-retardant Plastic enclosures.',
                'icon' => 'zap',
                'image' => '/images/products/combination-socket.svg',
                'display_order' => 5,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Metal Combination Sockets', 'slug' => 'metal-combination-sockets', 'icon' => 'shield'],
                    ['name' => 'Plastic Combination Sockets', 'slug' => 'plastic-combination-sockets', 'icon' => 'box'],
                ],
            ],
            [
                'name' => 'Mounting Boxes & Enclosures',
                'slug' => 'mounting-boxes',
                'description' => 'Single, Double, and Triple Surface Mounting Boxes (33mm, 38mm blue Zn) and Conceal Wall Enclosures in standard Red and Grey.',
                'icon' => 'box',
                'image' => '/images/products/mounting-box.svg',
                'display_order' => 6,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Surface Mounting Boxes', 'slug' => 'surface-mounting-boxes', 'icon' => 'layers'],
                    ['name' => 'Conceal Mounting Boxes', 'slug' => 'conceal-mounting-boxes', 'icon' => 'inbox'],
                ],
            ],
            [
                'name' => 'Plugs & Connectors',
                'slug' => 'power-plugs',
                'description' => 'Heavy-duty 2-Pin round plugs and fused 13A 3-Pin electrical plugs in White & Grey finishes with solid brass contact pins.',
                'icon' => 'power',
                'image' => '/images/products/power-plug.svg',
                'display_order' => 7,
                'is_featured' => true,
                'children' => [
                    ['name' => '2-Pin Round Plugs', 'slug' => '2pin-round-plugs', 'icon' => 'plug-2'],
                    ['name' => '13A 3-Pin Plugs', 'slug' => '13a-3pin-plugs', 'icon' => 'plug'],
                ],
            ],
            [
                'name' => 'LED Bulbs & Lighting',
                'slug' => 'led-lighting',
                'description' => 'High-efficiency Trend LED energy-saving bulbs (5W, 12W, 15W, 20W in B22 & E27) and rechargeable Emergency LED 12W backup bulbs.',
                'icon' => 'lightbulb',
                'image' => '/images/products/led-bulb.svg',
                'display_order' => 8,
                'is_featured' => true,
                'children' => [
                    ['name' => 'Emergency Rechargeable Bulbs', 'slug' => 'emergency-led-bulbs', 'icon' => 'battery-charging'],
                    ['name' => 'Trend LED Standard Bulbs', 'slug' => 'trend-led-bulbs', 'icon' => 'sun'],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $children = $catData['children'] ?? [];
            unset($catData['children']);

            $parent = Category::updateOrCreate(['slug' => $catData['slug']], $catData);

            foreach ($children as $index => $childData) {
                $childData['parent_id'] = $parent->id;
                $childData['display_order'] = $index + 1;
                $childData['is_active'] = true;
                Category::updateOrCreate(['slug' => $childData['slug']], $childData);
            }
        }
    }
}
