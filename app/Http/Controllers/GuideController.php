<?php

namespace App\Http\Controllers;

use App\Models\Guide;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index()
    {
        $guides = Guide::published()->latest()->paginate(9);
        $featuredGuide = Guide::published()->featured()->first();

        return view('guides.index', compact('guides', 'featuredGuide'));
    }

    public function show($slug)
    {
        $guide = Guide::published()->where('slug', $slug)->firstOrFail();
        $relatedGuides = Guide::published()->where('id', '!=', $guide->id)->take(3)->get();

        return view('guides.show', compact('guide', 'relatedGuides'));
    }

    public function calculator()
    {
        return view('guides.calculator');
    }
}
