<?php

use App\Models\Promotion;
use App\Models\Product;

// Get some products
$p1 = Product::first();
$p2 = Product::skip(1)->first();
$p3 = Product::skip(2)->first();

// Flash Sale
$pFlash = Promotion::create([
    'name' => 'Midnight Flash Sale',
    'slug' => 'midnight-flash-sale',
    'type' => 'flash_sale',
    'description' => 'Huge discounts at midnight!',
    'start_date' => now()->subDay(),
    'end_date' => now()->addDays(5),
    'is_active' => true,
    'discount_value' => 20,
    'discount_type' => 'percentage'
]);
$pFlash->products()->attach($p1->id);

// Buy X Get Y (bundle_offer)
$pBogo = Promotion::create([
    'name' => 'Buy 1 Get 1 Free',
    'slug' => 'bogo-sale',
    'type' => 'bundle_offer',
    'description' => 'Buy one get one free on selected items',
    'start_date' => now()->subDay(),
    'end_date' => now()->addDays(5),
    'is_active' => true,
    'discount_value' => 50,
    'discount_type' => 'percentage'
]);
$pBogo->products()->attach($p2->id);

// Seasonal Sale
$pSeasonal = Promotion::create([
    'name' => 'Winter Clearance',
    'slug' => 'winter-clearance',
    'type' => 'seasonal_sale',
    'description' => 'Winter clearance up to 50% off',
    'start_date' => now()->subDay(),
    'end_date' => now()->addDays(5),
    'is_active' => true,
    'discount_value' => 50,
    'discount_type' => 'percentage'
]);
$pSeasonal->products()->attach($p3->id);

echo 'Promotions created';
