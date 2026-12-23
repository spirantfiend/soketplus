<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogueCategorySeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            [
                'name' => 'Electrical',
                'slug' => 'electrical',
                'description' => 'Comprehensive electrical equipment including switches, sockets, power strips, holders, regulators, and bells.',
                'icon' => 'zap',
                'display_order' => 10,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'Switches', 'slug' => 'cat-switches', 'icon' => 'toggle-right'],
                    ['name' => 'Sockets', 'slug' => 'cat-sockets', 'icon' => 'plug'],
                    ['name' => 'Plugs', 'slug' => 'cat-plugs', 'icon' => 'power'],
                    ['name' => 'Power Strips', 'slug' => 'cat-power-strips', 'icon' => 'cpu'],
                    ['name' => 'Multi Plugs', 'slug' => 'cat-multi-plugs', 'icon' => 'grid'],
                    ['name' => 'Holders', 'slug' => 'cat-holders', 'icon' => 'disc'],
                    ['name' => 'Regulators', 'slug' => 'cat-regulators', 'icon' => 'sliders'],
                    ['name' => 'Door Bells', 'slug' => 'cat-door-bells', 'icon' => 'bell'],
                    ['name' => 'Extension Boards', 'slug' => 'cat-extension-boards', 'icon' => 'layers'],
                ],
            ],
            [
                'name' => 'Protection',
                'slug' => 'protection',
                'description' => 'Circuit breakers, residual current devices, surge protectors, and distribution boards for electrical safety.',
                'icon' => 'shield',
                'display_order' => 11,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'MCB', 'slug' => 'cat-mcb', 'icon' => 'shield-check'],
                    ['name' => 'MCCB', 'slug' => 'cat-mccb', 'icon' => 'shield-alert'],
                    ['name' => 'RCCB', 'slug' => 'cat-rccb', 'icon' => 'shield'],
                    ['name' => 'RCBO', 'slug' => 'cat-rcbo', 'icon' => 'check-circle'],
                    ['name' => 'Fuse', 'slug' => 'cat-fuse', 'icon' => 'zap-off'],
                    ['name' => 'Surge Protection', 'slug' => 'cat-surge-protection', 'icon' => 'activity'],
                    ['name' => 'Distribution Boards', 'slug' => 'cat-distribution-boards', 'icon' => 'box'],
                ],
            ],
            [
                'name' => 'Wiring',
                'slug' => 'wiring',
                'description' => 'Electrical cables, wires, terminal blocks, connectors, glands, and conduit solutions.',
                'icon' => 'cable',
                'display_order' => 12,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'Cables', 'slug' => 'cat-cables', 'icon' => 'cable'],
                    ['name' => 'Wires', 'slug' => 'cat-wires', 'icon' => 'git-commit'],
                    ['name' => 'Terminals', 'slug' => 'cat-terminals', 'icon' => 'terminal'],
                    ['name' => 'Connectors', 'slug' => 'wiring-connectors', 'icon' => 'link-2'],
                    ['name' => 'Cable Ties', 'slug' => 'cat-cable-ties', 'icon' => 'minimize-2'],
                    ['name' => 'Cable Glands', 'slug' => 'cat-cable-glands', 'icon' => 'lock'],
                    ['name' => 'Conduits', 'slug' => 'cat-conduits', 'icon' => 'circle'],
                ],
            ],
            [
                'name' => 'Lighting',
                'slug' => 'lighting-catalogue',
                'description' => 'Commercial, residential, and emergency lighting panels, downlights, and spotlights.',
                'icon' => 'lightbulb',
                'display_order' => 13,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'LED Bulbs', 'slug' => 'cat-led-bulbs', 'icon' => 'lightbulb'],
                    ['name' => 'LED Panels', 'slug' => 'cat-led-panels', 'icon' => 'square'],
                    ['name' => 'Downlights', 'slug' => 'cat-downlights', 'icon' => 'arrow-down-circle'],
                    ['name' => 'Spotlights', 'slug' => 'cat-spotlights', 'icon' => 'target'],
                    ['name' => 'Floodlights', 'slug' => 'cat-floodlights', 'icon' => 'sun'],
                    ['name' => 'Strip Lights', 'slug' => 'cat-strip-lights', 'icon' => 'align-justify'],
                    ['name' => 'Emergency Lights', 'slug' => 'cat-emergency-lights', 'icon' => 'battery-charging'],
                ],
            ],
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Power supplies, chargers, power adapters, modules, sensors, and electronic components.',
                'icon' => 'cpu',
                'display_order' => 14,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'Adapters', 'slug' => 'cat-adapters', 'icon' => 'shuffle'],
                    ['name' => 'Chargers', 'slug' => 'cat-chargers', 'icon' => 'battery'],
                    ['name' => 'Power Supplies', 'slug' => 'cat-power-supplies', 'icon' => 'zap'],
                    ['name' => 'Components', 'slug' => 'cat-components', 'icon' => 'component'],
                    ['name' => 'Modules', 'slug' => 'cat-modules', 'icon' => 'server'],
                    ['name' => 'Sensors', 'slug' => 'electronics-sensors', 'icon' => 'radar'],
                    ['name' => 'Connectors', 'slug' => 'electronics-connectors', 'icon' => 'plug-2'],
                ],
            ],
            [
                'name' => 'Smart Home',
                'slug' => 'smart-home',
                'description' => 'Smart home automation, WiFi smart switches, smart plugs, lights, and automated controllers.',
                'icon' => 'home',
                'display_order' => 15,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'Smart Switches', 'slug' => 'cat-smart-switches', 'icon' => 'smartphone'],
                    ['name' => 'Smart Plugs', 'slug' => 'cat-smart-plugs', 'icon' => 'wifi'],
                    ['name' => 'Smart Lights', 'slug' => 'cat-smart-lights', 'icon' => 'sparkles'],
                    ['name' => 'Sensors', 'slug' => 'smart-sensors', 'icon' => 'radio'],
                    ['name' => 'Controllers', 'slug' => 'cat-controllers', 'icon' => 'sliders-horizontal'],
                ],
            ],
            [
                'name' => 'Tools',
                'slug' => 'tools',
                'description' => 'Electrician testing equipment, multimeters, pliers, screwdrivers, and precision crimping tools.',
                'icon' => 'wrench',
                'display_order' => 16,
                'is_featured' => false,
                'is_active' => true,
                'children' => [
                    ['name' => 'Tester', 'slug' => 'cat-tester', 'icon' => 'activity'],
                    ['name' => 'Multimeter', 'slug' => 'cat-multimeter', 'icon' => 'gauge'],
                    ['name' => 'Pliers', 'slug' => 'cat-pliers', 'icon' => 'scissors'],
                    ['name' => 'Screwdrivers', 'slug' => 'cat-screwdrivers', 'icon' => 'tool'],
                    ['name' => 'Crimping Tools', 'slug' => 'cat-crimping-tools', 'icon' => 'paperclip'],
                    ['name' => 'Electrical Tools', 'slug' => 'cat-electrical-tools', 'icon' => 'wrench'],
                ],
            ],
        ];

        foreach ($catalogue as $parentData) {
            $children = $parentData['children'] ?? [];
            unset($parentData['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $parentData['slug']],
                $parentData
            );

            foreach ($children as $index => $childData) {
                $childData['parent_id'] = $parent->id;
                $childData['display_order'] = $index + 1;
                $childData['is_featured'] = false;
                $childData['is_active'] = true;

                Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    $childData
                );
            }
        }
    }
}
