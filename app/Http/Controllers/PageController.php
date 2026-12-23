<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function show(string $slug)
    {
        // Redirect contact slugs to the dedicated contact page
        if (in_array($slug, ['contact-us', 'contact'])) {
            return redirect()->route('contact');
        }

        $page = Page::published()->where('slug', $slug)->first();

        // Fallback for about page slug variations
        if (!$page && in_array($slug, ['about-us', 'about-soket-plus', 'about'])) {
            $page = Page::published()->whereIn('slug', ['about-us', 'about-soket-plus'])->first();
        }

        if (!$page) {
            abort(404);
        }

        return view('pages.show', compact('page'));
    }
}
