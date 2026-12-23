@extends('layouts.app')

@section('title', 'Soket Plus — Official Store | Spirit Piano, Harmony Modular, Extension Sockets & LED Bulbs')
@section('meta_description', 'Discover official Soket Plus electrical fittings in Bangladesh: Spirit Piano switches, Harmony Modular gang plates, holders, ceiling roses, extension power strips, and inverter LED lighting.')
@section('meta_keywords', 'Soket Plus, electrical switches Bangladesh, Spirit Piano switch, Harmony modular switch, extension socket, batten holder, emergency LED bulb, Dhaka electrical wholesale')

@section('content')
<div class="space-y-12 sm:space-y-16 pb-16">

    @foreach($homepageSections as $section)
        @if($section->section_type === 'hero_banner')
            @include('partials.home.hero_banner', ['section' => $section])
        @elseif($section->section_type === 'category_section')
            @include('partials.home.category_section', ['section' => $section])
        @elseif($section->section_type === 'featured_products')
            @include('partials.home.featured_products', ['section' => $section])
        @elseif($section->section_type === 'flash_sale')
            @include('partials.home.flash_sale', ['section' => $section])
        @elseif($section->section_type === 'brands')
            @include('partials.home.brands', ['section' => $section])
        @elseif($section->section_type === 'new_arrivals')
            @include('partials.home.new_arrivals', ['section' => $section])
        @elseif($section->section_type === 'best_sellers')
            @include('partials.home.best_sellers', ['section' => $section])
        @elseif($section->section_type === 'testimonials')
            @include('partials.home.testimonials', ['section' => $section])
        @elseif($section->section_type === 'blog_section')
            @include('partials.home.blog_section', ['section' => $section])
        @elseif($section->section_type === 'promo_banner')
            @include('partials.home.promo_banner', ['section' => $section])
        @endif
    @endforeach

    <!-- Always include Why Choose Us as it's static and important -->
    @include('partials.home.why_choose')

</div>
@endsection