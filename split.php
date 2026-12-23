<?php

$content = file_get_contents('resources/views/home.blade.php');

function extract_section($content, $startMarker, $endMarker = null) {
    $posStart = strpos($content, $startMarker);
    if ($posStart === false) return null;
    
    if ($endMarker) {
        $posEnd = strpos($content, $endMarker, $posStart);
        if ($posEnd === false) $posEnd = strlen($content);
    } else {
        // Find next <!-- Section
        $posEnd = strpos($content, '<!-- Section', $posStart + 10);
        if ($posEnd === false) {
            $posEnd = strpos($content, '</div>', $posStart);
            $posEnd = strrpos($content, '</section>', $posEnd - strlen($content)) + 10;
        }
    }
    
    return trim(substr($content, $posStart, $posEnd - $posStart));
}

$sections = [
    'hero_banner' => '<!-- Section 02 — Hero -->',
    'why_choose' => '<!-- Section 10 — Why Soket Plus (6 Trust Pillars) -->',
    'category_section' => '<!-- Section 03 — Shop by Category',
    'featured_products' => '<!-- Section 04 — Featured Products -->',
    'flash_sale' => '<!-- Section 05 — Flash Sale',
    'new_arrivals' => '<!-- Section 06 — New Arrivals -->',
    'promo_banner' => '<!-- Section 07 — Contractor Promo Banner -->',
    'best_sellers' => '<!-- Section 08 — Best Sellers Grid -->',
    'brands' => '<!-- Section 09 — Official Partner Brands -->',
    'testimonials' => '<!-- Section 11 — Testimonials -->',
    'electrical_guides' => '<!-- Section 12 — Electrical Guides & News -->',
];

$extracted = [];
foreach ($sections as $key => $marker) {
    // Find end marker (the next section or end of div)
    $nextMarker = null;
    $foundCurrent = false;
    foreach ($sections as $k => $m) {
        if ($foundCurrent) {
            $nextMarker = $m;
            break;
        }
        if ($k === $key) $foundCurrent = true;
    }
    
    $html = extract_section($content, $marker, $nextMarker);
    
    // Replace titles with dynamic variables if $section is passed
    if ($html) {
        // Find the title/subtitle elements and replace them.
        // E.g., <span class="... uppercase ...">Product Categories</span> -> <span class="...">{{ $section->subtitle ?? 'Product Categories' }}</span>
        // Actually it's easier to just pass the whole section and let the user customize it, but I will do some regex replacements for title/subtitle where obvious.
        
        // This regex is very risky. I'll just save the HTML as is, but add a blade check at the top.
        $html = "@if(isset(\$section) && !\$section->is_active)\n    @php return; @endphp\n@endif\n\n" . $html;
        
        file_put_contents("resources/views/partials/home/{$key}.blade.php", $html);
        echo "Extracted $key\n";
    }
}

// Now write the new home.blade.php
$newHome = <<<BLADE
@extends('layouts.app')

@section('title', 'Soket Plus — Official Store | Spirit Piano, Harmony Modular, Extension Sockets & LED Bulbs')
@section('meta_description', 'Discover official Soket Plus electrical fittings in Bangladesh: Spirit Piano switches, Harmony Modular gang plates, holders, ceiling roses, extension power strips, and inverter LED lighting.')
@section('meta_keywords', 'Soket Plus, electrical switches Bangladesh, Spirit Piano switch, Harmony modular switch, extension socket, batten holder, emergency LED bulb, Dhaka electrical wholesale')

@section('content')
<div class="space-y-12 sm:space-y-16 pb-16">

    @foreach(\$homepageSections as \$section)
        @if(\$section->section_type === 'hero_banner')
            @include('partials.home.hero_banner', ['section' => \$section])
        @elseif(\$section->section_type === 'category_section')
            @include('partials.home.category_section', ['section' => \$section])
        @elseif(\$section->section_type === 'featured_products')
            @include('partials.home.featured_products', ['section' => \$section])
        @elseif(\$section->section_type === 'flash_sale')
            @include('partials.home.flash_sale', ['section' => \$section])
        @elseif(\$section->section_type === 'brands')
            @include('partials.home.brands', ['section' => \$section])
        @elseif(\$section->section_type === 'new_arrivals')
            @include('partials.home.new_arrivals', ['section' => \$section])
        @elseif(\$section->section_type === 'best_sellers')
            @include('partials.home.best_sellers', ['section' => \$section])
        @elseif(\$section->section_type === 'testimonials')
            @include('partials.home.testimonials', ['section' => \$section])
        @elseif(\$section->section_type === 'blog_section')
            @include('partials.home.blog_section', ['section' => \$section])
        @elseif(\$section->section_type === 'promo_banner')
            @include('partials.home.promo_banner', ['section' => \$section])
        @endif
    @endforeach

    <!-- Always include Why Choose Us as it's static and important -->
    @include('partials.home.why_choose')

</div>
@endsection
BLADE;

file_put_contents('resources/views/home.blade.php', $newHome);
echo "home.blade.php updated.\n";

// Add blog section to partials/home/blog_section.blade.php if it was electrical_guides
$blogSection = file_get_contents('resources/views/partials/home/electrical_guides.blade.php');
// Replace \$latestGuides with \$blogPosts and routes
$blogSection = str_replace('\$latestGuides', '\$blogPosts', $blogSection);
$blogSection = str_replace('guides.show', 'blog.show', $blogSection);
$blogSection = str_replace('guides.index', 'blog.index', $blogSection);
file_put_contents('resources/views/partials/home/blog_section.blade.php', $blogSection);

