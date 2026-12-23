<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Guide;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $ttl = 60 * 15; // 15 minutes cache for homepage

        $featuredCategories = \Illuminate\Support\Facades\Cache::remember('home.featuredCategories', $ttl, function() {
            return Category::with(['childrenRecursive'])->withCount('products')
                ->whereNull('parent_id')
                ->where('is_featured', true)
                ->where('is_active', true)
                ->orderBy('display_order')
                ->take(8)
                ->get();
        });

        $flashDeals = \Illuminate\Support\Facades\Cache::remember('home.flashDeals', $ttl, function() {
            return Product::with(['brand', 'category', 'primaryImage'])
                ->where('is_deal', true)
                ->where('is_active', true)
                ->take(6)
                ->get();
        });

        $featuredProducts = \Illuminate\Support\Facades\Cache::remember('home.featuredProducts', $ttl, function() {
            return Product::with(['brand', 'category', 'primaryImage'])
                ->where('is_featured', true)
                ->where('is_active', true)
                ->take(8)
                ->get();
        });

        $newArrivals = \Illuminate\Support\Facades\Cache::remember('home.newArrivals', $ttl, function() {
            return Product::with(['brand', 'category', 'primaryImage'])
                ->where('is_active', true)
                ->latest()
                ->take(8)
                ->get();
        });

        $bestSellers = \Illuminate\Support\Facades\Cache::remember('home.bestSellers', $ttl, function() {
            return Product::with(['brand', 'category', 'primaryImage'])
                ->where('is_active', true)
                ->where('is_featured', true)
                ->inRandomOrder()
                ->take(8)
                ->get();
        });

        $brands = \Illuminate\Support\Facades\Cache::remember('home.brands', $ttl, function() {
            return Brand::where('is_active', true)
                ->where('is_featured', true)
                ->take(8)
                ->get();
        });

        $customerReviews = \Illuminate\Support\Facades\Cache::remember('home.customerReviews', $ttl, function() {
            return Review::where('status', 'approved')
                ->with('product')
                ->latest()
                ->take(6)
                ->get();
        });

        $latestGuides = \Illuminate\Support\Facades\Cache::remember('home.latestGuides', $ttl, function() {
            return Guide::published()
                ->latest()
                ->take(6)
                ->get();
        });
            
        $blogPosts = \Illuminate\Support\Facades\Cache::remember('home.blogPosts', $ttl, function() {
            return \App\Models\Post::published()
                ->latest('published_at')
                ->take(3)
                ->get();
        });

        $homepageSections = \Illuminate\Support\Facades\Cache::remember('home.homepageSections', $ttl, function() {
            return \App\Models\HomepageSection::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });

        return view('home', compact(
            'featuredCategories',
            'flashDeals',
            'featuredProducts',
            'newArrivals',
            'bestSellers',
            'brands',
            'customerReviews',
            'latestGuides',
            'blogPosts',
            'homepageSections'
        ));
    }
}
