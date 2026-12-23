<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Guide;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $products = Product::where('is_active', true)->select('slug', 'updated_at')->get();
        $categories = Category::where('is_active', true)->select('slug', 'updated_at')->get();
        $guides = Guide::published()->select('slug', 'updated_at')->get();

        $xml = view('sitemap', compact('products', 'categories', 'guides'))->render();

        return response($xml, 200)
            ->header('Content-Type', 'text/xml');
    }
}
