@extends('layouts.app')

@section('title', 'News & Blog - Shwe Gon Development Group')
@section('description', 'Latest news and updates from Shwe Gon Development Group')

@section('content')
<!-- Hero Section -->
<section class="text-white py-16" style="background: linear-gradient(135deg, #00A650 0%, #008040 50%, #006030 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">News & Blog</h1>
            <p class="text-xl text-white/90">Stay updated with our latest news and insights</p>
        </div>
    </div>
</section>

<!-- News Grid -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($news->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($news as $item)
                    <article class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                        @if($item->image_path)
                            <a href="{{ route('news.show', $item->slug) }}">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" 
                                    class="w-full h-48 object-cover"
                                    onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'200\'%3E%3Crect fill=\'%23ddd\' width=\'400\' height=\'200\'/%3E%3Ctext fill=\'%23999\' font-family=\'sans-serif\' font-size=\'14\' dy=\'10.5\' font-weight=\'bold\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\'%3EImage not found%3C/text%3E%3C/svg%3E';">
                            </a>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <time datetime="{{ $item->published_at->toDateString() }}">
                                    {{ $item->published_at->format('F d, Y') }}
                                </time>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900 mb-3">
                                <a href="{{ route('news.show', $item->slug) }}" class="hover:text-[#00A650] transition-colors">
                                    {{ $item->title }}
                                </a>
                            </h2>
                            @if($item->excerpt)
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ $item->excerpt }}</p>
                            @else
                                <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit(strip_tags($item->content), 150) }}</p>
                            @endif
                            <a href="{{ route('news.show', $item->slug) }}" 
                                class="inline-flex items-center text-[#00A650] hover:text-[#ED1C24] font-medium">
                                Read more
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($news->hasPages())
                <div class="mt-12">
                    {{ $news->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-20">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No news articles</h3>
                <p class="mt-1 text-sm text-gray-500">Check back later for updates.</p>
            </div>
        @endif
    </div>
</section>
@endsection
