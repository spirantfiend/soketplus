@if(isset($section) && !$section->is_active)
    @php return; @endphp
@endif

@php
    $mixedContent = collect();
    if(isset($blogPosts)) {
        foreach($blogPosts as $p) {
            $p->is_blog_post = true;
            $mixedContent->push($p);
        }
    }
    if(isset($latestGuides)) {
        foreach($latestGuides as $g) {
            $g->is_blog_post = false;
            $mixedContent->push($g);
        }
    }
    $mixedContent = $mixedContent->sortByDesc(function($item) {
        return $item->published_at ?? $item->created_at;
    })->take(3);
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-2">
        <div>
            <span class="text-xs font-bold text-electric-600 uppercase tracking-wider">{{ $section->subtitle ?? 'Latest Updates' }}</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">{{ $section->title ?? 'Electrical Guides & News' }}</h2>
        </div>
        <div class="flex gap-4">
            <a href="{{ route('guides.index') }}" class="text-xs font-bold text-slate-600 hover:text-electric-600 flex items-center gap-1 transition">
                <span>View Guides</span>
            </a>
            <a href="{{ route('blog.index') }}" class="text-xs font-bold text-electric-600 hover:text-electric-800 flex items-center gap-1 transition">
                <span>View All Posts</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($mixedContent as $post)
            @php
                $url = $post->is_blog_post ? route('blog.show', $post->slug) : route('guides.show', $post->slug);
                $image = $post->is_blog_post ? $post->featured_image : $post->image;
                $category = $post->category ?? ($post->is_blog_post ? 'News' : 'Guide');
                $tagColor = $post->is_blog_post ? 'text-electric-700 bg-white/90' : 'text-amber-700 bg-amber-50/90';
                $content = $post->content ?? $post->summary;
            @endphp
            <a href="{{ $url }}" class="group bg-white rounded-3xl border border-slate-200 overflow-hidden hover:shadow-xl hover:border-electric-500 transition-all duration-300 flex flex-col">
                <div class="aspect-video bg-slate-100 relative overflow-hidden">
                    @if($image)
                        <img loading="lazy" src="{{ asset('storage/'.$image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300">
                            <i data-lucide="image" class="w-12 h-12"></i>
                        </div>
                    @endif
                    <div class="absolute top-4 left-4">
                        <span class="px-3 py-1 backdrop-blur-sm text-[10px] font-bold rounded-full shadow-sm {{ $tagColor }}">{{ $category }}</span>
                    </div>
                </div>
                <div class="p-6 flex flex-col flex-grow">
                    <div class="text-[11px] text-slate-400 mb-2 flex items-center gap-2">
                        <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                        {{ isset($post->published_at) ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-electric-600 transition">{{ $post->title }}</h3>
                    <p class="text-sm text-slate-500 line-clamp-2">{{ Str::limit(strip_tags($content), 100) }}</p>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-electric-600 mt-auto">
                        <span>Read Article</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>
