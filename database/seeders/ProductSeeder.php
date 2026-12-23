<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $soketPlus = Brand::where('slug', 'soket-plus')->first() ?? Brand::first();
        $schneider = Brand::where('slug', 'schneider-electric')->first() ?? $soketPlus;
        $legrand = Brand::where('slug', 'legrand')->first() ?? $soketPlus;
        $abb = Brand::where('slug', 'abb')->first() ?? $soketPlus;
        $siemens = Brand::where('slug', 'siemens')->first() ?? $soketPlus;

        // Cache categories map
        $categories = Category::all()->keyBy('slug');
        $defaultCat = Category::where('slug', 'spirit-piano-series')->first() ?? Category::first();

        $pdfProducts = array (
  0 => 
  array (
    'sl' => 1,
    'sku' => 'P-A011',
    'name' => 'Spirit Piano Switch (Green)',
    'price' => 40.8,
    'cat' => 'spirit-piano-switches',
    'image' => 'spirit-piano-green',
    'desc' => 'Premium 1-way piano switch featuring high-grade fire-retardant polycarbonate with signature Spirit Green indicator accent and silver alloy contact points.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10AX',
      'Color' => 'White / Green Accent',
      'Material' => 'Flame-Retardant Polycarbonate',
      'Standard' => 'BDS / IEC 60669-1',
    ),
    'featured' => true,
  ),
  1 => 
  array (
    'sl' => 2,
    'sku' => 'P-A021',
    'name' => 'Spirit Piano 2-way Switch (Green)',
    'price' => 51.6,
    'cat' => 'spirit-piano-switches',
    'image' => 'spirit-piano-green',
    'desc' => 'Dual-control 2-way piano switch ideal for staircase, hallway, and bedside two-point switching circuits with signature Spirit Green accent.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10AX',
      'Circuit' => '2-Way SPDT',
      'Color' => 'White / Green Accent',
      'Material' => 'Flame-Retardant Polycarbonate',
    ),
    'featured' => false,
  ),
  2 => 
  array (
    'sl' => 3,
    'sku' => 'P-A031',
    'name' => 'Spirit Piano 2 pin socket (Green)',
    'price' => 43.0,
    'cat' => 'spirit-piano-sockets-fuses',
    'image' => 'spirit-piano-green',
    'desc' => 'Heavy-duty 2-pin electrical wall socket with resilient phosphor bronze spring contacts ensuring firm grip for 2-pin round and flat plugs.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10A',
      'Color' => 'White / Green Accent',
      'Pin Type' => '2-Pin Euro/US Standard',
      'Safety' => 'Shuttered Contacts',
    ),
    'featured' => true,
  ),
  3 => 
  array (
    'sl' => 4,
    'sku' => 'P-A041',
    'name' => 'Spirit Piano Fuse (Green)',
    'price' => 64.5,
    'cat' => 'spirit-piano-sockets-fuses',
    'image' => 'spirit-piano-green',
    'desc' => 'Quick-replaceable safety fuse carrier module with ceramic cartridge protection to shield domestic appliances from overcurrent spikes.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Fuse Rating' => '10A / 16A Cartridge',
      'Color' => 'White / Green Accent',
      'Material' => 'Ceramic & Polycarbonate',
    ),
    'featured' => false,
  ),
  4 => 
  array (
    'sl' => 5,
    'sku' => 'P-A051',
    'name' => 'Spirit Piano Indicator (Green)',
    'price' => 41.9,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-green',
    'desc' => 'Low-power neon locator indicator module with soft green diffusion lens providing easy orientation in dark rooms and power status feedback.',
    'specs' => 
    array (
      'Voltage' => '220-250V AC',
      'Power Consumption' => '< 0.5W',
      'Lamp Type' => 'Long-life Neon',
      'Color' => 'White / Green Diffuser',
    ),
    'featured' => false,
  ),
  5 => 
  array (
    'sl' => 6,
    'sku' => 'P-A061',
    'name' => 'Spirit Piano Bell Push (Green)',
    'price' => 43.0,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-green',
    'desc' => 'Spring-return momentary bell push button designed for door chimes, gate bells, and staff paging systems with durable actuation mechanism.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '6A',
      'Action' => 'Momentary Push-to-Make',
      'Color' => 'White / Green Accent',
    ),
    'featured' => false,
  ),
  6 => 
  array (
    'sl' => 7,
    'sku' => 'P-A071',
    'name' => 'Spirit Piano Fan Regulator (Green)',
    'price' => 215.0,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-green',
    'desc' => 'Step-type capacitor electronic ceiling fan regulator providing silent, hum-free speed control with energy-efficient stepped regulation.',
    'specs' => 
    array (
      'Voltage' => '220-240V AC 50Hz',
      'Max Load' => '100W / 120W Fan',
      'Type' => '5-Step Rotary Electronic',
      'Color' => 'White / Green Accent',
    ),
    'featured' => true,
  ),
  7 => 
  array (
    'sl' => 8,
    'sku' => 'P-A012',
    'name' => 'Spirit Piano Switch (Grey)',
    'price' => 40.8,
    'cat' => 'spirit-piano-switches',
    'image' => 'spirit-piano-grey',
    'desc' => 'Modern Anthracite Grey finish 1-way piano switch engineered with heavy brass terminals and silver-plated contact surfaces for modern interiors.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10AX',
      'Color' => 'Matte Grey / Charcoal',
      'Material' => 'UV-Stabilized Polycarbonate',
    ),
    'featured' => false,
  ),
  8 => 
  array (
    'sl' => 9,
    'sku' => 'P-A022',
    'name' => 'Spirit Piano 2-Way Switch (Grey)',
    'price' => 51.6,
    'cat' => 'spirit-piano-switches',
    'image' => 'spirit-piano-grey',
    'desc' => 'Sleek Grey 2-way dual-switching piano switch with tactile response and spark-suppressing internal rocker design.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10AX',
      'Circuit' => '2-Way SPDT',
      'Color' => 'Matte Grey',
    ),
    'featured' => false,
  ),
  9 => 
  array (
    'sl' => 10,
    'sku' => 'P-A032',
    'name' => 'Spirit Piano 2 pin socket (Grey)',
    'price' => 43.0,
    'cat' => 'spirit-piano-sockets-fuses',
    'image' => 'spirit-piano-grey',
    'desc' => 'Anthracite Grey 2-pin universal electrical wall socket with resilient copper alloy contacts designed for 20,000+ insertions.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '10A',
      'Color' => 'Matte Grey',
      'Pin Type' => '2-Pin Round & Flat',
    ),
    'featured' => false,
  ),
  10 => 
  array (
    'sl' => 11,
    'sku' => 'P-A042',
    'name' => 'Spirit Piano Fuse (Grey)',
    'price' => 64.5,
    'cat' => 'spirit-piano-sockets-fuses',
    'image' => 'spirit-piano-grey',
    'desc' => 'Grey finish safety fuse unit equipped with high rupture ceramic element for sub-circuit overcurrent protection.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Fuse Rating' => '10A / 16A',
      'Color' => 'Matte Grey',
      'Material' => 'Fire-Resistant Body',
    ),
    'featured' => false,
  ),
  11 => 
  array (
    'sl' => 12,
    'sku' => 'P-A052',
    'name' => 'Spirit Piano Indicator (Grey)',
    'price' => 41.9,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-grey',
    'desc' => 'Architectural Grey neon indicator module with precision bezel and warm orange-red neon glow for circuit alive signaling.',
    'specs' => 
    array (
      'Voltage' => '220-250V AC',
      'Power Consumption' => '< 0.5W',
      'Color' => 'Matte Grey with Neon Indicator',
    ),
    'featured' => false,
  ),
  12 => 
  array (
    'sl' => 13,
    'sku' => 'P-A062',
    'name' => 'Spirit Piano Bell Push (Grey)',
    'price' => 43.0,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-grey',
    'desc' => 'Architectural Grey momentary bell push with smooth ergonomic keypress and copper alloy return springs.',
    'specs' => 
    array (
      'Voltage' => '250V AC',
      'Current Rating' => '6A',
      'Color' => 'Matte Grey',
      'Action' => 'Momentary Switch',
    ),
    'featured' => false,
  ),
  13 => 
  array (
    'sl' => 14,
    'sku' => 'P-A072',
    'name' => 'Spirit Piano Fan Regulator (Grey)',
    'price' => 215.0,
    'cat' => 'spirit-piano-regulators',
    'image' => 'spirit-piano-grey',
    'desc' => '5-step hum-free capacitor speed controller in sophisticated Grey finish, engineered for noiseless operation of all standard ceiling fans.',
    'specs' => 
    array (
      'Voltage' => '220-240V AC',
      'Max Load' => '120W',
      'Control' => '5-Step Stepped Dial',
      'Color' => 'Matte Grey',
    ),
    'featured' => true,
  ),
  14 => 
  array (
    'sl' => 15,
    'sku' => 'RH-A0E1',
    'name' => 'Round Batten Holder-E27',
    'price' => 68.8,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'High-temperature resistant round batten lamp holder with precision threaded E27 Edison screw base and solid brass screw terminals.',
    'specs' => 
    array (
      'Base Type' => 'E27 Screw',
      'Voltage' => '250V AC',
      'Max Lamp Power' => '100W',
      'Material' => 'Heat-Resistant Polycarbonate & Brass',
    ),
    'featured' => false,
  ),
  15 => 
  array (
    'sl' => 16,
    'sku' => 'RH-A0B1',
    'name' => 'Round Batten Holder-B22',
    'price' => 68.8,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'Heavy-duty ceiling and wall batten holder with standard B22 bayonet socket, stainless steel retention springs, and brass plunger pins.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Voltage' => '250V AC',
      'Max Lamp Power' => '100W',
      'Color' => 'Gloss White',
    ),
    'featured' => true,
  ),
  16 => 
  array (
    'sl' => 17,
    'sku' => 'RH-A0B2',
    'name' => 'Round Batten Holder-B22(Grey)',
    'price' => 68.8,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'Modern Grey edition B22 bayonet batten lamp holder designed to complement modern ceiling decors and exposed conduit installations.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Voltage' => '250V AC',
      'Color' => 'Matte Grey',
      'Max Lamp Power' => '100W',
    ),
    'featured' => false,
  ),
  17 => 
  array (
    'sl' => 18,
    'sku' => 'RH-ABE1',
    'name' => 'Round Batten Holder -E27/B22',
    'price' => 75.2,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'Universal 2-in-1 combo batten holder accommodating both E27 screw bulbs and B22 pin bulbs with interchangeable heavy brass inner sleeve.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
      'Material' => 'Reinforced PBT',
    ),
    'featured' => true,
  ),
  18 => 
  array (
    'sl' => 19,
    'sku' => 'RH-ABE1-G',
    'name' => 'Round Batten Holder -E27/B22(Grey)',
    'price' => 75.2,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'Dual universal E27 & B22 combo batten holder in premium Grey finish for versatile domestic and commercial bulb fittings.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Voltage' => '250V AC',
      'Color' => 'Matte Grey',
      'Material' => 'Reinforced PBT',
    ),
    'featured' => false,
  ),
  19 => 
  array (
    'sl' => 20,
    'sku' => 'BH-A0B1',
    'name' => 'Big Holder-B22',
    'price' => 111.8,
    'cat' => 'big-square-holders',
    'image' => 'holder',
    'desc' => 'Large diameter heavy-gauge B22 batten holder with oversized mounting base cover for concealing ceiling junction blemishes.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Diameter' => 'Extra Large 120mm Base',
      'Voltage' => '250V AC',
      'Material' => 'Heavy Bakelite & Brass',
    ),
    'featured' => false,
  ),
  20 => 
  array (
    'sl' => 21,
    'sku' => 'BH-A0B2',
    'name' => 'Big Holder-B22(Grey)',
    'price' => 111.8,
    'cat' => 'big-square-holders',
    'image' => 'holder',
    'desc' => 'Architectural Grey oversized B22 holder with robust thermal dissipation and wide screw mounting flange.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Diameter' => 'Extra Large 120mm Base',
      'Color' => 'Grey',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  21 => 
  array (
    'sl' => 22,
    'sku' => 'BH-A0E1',
    'name' => 'Big Holder -E27',
    'price' => 111.8,
    'cat' => 'big-square-holders',
    'image' => 'holder',
    'desc' => 'Large diameter E27 Edison screw base holder with high wattage heat sink and solid brass threaded ring.',
    'specs' => 
    array (
      'Base Type' => 'E27 Screw',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
      'Material' => 'High Heat Phenolic Resin',
    ),
    'featured' => false,
  ),
  22 => 
  array (
    'sl' => 23,
    'sku' => 'BH-ABE1',
    'name' => 'Big Holder - E27/B22',
    'price' => 118.2,
    'cat' => 'big-square-holders',
    'image' => 'holder',
    'desc' => 'Universal combo oversized holder supporting both E27 screw and B22 pin bulbs with reinforced ceiling mounting base.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Base Size' => '120mm Wide',
      'Voltage' => '250V AC',
      'Color' => 'White',
    ),
    'featured' => true,
  ),
  23 => 
  array (
    'sl' => 24,
    'sku' => 'BH-ABE2',
    'name' => 'Big Holder - E27/B22(Grey)',
    'price' => 118.2,
    'cat' => 'big-square-holders',
    'image' => 'holder',
    'desc' => 'Oversized universal combo holder in contemporary Grey finish, featuring dual E27 and B22 lamp base compatibility.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Base Size' => '120mm Wide',
      'Color' => 'Grey',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  24 => 
  array (
    'sl' => 25,
    'sku' => 'CR-A011',
    'name' => 'Small Ceiling Rose',
    'price' => 60.2,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Standard 3-terminal small ceiling rose with integrated cord grip and screw-off cover for hanging pendant luminaires and fans.',
    'specs' => 
    array (
      'Terminals' => '3-Plate Loop-in Brass',
      'Voltage' => '250V AC',
      'Max Cord Weight' => '5 kg',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  25 => 
  array (
    'sl' => 26,
    'sku' => 'CR-A012',
    'name' => 'Small Ceiling Rose ( Grey )',
    'price' => 60.2,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Compact 3-terminal ceiling rose in modern Grey finish with twist-lock protective cover and cord clamp mechanism.',
    'specs' => 
    array (
      'Terminals' => '3-Plate Loop-in Brass',
      'Voltage' => '250V AC',
      'Color' => 'Matte Grey',
    ),
    'featured' => false,
  ),
  26 => 
  array (
    'sl' => 27,
    'sku' => 'CR-B011',
    'name' => 'Big Ceiling Rose',
    'price' => 107.5,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Heavy-gauge large diameter ceiling rose with spacious internal wiring compartment, 4 heavy brass terminals, and reinforced hook boss.',
    'specs' => 
    array (
      'Terminals' => '4-Terminal Heavy Brass',
      'Diameter' => 'Extra Large 110mm',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  27 => 
  array (
    'sl' => 28,
    'sku' => 'CR-B012',
    'name' => 'Big Ceiling Rose(Grey)',
    'price' => 107.5,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Large diameter ceiling rose in architectural Grey with heavy brass loop-in terminal block and strain-relief cable clamp.',
    'specs' => 
    array (
      'Terminals' => '4-Terminal Heavy Brass',
      'Diameter' => '110mm',
      'Color' => 'Matte Grey',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  28 => 
  array (
    'sl' => 29,
    'sku' => 'RH-B0B2',
    'name' => 'Batten holder- B22 200W GLS',
    'price' => 118.2,
    'cat' => 'round-batten-holders',
    'image' => 'holder',
    'desc' => 'High-power 200W rated industrial GLS batten holder with ceramic inner core and high-heat brass contacts for demanding environments.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Max Lamp Power' => '200W Heavy GLS',
      'Voltage' => '250V AC',
      'Core' => 'Ceramic & Heavy Bakelite',
    ),
    'featured' => false,
  ),
  29 => 
  array (
    'sl' => 30,
    'sku' => 'PH-B0B2',
    'name' => 'Pendant Holder-B B22, 200W GLS',
    'price' => 76.0,
    'cat' => 'pendant-holders',
    'image' => 'holder',
    'desc' => 'Suspension pendant lamp holder rated for 200W incandescent and high-bay bulbs with reinforced cord suspension grip and ceramic heat sleeve.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Max Lamp Power' => '200W',
      'Mounting' => 'Cord Hanging / Pendant',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  30 => 
  array (
    'sl' => 31,
    'sku' => 'PH-A0B1',
    'name' => 'Pendant Holder-A B22 PP+GF',
    'price' => 55.0,
    'cat' => 'pendant-holders',
    'image' => 'holder',
    'desc' => 'Glass-fiber reinforced polypropylene (PP+GF) pendant holder offering superior impact resistance and thermal stability for hanging lights.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Material' => 'PP + Glass Fiber (PP+GF)',
      'Voltage' => '250V AC',
      'Features' => 'Impact Resistant',
    ),
    'featured' => false,
  ),
  31 => 
  array (
    'sl' => 32,
    'sku' => 'PH-C0B1',
    'name' => 'Pendant Holder-C B22',
    'price' => 56.0,
    'cat' => 'pendant-holders',
    'image' => 'holder',
    'desc' => 'Classic bell-shape B22 bayonet pendant hanging holder with brass terminal inserts and threaded shade ring for lampshades.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Voltage' => '250V AC',
      'Accessory' => 'Includes Shade Ring',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  32 => 
  array (
    'sl' => 33,
    'sku' => 'PH-C0E1',
    'name' => 'Pendant Holder-C E27',
    'price' => 56.0,
    'cat' => 'pendant-holders',
    'image' => 'holder',
    'desc' => 'Standard E27 Edison screw hanging pendant holder with threaded shade collar suitable for modern decorative drop lamps.',
    'specs' => 
    array (
      'Base Type' => 'E27 Screw',
      'Voltage' => '250V AC',
      'Accessory' => 'Includes Shade Ring',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  33 => 
  array (
    'sl' => 34,
    'sku' => 'PH-CBE1',
    'name' => 'Pendant Holder-C E27/B22',
    'price' => 65.0,
    'cat' => 'pendant-holders',
    'image' => 'holder',
    'desc' => 'Dual universal combo hanging pendant holder supporting both E27 and B22 lamp caps with integrated cable strain reliever.',
    'specs' => 
    array (
      'Base Type' => 'Dual E27 / B22 Universal',
      'Voltage' => '250V AC',
      'Mounting' => 'Suspension Cord',
    ),
    'featured' => false,
  ),
  34 => 
  array (
    'sl' => 35,
    'sku' => 'EX-A4P1-3P-3M',
    'name' => '4 Bits Extension Socket, 3pin Flat Cable 3m',
    'price' => 1680.0,
    'cat' => '3pin-flat-extensions',
    'image' => 'extension-socket',
    'desc' => 'Heavy-duty 4-gang multi-outlet power strip with 3-meter heavy 3-pin flat power cable, master neon switch, and surge suppression.',
    'specs' => 
    array (
      'Outlets' => '4-Way Universal Sockets',
      'Cable Length' => '3 Meters Heavy Flat Cord',
      'Plug Type' => '13A 3-Pin Fused Plug',
      'Max Power' => '2500W 10A/13A',
      'Safety' => 'Integrated Surge & Overload Protection',
    ),
    'featured' => true,
  ),
  35 => 
  array (
    'sl' => 36,
    'sku' => 'EX-A5P1-3P-3M',
    'name' => '5 Bits Extension Socket , 3pin Flat Cable 3m',
    'price' => 1780.0,
    'cat' => '3pin-flat-extensions',
    'image' => 'extension-socket',
    'desc' => 'High-capacity 5-gang extension power board with 3-meter flat heavy copper core wire, child safety shutters, and master control switch.',
    'specs' => 
    array (
      'Outlets' => '5-Way Universal Multi-Bit',
      'Cable Length' => '3 Meters Flat Cable',
      'Plug Type' => '3-Pin Heavy Plug',
      'Max Load' => '2500W 250V~',
    ),
    'featured' => false,
  ),
  36 => 
  array (
    'sl' => 37,
    'sku' => 'EX-A4P1-3P-5M',
    'name' => '4 Bits Extension Socket , 3pin Flat Cable 5m',
    'price' => 2250.0,
    'cat' => '3pin-flat-extensions',
    'image' => 'extension-socket',
    'desc' => 'Long-reach 5-meter heavy 4-bits extension strip featuring 3-pin flat cable for conference tables, home theaters, and workshops.',
    'specs' => 
    array (
      'Outlets' => '4-Way Universal Sockets',
      'Cable Length' => '5 Meters Extra Long Flat Cord',
      'Max Power' => '2500W',
      'Fire Retardant' => '750°C Glow-Wire Tested',
    ),
    'featured' => true,
  ),
  37 => 
  array (
    'sl' => 38,
    'sku' => 'EX-A5P1-3P-5M',
    'name' => '5 Bits Extension Socket , 3pin Flat Cable 5m',
    'price' => 2350.0,
    'cat' => '3pin-flat-extensions',
    'image' => 'extension-socket',
    'desc' => 'Flagship 5-outlet heavy extension power strip with 5-meter flat 3-pin cable, copper busbar internal construction, and indicator switch.',
    'specs' => 
    array (
      'Outlets' => '5-Way Universal Multi-Bit',
      'Cable Length' => '5 Meters Heavy Flat Cable',
      'Max Power' => '2500W 13A Max',
      'Conductor' => '100% Pure Electrolytic Copper',
    ),
    'featured' => true,
  ),
  38 => 
  array (
    'sl' => 39,
    'sku' => 'EX-A4P1-2P-3M',
    'name' => '4 Bits Extension Socket , 2pin Round, Cable 3m',
    'price' => 1450.0,
    'cat' => '2pin-round-extensions',
    'image' => 'extension-socket',
    'desc' => 'Versatile 4-outlet extension socket equipped with 3-meter round flexible power cord and molded 2-pin round plug.',
    'specs' => 
    array (
      'Outlets' => '4-Way Universal Multi-Bit',
      'Cable Length' => '3 Meters Flexible Round Cord',
      'Plug Type' => '2-Pin Round Plug',
      'Max Load' => '2000W 10A',
    ),
    'featured' => false,
  ),
  39 => 
  array (
    'sl' => 40,
    'sku' => 'EX-A5P1-2P-3M',
    'name' => '5 Bits Extension Socket , 2pin Round, Cable 3m',
    'price' => 1550.0,
    'cat' => '2pin-round-extensions',
    'image' => 'extension-socket',
    'desc' => '5-outlet universal power board featuring 3-meter round flexible cable and standard 2-pin round connection.',
    'specs' => 
    array (
      'Outlets' => '5-Way Universal Multi-Bit',
      'Cable Length' => '3 Meters Round Cord',
      'Plug Type' => '2-Pin Round Plug',
      'Max Power' => '2000W',
    ),
    'featured' => false,
  ),
  40 => 
  array (
    'sl' => 41,
    'sku' => 'EX-A4P1-2P-5M',
    'name' => '4 Bits Extension Socket , 2pin Round, Cable 5m',
    'price' => 1930.0,
    'cat' => '2pin-round-extensions',
    'image' => 'extension-socket',
    'desc' => 'Extended 5-meter reach 4-bits power extension cord with durable round outer sheath and 2-pin round power connection.',
    'specs' => 
    array (
      'Outlets' => '4-Way Universal Sockets',
      'Cable Length' => '5 Meters Round Cord',
      'Plug Type' => '2-Pin Round Plug',
      'Max Power' => '2000W',
    ),
    'featured' => false,
  ),
  41 => 
  array (
    'sl' => 42,
    'sku' => 'EX-A5P1-2P-5M',
    'name' => '5 Bits Extension Socket , 2pin Round, Cable 5m',
    'price' => 2030.0,
    'cat' => '2pin-round-extensions',
    'image' => 'extension-socket',
    'desc' => 'Heavy-duty 5-bits 5-meter power extension board featuring heavy round flexible insulation and neon on/off switch.',
    'specs' => 
    array (
      'Outlets' => '5-Way Universal Sockets',
      'Cable Length' => '5 Meters Round Cord',
      'Plug Type' => '2-Pin Round Plug',
      'Max Power' => '2000W',
    ),
    'featured' => false,
  ),
  42 => 
  array (
    'sl' => 43,
    'sku' => 'MB-S011',
    'name' => 'Single Surfac1e Mounting Box,33mm',
    'price' => 28.0,
    'cat' => 'surface-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Slim 33mm depth single-gang surface mounting back box molded from high-impact PVC with multiple conduit knockouts.',
    'specs' => 
    array (
      'Gang' => '1-Gang Surface Mount',
      'Depth' => '33mm',
      'Material' => 'High-Impact Fire Retardant PVC',
      'Knockouts' => '20mm Standard',
    ),
    'featured' => false,
  ),
  43 => 
  array (
    'sl' => 44,
    'sku' => 'MB-S011-BOX',
    'name' => 'Single Surfac1e Mounting Box,33mm Box',
    'price' => 30.0,
    'cat' => 'surface-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Packaged single-gang 33mm surface enclosure box with adjustable brass mounting lugs and included installation screws.',
    'specs' => 
    array (
      'Gang' => '1-Gang Surface Mount Boxed',
      'Depth' => '33mm',
      'Hardware' => 'Includes Brass Screw Lugs',
    ),
    'featured' => false,
  ),
  44 => 
  array (
    'sl' => 45,
    'sku' => 'MB-S012',
    'name' => 'Single Surfac1e Mounting Box,38mm,blue Zn',
    'price' => 34.0,
    'cat' => 'surface-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Deep 38mm single-gang surface box featuring corrosion-resistant blue zinc-plated grounding screws and deeper internal cavity for bulkier wiring.',
    'specs' => 
    array (
      'Gang' => '1-Gang Deep Surface Box',
      'Depth' => '38mm Deep Cavity',
      'Finish' => 'Blue Zinc (Zn) Plated Fittings',
      'Material' => 'Rigid PVC',
    ),
    'featured' => false,
  ),
  45 => 
  array (
    'sl' => 46,
    'sku' => 'MB-S021',
    'name' => 'Double Surface Mounting Box',
    'price' => 52.0,
    'cat' => 'surface-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Dual-gang surface mounting box accommodating twin switches, double sockets, or combination accessories with rigid center rib.',
    'specs' => 
    array (
      'Gang' => '2-Gang Double Surface Box',
      'Depth' => '35mm',
      'Material' => 'Rigid Flame-Retardant PVC',
    ),
    'featured' => false,
  ),
  46 => 
  array (
    'sl' => 47,
    'sku' => 'MB-S031',
    'name' => 'Triple Surface Mounting Box',
    'price' => 75.2,
    'cat' => 'surface-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => '3-gang heavy surface mounting pattress box designed for multi-gang switch plates and power distribution clusters.',
    'specs' => 
    array (
      'Gang' => '3-Gang Triple Surface Box',
      'Material' => 'Reinforced PVC',
      'Depth' => '35mm',
    ),
    'featured' => false,
  ),
  47 => 
  array (
    'sl' => 48,
    'sku' => 'CS-AM51',
    'name' => '5-Pin Combination Socket(Metal)',
    'price' => 345.0,
    'cat' => 'metal-combination-sockets',
    'image' => 'combination-socket',
    'desc' => 'Industrial-grade 5-pin universal switched combination socket housed in heavy die-cast metal faceplate for commercial robustness.',
    'specs' => 
    array (
      'Type' => '5-Pin Universal Switched Socket',
      'Faceplate' => 'Heavy Metal Clad / Brushed Metal',
      'Current Rating' => '13A / 15A 250V~',
      'Features' => 'Heavy Integrated Toggle Switch',
    ),
    'featured' => true,
  ),
  48 => 
  array (
    'sl' => 49,
    'sku' => 'CS-AM81',
    'name' => '8-Pin Combination Socket(Metal)',
    'price' => 410.0,
    'cat' => 'metal-combination-sockets',
    'image' => 'combination-socket',
    'desc' => 'High-capacity 8-pin multi-standard combination power unit in metal housing, compatible with British, Euro, and American plug standards.',
    'specs' => 
    array (
      'Type' => '8-Pin Universal Multi-Standard Socket',
      'Enclosure' => 'Rugged Metal Construction',
      'Current Rating' => '16A 250V~',
      'Safety' => 'Built-in Switch & Grounding Tab',
    ),
    'featured' => true,
  ),
  49 => 
  array (
    'sl' => 50,
    'sku' => 'CS-AP51',
    'name' => '5-Pin Combination Socket(Plastic)',
    'price' => 285.0,
    'cat' => 'plastic-combination-sockets',
    'image' => 'combination-socket',
    'desc' => 'Self-contained 5-pin switched combination socket made with flame-retardant engineered plastic for residential power points.',
    'specs' => 
    array (
      'Type' => '5-Pin Switched Combination',
      'Material' => 'Fire-Retardant Polycarbonate',
      'Current Rating' => '13A / 15A',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  50 => 
  array (
    'sl' => 51,
    'sku' => 'CS-AP81',
    'name' => '8-Pin Combination Socket (Plastic)',
    'price' => 350.0,
    'cat' => 'plastic-combination-sockets',
    'image' => 'combination-socket',
    'desc' => 'Versatile 8-pin universal multi-pin switched socket with polycarbonate enclosure, shuttered contacts, and neon status light.',
    'specs' => 
    array (
      'Type' => '8-Pin Multi-Standard Combination',
      'Material' => 'Polycarbonate Plastic',
      'Current Rating' => '16A 250V~',
    ),
    'featured' => true,
  ),
  51 => 
  array (
    'sl' => 52,
    'sku' => 'SH-B0B1',
    'name' => 'Square Holder-B22',
    'price' => 125.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Modern architectural square batten holder with standard B22 bayonet socket, solid brass contacts, and clean geometric profile.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Shape' => 'Square Architectural Profile',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  52 => 
  array (
    'sl' => 53,
    'sku' => 'SH-B0E1',
    'name' => 'Square Holder-E27',
    'price' => 125.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Square profile batten lamp holder featuring precision E27 Edison screw threads and internal heat barrier.',
    'specs' => 
    array (
      'Base Type' => 'E27 Screw',
      'Shape' => 'Square Architectural Profile',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  53 => 
  array (
    'sl' => 54,
    'sku' => 'SH-BBE1',
    'name' => 'Square Holder-2 IN 1',
    'price' => 129.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Dual 2-in-1 combo square batten holder accepting both E27 screw and B22 bayonet bulbs with built-in decorative golden ring accent.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Trim' => 'With Decorative Ring',
      'Shape' => 'Square',
      'Voltage' => '250V AC',
    ),
    'featured' => true,
  ),
  54 => 
  array (
    'sl' => 55,
    'sku' => 'SH-BBE2',
    'name' => 'Square Holder-2 IN 1(Grey)',
    'price' => 129.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Grey edition dual 2-in-1 square batten holder with golden decorative accent ring for architectural ceilings.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Trim' => 'With Decorative Accent',
      'Color' => 'Matte Grey',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  55 => 
  array (
    'sl' => 56,
    'sku' => 'SH-A0B1',
    'name' => 'Square Holder-B22 without decorative ring',
    'price' => 125.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Minimalist flush square batten holder without decorative ring, featuring clean B22 bayonet socket and hidden fixings.',
    'specs' => 
    array (
      'Base Type' => 'B22 Bayonet',
      'Design' => 'Minimalist Plain Bezel (No Ring)',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  56 => 
  array (
    'sl' => 57,
    'sku' => 'SH-A0E1',
    'name' => 'Square Holder-E27 without decorative ring',
    'price' => 125.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Flush square profile E27 Edison lamp holder with pure clean finish without decorative ring, ideal for contemporary spaces.',
    'specs' => 
    array (
      'Base Type' => 'E27 Screw',
      'Design' => 'Plain Bezel (No Ring)',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  57 => 
  array (
    'sl' => 58,
    'sku' => 'SH-ABE1',
    'name' => 'Square Holder-2 in 1 without decorative ring',
    'price' => 134.0,
    'cat' => 'big-square-holders',
    'image' => 'square-holder',
    'desc' => 'Universal 2-in-1 combo square batten holder without decorative ring, compatible with both E27 and B22 lamp types.',
    'specs' => 
    array (
      'Base Type' => 'Universal Dual E27 / B22',
      'Design' => 'Plain Architectural Bezel',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  58 => 
  array (
    'sl' => 59,
    'sku' => 'CR-C011',
    'name' => 'Ceiling Rose',
    'price' => 125.0,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Premium architectural ceiling rose featuring heavy-duty 4-way solid brass terminal bridge and easy twist-fit cover.',
    'specs' => 
    array (
      'Terminals' => '4-Terminal Heavy Bridge',
      'Voltage' => '250V AC',
      'Color' => 'Gloss White',
    ),
    'featured' => false,
  ),
  59 => 
  array (
    'sl' => 60,
    'sku' => 'CR-C012',
    'name' => 'Ceiling Rose(Grey)',
    'price' => 125.0,
    'cat' => 'ceiling-roses',
    'image' => 'ceiling-rose',
    'desc' => 'Architectural Grey ceiling rose with heavy brass terminals for hanging decorative chandeliers and modern pendant lamps.',
    'specs' => 
    array (
      'Terminals' => '4-Terminal Heavy Bridge',
      'Color' => 'Matte Grey',
      'Voltage' => '250V AC',
    ),
    'featured' => false,
  ),
  60 => 
  array (
    'sl' => 61,
    'sku' => 'MB-C011',
    'name' => 'Conceal Mounting Box (Red)',
    'price' => 54.0,
    'cat' => 'conceal-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Heavy-gauge flush concealed electrical wall box in high-visibility Red, equipped with sturdy brass threaded inserts for masonry embedding.',
    'specs' => 
    array (
      'Type' => 'Concealed In-Wall Box',
      'Color' => 'Red High-Visibility',
      'Material' => 'Shock-Resistant Unbreakable Polymer',
      'Knockouts' => 'Multi-Size Pipe Entry',
    ),
    'featured' => false,
  ),
  61 => 
  array (
    'sl' => 62,
    'sku' => 'MB-C012',
    'name' => 'Conceal Mounting Box (Grey)',
    'price' => 54.0,
    'cat' => 'conceal-mounting-boxes',
    'image' => 'mounting-box',
    'desc' => 'Flush conceal wall mounting enclosure in Grey polymer, engineered for concrete casting and brick wall mortaring.',
    'specs' => 
    array (
      'Type' => 'Concealed In-Wall Box',
      'Color' => 'Industrial Grey',
      'Material' => 'Heavy Polymer with Brass Lugs',
    ),
    'featured' => false,
  ),
  62 => 
  array (
    'sl' => 63,
    'sku' => 'PL-A021',
    'name' => '2-Pin Round Plug',
    'price' => 65.0,
    'cat' => '2pin-round-plugs',
    'image' => 'power-plug',
    'desc' => 'Heavy-duty 2-pin round electrical plug with solid brass prongs, internal cord clamp, and fire-resistant casing.',
    'specs' => 
    array (
      'Rating' => '10A 250V~',
      'Pin Style' => '2-Pin Round Euro Pin',
      'Color' => 'Gloss White',
      'Material' => 'Shatterproof Polycarbonate',
    ),
    'featured' => false,
  ),
  63 => 
  array (
    'sl' => 64,
    'sku' => 'PL-A022',
    'name' => '2-Pin Round Plug(Grey)',
    'price' => 65.0,
    'cat' => '2pin-round-plugs',
    'image' => 'power-plug',
    'desc' => 'Modern Grey 2-pin round plug with solid brass contact pins and ergonomic finger grip ridges.',
    'specs' => 
    array (
      'Rating' => '10A 250V~',
      'Pin Style' => '2-Pin Round',
      'Color' => 'Matte Grey',
    ),
    'featured' => false,
  ),
  64 => 
  array (
    'sl' => 65,
    'sku' => 'PL-A011',
    'name' => '13A 3-Pin Plug (White)',
    'price' => 155.0,
    'cat' => '13a-3pin-plugs',
    'image' => 'power-plug',
    'desc' => 'British Standard BS 1363 certified 13A 3-pin fused plug with replaceable cartridge fuse and insulated safety sleeves on live/neutral pins.',
    'specs' => 
    array (
      'Rating' => '13A 250V~',
      'Standard' => 'BS 1363 Certified',
      'Fuse' => '13A Ceramic Cartridge Fuse Included',
      'Color' => 'Pure White',
    ),
    'featured' => true,
  ),
  65 => 
  array (
    'sl' => 66,
    'sku' => 'PL-A012',
    'name' => '13A 3-Pin Plug (Grey)',
    'price' => 155.0,
    'cat' => '13a-3pin-plugs',
    'image' => 'power-plug',
    'desc' => 'Grey finish 13A 3-pin fused safety plug designed for computer equipment, heavy domestic appliances, and air coolers.',
    'specs' => 
    array (
      'Rating' => '13A 250V~',
      'Standard' => 'BS 1363 Standard',
      'Fuse' => 'Built-in 13A Fuse',
      'Color' => 'Matte Grey',
    ),
    'featured' => false,
  ),
  66 => 
  array (
    'sl' => 67,
    'sku' => 'HAY-1G1W',
    'name' => 'Harmony 1gang 1way',
    'price' => 155.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony Architectural series 1-gang 1-way frameless designer wall switch with whisper-quiet tactile click and silver alloy contacts.',
    'specs' => 
    array (
      'Gang' => '1-Gang 1-Way',
      'Rating' => '10AX 250V~',
      'Series' => 'Harmony Frameless Series',
      'Color' => 'Polar White',
      'Mechanism' => 'Micro-Gap Silent Click',
    ),
    'featured' => true,
  ),
  67 => 
  array (
    'sl' => 68,
    'sku' => 'HAY-1G2W',
    'name' => 'Harmony 1gang 2way',
    'price' => 183.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony modular 1-gang 2-way dual-control switch for stairways and bedrooms, featuring seamless frameless faceplate.',
    'specs' => 
    array (
      'Gang' => '1-Gang 2-Way',
      'Rating' => '10AX 250V~',
      'Circuit' => 'SPDT 2-Way Switching',
      'Series' => 'Harmony Modular',
    ),
    'featured' => false,
  ),
  68 => 
  array (
    'sl' => 69,
    'sku' => 'HAY-2G1W',
    'name' => 'Harmony 2gang 1way',
    'price' => 228.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony series 2-gang 1-way double switch plate for independent control of two light circuits in one sleek module.',
    'specs' => 
    array (
      'Gang' => '2-Gang 1-Way',
      'Rating' => '10AX 250V~',
      'Series' => 'Harmony Frameless',
      'Color' => 'Polar White',
    ),
    'featured' => true,
  ),
  69 => 
  array (
    'sl' => 70,
    'sku' => 'HAY-2G2W',
    'name' => 'Harmony 2gang 2way',
    'price' => 283.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony series 2-gang 2-way dual-point switch for controlling two independent lighting zones with multi-way switching.',
    'specs' => 
    array (
      'Gang' => '2-Gang 2-Way',
      'Rating' => '10AX 250V~',
      'Series' => 'Harmony Frameless',
    ),
    'featured' => false,
  ),
  70 => 
  array (
    'sl' => 71,
    'sku' => 'HAY-3G1W',
    'name' => 'Harmony 3gang 1way',
    'price' => 312.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony 3-gang 1-way multi-switch with 3 slim rockers on a single standard wall plate, saving wall space and installation time.',
    'specs' => 
    array (
      'Gang' => '3-Gang 1-Way',
      'Rating' => '10AX 250V~',
      'Series' => 'Harmony Frameless',
      'Color' => 'Polar White',
    ),
    'featured' => true,
  ),
  71 => 
  array (
    'sl' => 72,
    'sku' => 'HAY-4G1W',
    'name' => 'Harmony 4gang 1way',
    'price' => 360.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony 4-gang 1-way quad-switch panel controlling four independent lighting circuits with ultra-smooth responsive rocker action.',
    'specs' => 
    array (
      'Gang' => '4-Gang 1-Way',
      'Rating' => '10AX 250V~',
      'Series' => 'Harmony Frameless',
      'Color' => 'Polar White',
    ),
    'featured' => true,
  ),
  72 => 
  array (
    'sl' => 73,
    'sku' => 'HAY-20DP',
    'name' => 'Harmony 20A DP Switch',
    'price' => 565.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Heavy-duty 20 Amp Double Pole (DP) isolator switch with neon power indicator for geysers, water heaters, and 1.5 ton air conditioners.',
    'specs' => 
    array (
      'Current Rating' => '20A 250V~ Double Pole',
      'Features' => 'Dual Pole Isolation (Phase + Neutral) with Neon Indicator',
      'Application' => 'Water Heaters & ACs',
    ),
    'featured' => true,
  ),
  73 => 
  array (
    'sl' => 74,
    'sku' => 'HAY-BP',
    'name' => 'Harmony Bell Push',
    'price' => 280.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Harmony architectural bell push button with discrete door chime symbol and soft blue LED locator guide for night visibility.',
    'specs' => 
    array (
      'Rating' => '10A 250V~ Momentary',
      'Features' => 'Bell Symbol & LED Locator',
      'Series' => 'Harmony Frameless',
    ),
    'featured' => false,
  ),
  74 => 
  array (
    'sl' => 75,
    'sku' => 'HAY-3P13',
    'name' => 'Harmony 13A Socket',
    'price' => 416.0,
    'cat' => 'harmony-switched-sockets',
    'image' => 'harmony-socket',
    'desc' => 'Harmony 13A British standard square pin socket with safety shutter system and low-resistance copper alloy terminal clips.',
    'specs' => 
    array (
      'Rating' => '13A 250V~',
      'Standard' => 'BS 1363 Standard',
      'Shutters' => 'Child-Proof Safety Shutters',
      'Color' => 'Polar White',
    ),
    'featured' => false,
  ),
  75 => 
  array (
    'sl' => 76,
    'sku' => 'HAY-2P10',
    'name' => 'Harmony 10A 2-pin socket with switch',
    'price' => 306.0,
    'cat' => 'harmony-switched-sockets',
    'image' => 'harmony-socket',
    'desc' => 'Harmony 10A 2-pin electrical wall socket with integrated dedicated control switch for convenient local power cutoff.',
    'specs' => 
    array (
      'Rating' => '10A 250V~',
      'Configuration' => '2-Pin Socket + Single Pole Switch',
      'Series' => 'Harmony Frameless',
    ),
    'featured' => false,
  ),
  76 => 
  array (
    'sl' => 77,
    'sku' => 'HAY-5P13',
    'name' => 'Harmony 13A 5 pin socket with switch',
    'price' => 395.0,
    'cat' => 'harmony-switched-sockets',
    'image' => 'harmony-socket',
    'desc' => 'Universal 5-pin combined multi-socket with built-in ON/OFF rocker switch, accommodating 2-pin, 3-pin round, and 3-pin flat plugs.',
    'specs' => 
    array (
      'Rating' => '13A 250V~',
      'Outlets' => '5-Pin Universal Aperture with Integrated Switch',
      'Safety' => 'Safety Shutters',
    ),
    'featured' => true,
  ),
  77 => 
  array (
    'sl' => 78,
    'sku' => 'HAY-8P13',
    'name' => 'Harmony 13A 8-pin socket with switch',
    'price' => 457.0,
    'cat' => 'harmony-switched-sockets',
    'image' => 'harmony-socket',
    'desc' => 'Harmony 8-pin multi-standard socket with switch supporting all worldwide electrical plugs without adapters.',
    'specs' => 
    array (
      'Rating' => '13A 250V~',
      'Outlets' => '8-Pin Multi-Standard Universal with Switch',
      'Series' => 'Harmony Frameless',
    ),
    'featured' => true,
  ),
  78 => 
  array (
    'sl' => 79,
    'sku' => 'HAY-3RP16',
    'name' => 'Harmony 16A 3-pin round socket with switch',
    'price' => 492.0,
    'cat' => 'harmony-switched-sockets',
    'image' => 'harmony-socket',
    'desc' => 'Heavy-duty 16A 3-pin round socket with dedicated control switch for high-draw appliances like microwave ovens and water pumps.',
    'specs' => 
    array (
      'Rating' => '16A 250V~ High Power',
      'Pin Style' => '3-Pin Round Heavy Gauge with Switch',
      'Application' => 'Kitchen & Heavy Appliances',
    ),
    'featured' => true,
  ),
  79 => 
  array (
    'sl' => 80,
    'sku' => 'HAY-TV',
    'name' => 'Harmony TV socket',
    'price' => 291.0,
    'cat' => 'harmony-telecom-tv',
    'image' => 'harmony-socket',
    'desc' => 'Harmony coaxial 75-ohm television antenna socket with shielded metal housing for crystal-clear satellite and cable TV reception.',
    'specs' => 
    array (
      'Connector' => 'Coaxial 75 Ohm Female',
      'Frequency' => '5 - 1000 MHz',
      'Loss' => '< 1.5 dB Insertion Loss',
      'Series' => 'Harmony Frameless',
    ),
    'featured' => false,
  ),
  80 => 
  array (
    'sl' => 81,
    'sku' => 'HAY-TEL&INT',
    'name' => 'Harmony TEL & INT socket',
    'price' => 655.0,
    'cat' => 'harmony-telecom-tv',
    'image' => 'harmony-socket',
    'desc' => 'Dual combo RJ11 telephone and RJ45 Cat6 high-speed Gigabit Ethernet Internet outlet module in frameless Harmony faceplate.',
    'specs' => 
    array (
      'Ports' => 'RJ11 (Telephone) + RJ45 Cat6 (Internet)',
      'Bandwidth' => 'Up to 1 Gbps Gigabit Ethernet',
      'Shielding' => 'Gold-Plated Contact Pins',
    ),
    'featured' => true,
  ),
  81 => 
  array (
    'sl' => 82,
    'sku' => 'HAY-FR150',
    'name' => 'Harmony 150W fan regulator',
    'price' => 574.0,
    'cat' => 'harmony-gang-switches',
    'image' => 'harmony-switch',
    'desc' => 'Heavy 150W stepped electronic fan regulator matching the frameless Harmony series with 360-degree rotary dial and zero buzzing noise.',
    'specs' => 
    array (
      'Power' => '150W High-Efficiency Load',
      'Type' => 'Stepped Capacitor Hum-Free',
      'Design' => 'Frameless Harmony Architectural',
    ),
    'featured' => true,
  ),
  82 => 
  array (
    'sl' => 83,
    'sku' => 'HDS-EMB12W-B',
    'name' => 'Emergency LED Bulb 12W B22',
    'price' => 880.0,
    'cat' => 'emergency-led-bulbs',
    'image' => 'emergency-bulb',
    'desc' => 'Rechargeable inverter emergency LED bulb 12W with built-in 2200mAh lithium battery providing up to 4 hours of backup lighting during load shedding (B22 bayonet base).',
    'specs' => 
    array (
      'Wattage' => '12W (Equals 75W Incandescent)',
      'Base' => 'B22 Bayonet',
      'Backup Time' => '3 to 4 Hours Continuous',
      'Battery' => '2200mAh Li-ion Automatic Recharge',
      'Lumen' => '1200 Lumens (Daylight 6500K)',
    ),
    'featured' => true,
  ),
  83 => 
  array (
    'sl' => 84,
    'sku' => 'HDS-EMB12W-E',
    'name' => 'Emergency LED Bulb 12W E27',
    'price' => 880.0,
    'cat' => 'emergency-led-bulbs',
    'image' => 'emergency-bulb',
    'desc' => 'Automatic emergency rechargeable inverter LED bulb 12W with E27 screw base, intelligent AC/DC power sensing, and overcharge safety protection.',
    'specs' => 
    array (
      'Wattage' => '12W',
      'Base' => 'E27 Edison Screw',
      'Backup Time' => '3 to 4 Hours Backup',
      'Battery' => 'Li-ion Intelligent Recharge',
      'Lumen' => '1200 Lumens (6500K)',
    ),
    'featured' => true,
  ),
  84 => 
  array (
    'sl' => 85,
    'sku' => 'TRD-NB5W-B',
    'name' => 'Trend LED Bulb 5W B22',
    'price' => 180.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Trend series energy-efficient 5 Watt LED bulb with B22 bayonet cap, frosted anti-glare diffuser, and 85% energy savings.',
    'specs' => 
    array (
      'Wattage' => '5W',
      'Base' => 'B22 Bayonet',
      'Lumen' => '500 Lumens',
      'Color Temp' => '6500K Daylight',
      'Lifespan' => '25,000 Hours',
      'Voltage' => '160-260V Wide Voltage',
    ),
    'featured' => false,
  ),
  85 => 
  array (
    'sl' => 86,
    'sku' => 'TRD-NB5W-E',
    'name' => 'Trend LED Bulb 5W E27',
    'price' => 180.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Trend series 5W E27 screw base LED bulb delivering bright daylight illumination with instant-on flicker-free driver.',
    'specs' => 
    array (
      'Wattage' => '5W',
      'Base' => 'E27 Screw',
      'Lumen' => '500 Lumens',
      'Lifespan' => '25,000 Hours',
    ),
    'featured' => false,
  ),
  86 => 
  array (
    'sl' => 87,
    'sku' => 'TRD-NB12W-B',
    'name' => 'Trend LED Bulb 12W B22',
    'price' => 335.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Popular 12 Watt Trend series LED lamp with B22 pin base, providing 1200 lumens of vivid daylight for living rooms and office desks.',
    'specs' => 
    array (
      'Wattage' => '12W',
      'Base' => 'B22 Bayonet',
      'Lumen' => '1200 Lumens',
      'Efficiency' => '100 lm/W',
      'CRI' => '> 80 Ra',
    ),
    'featured' => true,
  ),
  87 => 
  array (
    'sl' => 88,
    'sku' => 'TRD-NB12W-E',
    'name' => 'Trend LED Bulb 12W E27',
    'price' => 335.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'High-lumen 12W E27 Edison screw Trend LED bulb with aluminum heat sink core ensuring prolonged lamp life.',
    'specs' => 
    array (
      'Wattage' => '12W',
      'Base' => 'E27 Screw',
      'Lumen' => '1200 Lumens',
      'Color Temp' => '6500K Daylight',
    ),
    'featured' => false,
  ),
  88 => 
  array (
    'sl' => 89,
    'sku' => 'TRD-NB15W-B',
    'name' => 'Trend LED Bulb 15W B22',
    'price' => 360.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Powerful 15 Watt Trend LED bulb with B22 bayonet connection, generating 1500 lumens for spacious halls, dining areas, and shops.',
    'specs' => 
    array (
      'Wattage' => '15W',
      'Base' => 'B22 Bayonet',
      'Lumen' => '1500 Lumens',
      'Wide Beam' => '240 Degree Light Distribution',
    ),
    'featured' => true,
  ),
  89 => 
  array (
    'sl' => 90,
    'sku' => 'TRD-NB15W-E',
    'name' => 'Trend LED Bulb 15W E27',
    'price' => 360.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'High-power 15W E27 screw base LED bulb with advanced thermal management and high luminous efficacy.',
    'specs' => 
    array (
      'Wattage' => '15W',
      'Base' => 'E27 Screw',
      'Lumen' => '1500 Lumens',
      'Color Temp' => '6500K Daylight',
    ),
    'featured' => false,
  ),
  90 => 
  array (
    'sl' => 91,
    'sku' => 'TRD-NB20W-B',
    'name' => 'Trend LED Bulb 20W B22',
    'price' => 435.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Commercial grade 20 Watt high-lumen Trend LED bulb with B22 bayonet base, producing 2000 lumens of brilliant illumination for large venues.',
    'specs' => 
    array (
      'Wattage' => '20W Heavy Duty',
      'Base' => 'B22 Bayonet',
      'Lumen' => '2000 Lumens',
      'Power Factor' => '> 0.9 PF',
      'Surge Protection' => '2.5kV Surge Protected',
    ),
    'featured' => true,
  ),
  91 => 
  array (
    'sl' => 92,
    'sku' => 'TRD-NB20W-E',
    'name' => 'Trend LED Bulb 20W E27',
    'price' => 435.0,
    'cat' => 'trend-led-bulbs',
    'image' => 'led-bulb',
    'desc' => 'Ultra-bright 20 Watt E27 screw base LED lamp with reinforced aluminum-plastic composite housing for shops, warehouses, and garages.',
    'specs' => 
    array (
      'Wattage' => '20W Heavy Duty',
      'Base' => 'E27 Screw',
      'Lumen' => '2000 Lumens',
      'Surge Protection' => '2.5kV Built-in Protection',
    ),
    'featured' => true,
  ),
);

        foreach ($pdfProducts as $item) {
            $cat = $categories->get($item['cat']) ?? $categories->get('spirit-piano-series') ?? $defaultCat;
            $price = (float) $item['price'];
            $comparePrice = $item['featured'] ? round($price * 1.15, 1) : null;
            $wholesalePrice = round($price * 0.82, 1);
            $costPrice = round($price * 0.70, 1);
            $slug = Str::slug($item['sku'] . ' ' . $item['name']);

            $product = Product::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $cat->id,
                    'brand_id' => $soketPlus->id,
                    'name' => $item['name'],
                    'slug' => $slug,
                    'barcode' => 'SP-' . str_replace('-', '', $item['sku']),
                    'short_description' => $item['desc'],
                    'description' => "<p>{$item['desc']}</p><p>Official Soket Plus factory-certified genuine electrical product adhering to national safety compliance and durability standards.</p>",
                    'price' => $price,
                    'compare_at_price' => $comparePrice,
                    'wholesale_price' => $wholesalePrice,
                    'cost_price' => $costPrice,
                    'stock_quantity' => rand(40, 250),
                    'low_stock_threshold' => 10,
                    'is_featured' => $item['featured'],
                    'is_deal' => $item['featured'],
                    'is_active' => true,
                    'warranty_period' => '1 Year Official Warranty',
                    'specifications' => $item['specs'],
                    'meta_title' => $item['name'] . ' | Soket Plus Price List',
                    'meta_description' => $item['desc'],
                ]
            );

            // Primary Image
            ProductImage::updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'image_path' => "/images/products/{$item['image']}.svg",
                    'alt_text' => $product->name,
                    'display_order' => 1,
                ]
            );

            // Add verified review for featured products
            if ($item['featured']) {
                Review::updateOrCreate(
                    ['product_id' => $product->id, 'customer_email' => 'buyer.' . strtolower(str_replace('-', '', $item['sku'])) . '@soketplus.com'],
                    [
                        'customer_name' => 'Verified Contractor',
                        'rating' => 5,
                        'comment' => 'Genuine Soket Plus item with exact factory MRP. Smooth terminals and perfect fitting.',
                        'is_verified_purchase' => true,
                        'is_approved' => true,
                    ]
                );
            }
        }
    }
}
