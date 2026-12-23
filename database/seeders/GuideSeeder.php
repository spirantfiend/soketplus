<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        $guides = [
            [
                'title' => 'Electrical Cable Sizing & Load Calculation Guide for Residential & Commercial Units',
                'slug' => 'cable-sizing-load-calculation-guide',
                'category' => 'Engineering Calculations',
                'summary' => 'Understand how to calculate total connected wattage, amperes, voltage drop, and select correct copper cable cross-sections (1.5mm² to 16mm²) for AC, water heaters, and power outlets.',
                'reading_time_minutes' => 7,
                'is_featured' => true,
                'content' => <<<EOT
### Why Cable Sizing Matters
Choosing an undersized cable causes resistive heating, line voltage drops, energy loss, and is the #1 cause of domestic electrical fire hazards.

### The Basic Electrical Formula
For single-phase 220V/230V AC supplies:
$$\text{Current (Amperes)} = \frac{\text{Power (Watts)}}{\text{Voltage (230V)} \times \text{Power Factor (0.85 - 0.95)}}$$

### Quick Reference Sizing Table
1. **1.5 mm² FR Copper**: Lighting circuits, ceiling fans (up to 10A / ~2,200W max continuous).
2. **2.5 mm² FR Copper**: Standard universal 13A/15A socket outlets, microwave ovens, refrigerators (up to 18A / ~4,000W).
3. **4.0 mm² FR Copper**: 1.5 Ton to 2.0 Ton Split Air Conditioners, Instant Water Heaters (Geysers) (up to 26A / ~5,800W).
4. **6.0 mm² FR Copper**: Heavy induction hobs, multi-split ACs, sub-distribution mains (up to 35A / ~7,800W).
5. **10.0 mm² / 16.0 mm² FR Copper**: Main intake from energy meter to consumer distribution board.

### Safe Installation Best Practice
Always select **Flame-Retardant (FR) Low Smoke Zero Halogen (LSZH)** rated cables with copper purity $\ge 99.9\%$.
EOT
            ],
            [
                'title' => 'Understanding MCB vs RCCB vs RCBO: Complete Protection Guide',
                'slug' => 'understanding-mcb-vs-rccb-vs-rcbo',
                'category' => 'Circuit Safety',
                'summary' => 'Clarifying the critical differences between overload protection (MCB), electric shock & earth leakage protection (RCCB), and all-in-one combined protection (RCBO).',
                'reading_time_minutes' => 6,
                'is_featured' => true,
                'content' => <<<EOT
### What Does an MCB (Miniature Circuit Breaker) Do?
An MCB shields wiring and connected appliances against two primary failures:
1. **Overcurrent / Overload**: When too many devices operate simultaneously on a single circuit.
2. **Short Circuit**: When live and neutral wires make direct contact, causing massive surge currents.
*Note: An MCB DOES NOT protect humans from electric shock or earth leakage.*

### What Does an RCCB (Residual Current Circuit Breaker) Do?
An RCCB monitors the balance of current between Live and Neutral. If even a tiny current ($30\text{mA}$) leaks through the casing of an appliance into a human or earth grounding, the RCCB trips instantly (within $40\text{ms}$), saving lives from lethal shocks.
*Note: An RCCB does NOT protect against overload.*

### Why Choose an RCBO?
An RCBO combines both **MCB + RCCB** in a single compact DIN-rail module. It provides full thermal overload, short circuit, and earth leakage shock protection. At Soket Plus, we strongly recommend RCBOs for wet areas (kitchens, bathrooms, outdoor lighting).
EOT
            ],
            [
                'title' => 'IP Ratings Explained: Choosing Outdoor & Bathroom Weatherproof Electrical Boxes',
                'slug' => 'ip-ratings-weatherproof-electrical-guide',
                'category' => 'Installation Guidelines',
                'summary' => 'Learn what IP20, IP44, IP65, and IP66 mean for moisture, dust, and jet water resistance on balconies, gardens, and industrial wash bays.',
                'reading_time_minutes' => 5,
                'is_featured' => false,
                'content' => <<<EOT
### The Anatomy of an IP Code
The Ingress Protection (IP) code consists of two digits:
- **First Digit (0 to 6)**: Solid particle & dust protection (6 = 100% dust-tight).
- **Second Digit (0 to 9)**: Liquid & water ingress protection.

### Common Recommended Ratings:
- **IP20**: Indoor living rooms and dry bedrooms only.
- **IP44**: Splash-proof for bathroom zones outside shower stalls.
- **IP65**: Water jets protected; ideal for covered car porches, verandas, and exterior walls.
- **IP66 / IP67**: High-pressure water jets and temporary submersion; essential for unshielded garden sockets, pool pumps, and industrial yards.
EOT
            ],
        ];

        foreach ($guides as $guide) {
            Guide::updateOrCreate(['slug' => $guide['slug']], $guide);
        }
    }
}
